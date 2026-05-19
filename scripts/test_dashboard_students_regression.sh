#!/usr/bin/env bash

set -euo pipefail

BASE_URL="${BASE_URL:-http://localhost:8080}"
COOKIE_FILE="${COOKIE_FILE:-/tmp/lycol_students_regression.cookies}"
DB_CONTAINER="${DB_CONTAINER:-db_mariadb}"
DB_USER="${DB_USER:-lycol_user}"
DB_PASSWORD="${DB_PASSWORD:-Bateau123}"
DB_NAME="${DB_NAME:-lycol_db}"
APP_USER="${APP_USER:-admin}"
APP_PASSWORD="${APP_PASSWORD:-admin123}"
TMP_DIR="${TMP_DIR:-/tmp/lycol_dashboard_students}"
CSRF_TOKEN_NAME="${CSRF_TOKEN_NAME:-csrf_test_name}"

mkdir -p "$TMP_DIR"

GREEN='\033[0;32m'
RED='\033[0;31m'
BLUE='\033[0;34m'
NC='\033[0m'

CURRENT_YEAR=""
CREATED_STUDENT_ID=""
CREATED_MATRICULE=""
UPDATED_LAST_NAME=""

log() {
    echo -e "${BLUE}[$(date '+%H:%M:%S')]${NC} $*"
}

pass() {
    echo -e "${GREEN}PASS${NC} $*"
}

fail() {
    echo -e "${RED}FAIL${NC} $*" >&2
    exit 1
}

cleanup() {
    if [[ -n "$CREATED_STUDENT_ID" ]]; then
        curl -sS -L -b "$COOKIE_FILE" -c "$COOKIE_FILE" -o /dev/null "${BASE_URL}/admin/scolarite/students/${CREATED_STUDENT_ID}/delete" || true
    fi
}

trap cleanup EXIT

sql() {
    docker exec -i "$DB_CONTAINER" mariadb -N -u"$DB_USER" -p"$DB_PASSWORD" "$DB_NAME" -e "$1"
}

extract_csrf_from_cookie() {
    local cookie_value
    cookie_value="$(awk '$6 == "csrf_cookie_name" {print $7}' "$COOKIE_FILE" | tail -n 1)"
    echo "${CSRF_TOKEN_NAME}|${cookie_value}"
}

compute_academic_year() {
    local year month
    year="$(date +%Y)"
    month="$(date +%m)"

    if ((10#$month >= 9)); then
        CURRENT_YEAR="${year}-$((year + 1))"
    else
        CURRENT_YEAR="$((year - 1))-${year}"
    fi

    log "Annee academique courante detectee: $CURRENT_YEAR"
}

extract_csrf() {
    local html_file="$1"
    local meta_token token_line token_value

    if [[ -f "$COOKIE_FILE" ]]; then
        meta_token="$(extract_csrf_from_cookie)"
        if [[ "${meta_token#*|}" != "" ]]; then
            echo "$meta_token"
            return 0
        fi
    fi

    token_line="$(rg -o "<input[^>]*type=\"hidden\"[^>]*name=\"${CSRF_TOKEN_NAME}\"[^>]*value=\"[^\"]+\"[^>]*>" "$html_file" | head -n 1 || true)"
    if [[ -n "$token_line" ]]; then
        token_value="$(printf '%s' "$token_line" | sed -E 's/.*value="([^"]+)".*/\1/' || true)"
        echo "${CSRF_TOKEN_NAME}|${token_value}"
        return 0
    fi

    meta_token="$(rg -o '<meta name="csrf-token" content="[^"]+"' "$html_file" | head -n 1 | sed -E 's/.*content="([^"]+)"/\1/' || true)"
    echo "${CSRF_TOKEN_NAME}|${meta_token}"
}

assert_http_ok() {
    local result="$1"
    local label="$2"
    local status final_url
    status="${result%%|*}"
    final_url="${result#*|}"

    if [[ "$status" =~ ^(200|302|303)$ ]]; then
        pass "$label -> HTTP $status ($final_url)"
    else
        fail "$label -> HTTP $status ($final_url)"
    fi
}

assert_contains() {
    local file="$1"
    local pattern="$2"
    local label="$3"

    if rg -q "$pattern" "$file"; then
        pass "$label"
    else
        fail "$label"
    fi
}

login() {
    local raw csrf_name csrf_value result

    curl -sS -L -c "$COOKIE_FILE" -b "$COOKIE_FILE" -o "$TMP_DIR/login.html" "${BASE_URL}/auth/login"
    raw="$(extract_csrf "$TMP_DIR/login.html")"
    csrf_name="${raw%%|*}"
    csrf_value="${raw#*|}"

    result="$(curl -sS -L -c "$COOKIE_FILE" -b "$COOKIE_FILE" -o "$TMP_DIR/authenticate.html" -w '%{http_code}|%{url_effective}' --data "${csrf_name}=${csrf_value}" --data-urlencode "username=${APP_USER}" --data-urlencode "password=${APP_PASSWORD}" "${BASE_URL}/auth/authenticate")"
    assert_http_ok "$result" "Authentification"
}

test_dashboard_and_students_pages() {
    local result

    result="$(curl -sS -L -c "$COOKIE_FILE" -b "$COOKIE_FILE" -o "$TMP_DIR/dashboard.html" -w '%{http_code}|%{url_effective}' "${BASE_URL}/admin/dashboard")"
    assert_http_ok "$result" "Dashboard admin"
    assert_contains "$TMP_DIR/dashboard.html" 'Pilotage administratif centralise' "Dashboard hero charge"

    result="$(curl -sS -L -c "$COOKIE_FILE" -b "$COOKIE_FILE" -o "$TMP_DIR/students.html" -w '%{http_code}|%{url_effective}' "${BASE_URL}/admin/scolarite/students?academic_year=${CURRENT_YEAR}&per_page=5&page=1")"
    assert_http_ok "$result" "Liste eleves"
    assert_contains "$TMP_DIR/students.html" "$CURRENT_YEAR" "Filtre annee academique visible"
    assert_contains "$TMP_DIR/students.html" 'Par page' "Controle pagination visible"
}

create_student() {
    local class_id class_year raw csrf_name csrf_value result snapshot

    class_id="$(sql "SELECT id FROM classes WHERE is_active = 1 ORDER BY academic_year DESC, id LIMIT 1;")"
    [[ -n "$class_id" ]] || fail "Aucune classe active disponible dans la base"
    class_year="$(sql "SELECT academic_year FROM classes WHERE id = ${class_id};")"
    [[ -n "$class_year" ]] || fail "Annee academique introuvable pour la classe ${class_id}"

    CREATED_MATRICULE="AUTO-STU-$(date +%s)"

    result="$(curl -sS -L -c "$COOKIE_FILE" -b "$COOKIE_FILE" -o "$TMP_DIR/create_student.html" -w '%{http_code}|%{url_effective}' "${BASE_URL}/admin/scolarite/students/create")"
    assert_http_ok "$result" "Ouverture creation eleve"

    raw="$(extract_csrf "$TMP_DIR/create_student.html")"
    csrf_name="${raw%%|*}"
    csrf_value="${raw#*|}"

    result="$(curl -sS -c "$COOKIE_FILE" -b "$COOKIE_FILE" -o "$TMP_DIR/create_student_post.html" -w '%{http_code}|%{url_effective}' \
        --data "${csrf_name}=${csrf_value}" \
        --data-urlencode "matricule=${CREATED_MATRICULE}" \
        --data-urlencode 'last_name=Regression' \
        --data-urlencode 'first_name=Eleve' \
        --data-urlencode 'birth_date=2012-10-15' \
        --data-urlencode 'gender=M' \
        --data-urlencode 'nationality=Camerounaise' \
        --data-urlencode "current_class_id=${class_id}" \
        --data-urlencode "enrollment_date=$(date +%F)" \
        --data-urlencode "academic_year=${class_year}" \
        --data-urlencode 'parent_name=Parent Regression' \
        --data-urlencode 'parent_phone=699000111' \
        --data-urlencode 'parent_email=parent.regression@example.com' \
        --data-urlencode 'address=Douala' \
        --data-urlencode 'medical_info=Aucune' \
        "${BASE_URL}/admin/scolarite/students/store")"
    assert_http_ok "$result" "POST creation eleve"

    CREATED_STUDENT_ID="$(sql "SELECT id FROM students WHERE matricule = '${CREATED_MATRICULE}' ORDER BY id DESC LIMIT 1;")"
    [[ -n "$CREATED_STUDENT_ID" ]] || fail "Eleve non retrouve en base apres creation"

    snapshot="$(sql "SELECT CONCAT(academic_year, '|', status, '|', gender) FROM students WHERE id = ${CREATED_STUDENT_ID};")"
    [[ "$snapshot" == "${class_year}|ACTIVE|M" ]] || fail "Snapshot SQL incoherent apres creation: ${snapshot}"
    pass "Creation eleve verifiee en base"
}

test_contextual_actions() {
    local result

    result="$(curl -sS -L -c "$COOKIE_FILE" -b "$COOKIE_FILE" -o "$TMP_DIR/view_student.html" -w '%{http_code}|%{url_effective}' "${BASE_URL}/admin/scolarite/students/${CREATED_STUDENT_ID}/view")"
    assert_http_ok "$result" "Action voir eleve"
    assert_contains "$TMP_DIR/view_student.html" "$CREATED_MATRICULE" "Vue eleve affiche le matricule"

    result="$(curl -sS -L -c "$COOKIE_FILE" -b "$COOKIE_FILE" -o "$TMP_DIR/edit_student.html" -w '%{http_code}|%{url_effective}' "${BASE_URL}/admin/scolarite/students/${CREATED_STUDENT_ID}/edit")"
    assert_http_ok "$result" "Action modifier eleve"
    assert_contains "$TMP_DIR/edit_student.html" "$CREATED_MATRICULE" "Formulaire edition charge"
}

update_student() {
    local class_id raw csrf_name csrf_value result snapshot

    class_id="$(sql "SELECT current_class_id FROM students WHERE id = ${CREATED_STUDENT_ID};")"
    UPDATED_LAST_NAME="Regression-MAJ"

    result="$(curl -sS -L -c "$COOKIE_FILE" -b "$COOKIE_FILE" -o "$TMP_DIR/edit_student_form.html" -w '%{http_code}|%{url_effective}' "${BASE_URL}/admin/scolarite/students/${CREATED_STUDENT_ID}/edit")"
    assert_http_ok "$result" "Chargement edition eleve"

    raw="$(extract_csrf "$TMP_DIR/edit_student_form.html")"
    csrf_name="${raw%%|*}"
    csrf_value="${raw#*|}"

    result="$(curl -sS -c "$COOKIE_FILE" -b "$COOKIE_FILE" -o "$TMP_DIR/update_student_post.html" -w '%{http_code}|%{url_effective}' \
        --data "${csrf_name}=${csrf_value}" \
        --data-urlencode "matricule=${CREATED_MATRICULE}" \
        --data-urlencode "last_name=${UPDATED_LAST_NAME}" \
        --data-urlencode 'first_name=Eleve' \
        --data-urlencode 'birth_date=2012-10-15' \
        --data-urlencode 'gender=F' \
        --data-urlencode 'nationality=Camerounaise' \
        --data-urlencode "current_class_id=${class_id}" \
        --data-urlencode "admission_date=$(date +%F)" \
        --data-urlencode "academic_year=${CURRENT_YEAR}" \
        --data-urlencode 'parent_name=Parent Regression' \
        --data-urlencode 'parent_phone=699000222' \
        --data-urlencode 'parent_email=parent.regression@example.com' \
        --data-urlencode 'address=Yaounde' \
        --data-urlencode 'medical_info=Suivi simple' \
        --data-urlencode 'status=ACTIVE' \
        "${BASE_URL}/admin/scolarite/students/${CREATED_STUDENT_ID}/update")"
    assert_http_ok "$result" "POST mise a jour eleve"

    snapshot="$(sql "SELECT CONCAT(last_name, '|', parent_phone, '|', gender) FROM students WHERE id = ${CREATED_STUDENT_ID};")"
    [[ "$snapshot" == "${UPDATED_LAST_NAME}|699000222|F" ]] || fail "Snapshot SQL incoherent apres mise a jour: ${snapshot}"
    pass "Mise a jour eleve verifiee en base"
}

test_filters_and_pagination() {
    local result

    result="$(curl -sS -L -c "$COOKIE_FILE" -b "$COOKIE_FILE" -o "$TMP_DIR/students_filtered.html" -w '%{http_code}|%{url_effective}' "${BASE_URL}/admin/scolarite/students?academic_year=${CURRENT_YEAR}&search=${CREATED_MATRICULE}&status=ACTIVE&per_page=5&page=1")"
    assert_http_ok "$result" "Filtre et recherche eleves"
    assert_contains "$TMP_DIR/students_filtered.html" "$UPDATED_LAST_NAME" "La recherche retourne l'eleve mis a jour"

    result="$(curl -sS -L -c "$COOKIE_FILE" -b "$COOKIE_FILE" -o "$TMP_DIR/students_page_two.html" -w '%{http_code}|%{url_effective}' "${BASE_URL}/admin/scolarite/students?academic_year=${CURRENT_YEAR}&per_page=5&page=2")"
    assert_http_ok "$result" "Pagination eleves page 2"
}

delete_student() {
    local result remaining

    result="$(curl -sS -L -c "$COOKIE_FILE" -b "$COOKIE_FILE" -o "$TMP_DIR/delete_student.html" -w '%{http_code}|%{url_effective}' "${BASE_URL}/admin/scolarite/students/${CREATED_STUDENT_ID}/delete")"
    assert_http_ok "$result" "Suppression eleve"

    remaining="$(sql "SELECT COUNT(*) FROM students WHERE id = ${CREATED_STUDENT_ID};")"
    [[ "$remaining" == "0" ]] || fail "L'eleve n'a pas ete supprime en base"
    CREATED_STUDENT_ID=""
    pass "Suppression eleve verifiee en base"
}

main() {
    compute_academic_year
    login
    test_dashboard_and_students_pages
    create_student
    test_contextual_actions
    update_student
    test_filters_and_pagination
    delete_student
    pass "Campagne dashboard + eleves terminee avec succes"
    echo "Rapports HTML temporaires: $TMP_DIR"
}

main "$@"