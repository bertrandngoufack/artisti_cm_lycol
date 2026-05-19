#!/usr/bin/env bash

set -euo pipefail

BASE_URL="${BASE_URL:-http://localhost:8080}"
COOKIE_FILE="${COOKIE_FILE:-/tmp/lycol_dashboard_examens.cookies}"
DB_CONTAINER="${DB_CONTAINER:-db_mariadb}"
DB_USER="${DB_USER:-lycol_user}"
DB_PASSWORD="${DB_PASSWORD:-Bateau123}"
DB_NAME="${DB_NAME:-lycol_db}"
APP_USER="${APP_USER:-admin}"
APP_PASSWORD="${APP_PASSWORD:-admin123}"
TMP_DIR="${TMP_DIR:-/tmp/lycol_dashboard_examens}"
CSRF_TOKEN_NAME="${CSRF_TOKEN_NAME:-csrf_test_name}"

mkdir -p "$TMP_DIR"

GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

CURRENT_YEAR=""
PREVIOUS_YEAR=""
CREATED_EXAM_ID=""
CREATED_EXAM_NAME=""
UPDATED_EXAM_NAME=""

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

warn() {
    echo -e "${YELLOW}WARN${NC} $*"
}

cleanup() {
    if [[ -n "$CREATED_EXAM_ID" ]]; then
        log "Nettoyage de l'examen temporaire $CREATED_EXAM_ID"
        curl -sS -b "$COOKIE_FILE" -c "$COOKIE_FILE" \
            -o /dev/null \
            "${BASE_URL}/admin/examens/exams/${CREATED_EXAM_ID}/delete" || true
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

compute_academic_years() {
    local year month next_year previous_year_start previous_year_end
    year="$(date +%Y)"
    month="$(date +%m)"

    if ((10#$month >= 9)); then
        next_year=$((year + 1))
        CURRENT_YEAR="${year}-${next_year}"
        PREVIOUS_YEAR="$((year - 1))-${year}"
    else
        CURRENT_YEAR="$((year - 1))-${year}"
        PREVIOUS_YEAR="$((year - 2))-$((year - 1))"
    fi

    log "Annee academique courante detectee: $CURRENT_YEAR"
    log "Annee academique precedente detectee: $PREVIOUS_YEAR"
}

extract_csrf() {
    local html_file="$1"
    local token_line token_name token_value meta_token
    if [[ -f "$COOKIE_FILE" ]]; then
        meta_token="$(extract_csrf_from_cookie)"
        if [[ "${meta_token#*|}" != "" ]]; then
            echo "$meta_token"
            return 0
        fi
    fi

    token_line="$(rg -o "<input[^>]*type=\"hidden\"[^>]*name=\"${CSRF_TOKEN_NAME}\"[^>]*value=\"[^\"]+\"[^>]*>" "$html_file" | head -n 1 || true)"

    if [[ -n "$token_line" ]]; then
        token_name="$CSRF_TOKEN_NAME"
        token_value="$(printf '%s' "$token_line" | sed -E 's/.*name="([^"]+)".*value="([^"]+)".*/\2/')"
        echo "${token_name}|${token_value}"
        return 0
    fi

    meta_token="$(rg -o '<meta name="csrf-token" content="[^"]+"' "$html_file" | sed -E 's/.*content="([^"]+)"/\1/' | head -n 1 || true)"
    if [[ -n "$meta_token" ]]; then
        echo "${CSRF_TOKEN_NAME}|${meta_token}"
        return 0
    fi

    echo "|"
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
    local login_page="$TMP_DIR/login.html"
    local auth_out="$TMP_DIR/authenticate.html"
    local csrf_name csrf_value raw result final_url

    log "Ouverture de la page de connexion"
    curl -sS -L -c "$COOKIE_FILE" -b "$COOKIE_FILE" \
        -o "$login_page" \
        "${BASE_URL}/auth/login"

    raw="$(extract_csrf "$login_page")"
    csrf_name="${raw%%|*}"
    csrf_value="${raw#*|}"

    log "Authentification curl"
    if [[ -n "$csrf_name" && -n "$csrf_value" ]]; then
        result="$(curl -sS -L -c "$COOKIE_FILE" -b "$COOKIE_FILE" \
            -o "$auth_out" \
            -w '%{http_code}|%{url_effective}' \
            --data "${csrf_name}=${csrf_value}" \
            --data-urlencode "username=${APP_USER}" \
            --data-urlencode "password=${APP_PASSWORD}" \
            "${BASE_URL}/auth/authenticate")"
    else
        result="$(curl -sS -L -c "$COOKIE_FILE" -b "$COOKIE_FILE" \
            -o "$auth_out" \
            -w '%{http_code}|%{url_effective}' \
            --data-urlencode "username=${APP_USER}" \
            --data-urlencode "password=${APP_PASSWORD}" \
            "${BASE_URL}/auth/authenticate")"
    fi

    assert_http_ok "$result" "Authentification"
    final_url="${result#*|}"
    if [[ "$final_url" != *"/admin/dashboard"* ]]; then
        warn "Redirection finale inattendue apres login: $final_url"
    fi
}

test_dashboard_ui() {
    local html_file="$TMP_DIR/dashboard.html"
    local result

    log "Validation du dashboard admin refondu"
    result="$(curl -sS -L -c "$COOKIE_FILE" -b "$COOKIE_FILE" \
        -o "$html_file" \
        -w '%{http_code}|%{url_effective}' \
        "${BASE_URL}/admin/dashboard")"
    assert_http_ok "$result" "Dashboard admin"
    assert_contains "$html_file" 'Pilotage administratif centralise' "Hero dashboard present"
    assert_contains "$html_file" 'admin/scolarite/students/create' "Bouton dashboard vers creation eleve"
    assert_contains "$html_file" 'admin/examens/exams/create' "Bouton dashboard vers creation examen"
    assert_contains "$html_file" 'admin/messagerie/messages/create' "Bouton dashboard vers creation message"
}

test_dynamic_academic_year_filters() {
    local html_file="$TMP_DIR/configuration_general.html"
    local result

    log "Verification des annees academiques dynamiques"
    result="$(curl -sS -L -c "$COOKIE_FILE" -b "$COOKIE_FILE" \
        -o "$html_file" \
        -w '%{http_code}|%{url_effective}' \
        "${BASE_URL}/admin/configuration/general")"
    assert_http_ok "$result" "Configuration generale"
    assert_contains "$html_file" "$CURRENT_YEAR" "Annee academique courante visible"
    assert_contains "$html_file" "$PREVIOUS_YEAR" "Annee academique precedente visible"
}

test_dashboard_action_links() {
    local endpoints=(
        "/admin/scolarite/students/create"
        "/admin/examens/exams/create"
        "/admin/messagerie/messages/create"
        "/admin/statistiques/reports"
    )
    local endpoint outfile result

    log "Verification des actions rapides du dashboard"
    for endpoint in "${endpoints[@]}"; do
        outfile="$TMP_DIR$(echo "$endpoint" | tr '/' '_').html"
        result="$(curl -sS -L -c "$COOKIE_FILE" -b "$COOKIE_FILE" \
            -o "$outfile" \
            -w '%{http_code}|%{url_effective}' \
            "${BASE_URL}${endpoint}")"
        assert_http_ok "$result" "GET ${endpoint}"
    done
}

test_filters_and_pagination() {
    local grades_file="$TMP_DIR/examens_grades_filters.html"
    local page_two_file="$TMP_DIR/examens_grades_page_two.html"
    local result

    log "Verification filtres et pagination examens"
    result="$(curl -sS -L -c "$COOKIE_FILE" -b "$COOKIE_FILE" \
        -o "$grades_file" \
        -w '%{http_code}|%{url_effective}' \
        "${BASE_URL}/admin/examens/grades?academic_year=${CURRENT_YEAR}&status=COMPLETED&per_page=10&page=1")"
    assert_http_ok "$result" "Filtre grades sur annee academique"
    assert_contains "$grades_file" "$CURRENT_YEAR" "Filtre grades contient l'annee academique courante"

    result="$(curl -sS -L -c "$COOKIE_FILE" -b "$COOKIE_FILE" \
        -o "$page_two_file" \
        -w '%{http_code}|%{url_effective}' \
        "${BASE_URL}/admin/examens/grades?academic_year=${CURRENT_YEAR}&per_page=5&page=2")"
    assert_http_ok "$result" "Pagination grades page 2"
}

create_exam() {
    local class_id create_page create_out csrf_name csrf_value raw result

    class_id="$(sql "SELECT id FROM classes WHERE is_active = 1 ORDER BY id LIMIT 1;")"
    [[ -n "$class_id" ]] || fail "Aucune classe active disponible pour le CRUD examens"

    CREATED_EXAM_NAME="AUTO-EXAM-$(date +%s)"
    create_page="$TMP_DIR/exam_create.html"
    create_out="$TMP_DIR/exam_create_post.html"

    log "Creation d'un examen temporaire via POST"
    result="$(curl -sS -L -c "$COOKIE_FILE" -b "$COOKIE_FILE" \
        -o "$create_page" \
        -w '%{http_code}|%{url_effective}' \
        "${BASE_URL}/admin/examens/exams/create")"
    assert_http_ok "$result" "Ouverture formulaire creation examen"

    raw="$(extract_csrf "$create_page")"
    csrf_name="${raw%%|*}"
    csrf_value="${raw#*|}"

    if [[ -n "$csrf_name" && -n "$csrf_value" ]]; then
        result="$(curl -sS -c "$COOKIE_FILE" -b "$COOKIE_FILE" \
            -o "$create_out" \
            -w '%{http_code}|%{url_effective}' \
            --data "${csrf_name}=${csrf_value}" \
            --data-urlencode "name=${CREATED_EXAM_NAME}" \
            --data-urlencode 'exam_type=CONTINUOUS' \
            --data-urlencode "class_id=${class_id}" \
            --data-urlencode "exam_date=$(date +%F)" \
            --data-urlencode 'total_marks=20' \
            --data-urlencode 'coefficient=1' \
            --data-urlencode 'description=Creation automatique de regression' \
            "${BASE_URL}/admin/examens/exams/store")"
    else
        result="$(curl -sS -c "$COOKIE_FILE" -b "$COOKIE_FILE" \
            -o "$create_out" \
            -w '%{http_code}|%{url_effective}' \
            --data-urlencode "name=${CREATED_EXAM_NAME}" \
            --data-urlencode 'exam_type=CONTINUOUS' \
            --data-urlencode "class_id=${class_id}" \
            --data-urlencode "exam_date=$(date +%F)" \
            --data-urlencode 'total_marks=20' \
            --data-urlencode 'coefficient=1' \
            --data-urlencode 'description=Creation automatique de regression' \
            "${BASE_URL}/admin/examens/exams/store")"
    fi
    assert_http_ok "$result" "POST creation examen"

    CREATED_EXAM_ID="$(sql "SELECT id FROM exams WHERE name = '${CREATED_EXAM_NAME}' AND academic_year = '${CURRENT_YEAR}' ORDER BY id DESC LIMIT 1;")"
    [[ -n "$CREATED_EXAM_ID" ]] || fail "Examen temporaire introuvable en base apres creation"
    pass "Examen cree en base avec ID ${CREATED_EXAM_ID}"

    local stored_year
    stored_year="$(sql "SELECT academic_year FROM exams WHERE id = ${CREATED_EXAM_ID};")"
    [[ "$stored_year" == "$CURRENT_YEAR" ]] || fail "L'annee academique de l'examen cree est incoherente: $stored_year"
    pass "Annee academique dynamique correcte pour l'examen cree"
}

test_contextual_actions() {
    local view_out="$TMP_DIR/exam_view.html"
    local edit_out="$TMP_DIR/exam_edit.html"
    local result

    log "Verification des boutons contextuels voir et modifier"
    result="$(curl -sS -L -c "$COOKIE_FILE" -b "$COOKIE_FILE" \
        -o "$view_out" \
        -w '%{http_code}|%{url_effective}' \
        "${BASE_URL}/admin/examens/exams/${CREATED_EXAM_ID}/view")"
    assert_http_ok "$result" "Bouton Voir examen"
    assert_contains "$view_out" "$CREATED_EXAM_NAME" "La vue examen affiche l'examen temporaire"

    result="$(curl -sS -L -c "$COOKIE_FILE" -b "$COOKIE_FILE" \
        -o "$edit_out" \
        -w '%{http_code}|%{url_effective}' \
        "${BASE_URL}/admin/examens/exams/${CREATED_EXAM_ID}/edit")"
    assert_http_ok "$result" "Bouton Modifier examen"
    assert_contains "$edit_out" "$CREATED_EXAM_NAME" "Le formulaire edition charge l'examen temporaire"
}

update_exam() {
    local edit_page="$TMP_DIR/exam_edit_form.html"
    local update_out="$TMP_DIR/exam_update_post.html"
    local csrf_name csrf_value raw result class_id marks

    class_id="$(sql "SELECT class_id FROM exams WHERE id = ${CREATED_EXAM_ID};")"
    UPDATED_EXAM_NAME="${CREATED_EXAM_NAME}-UPD"

    log "Mise a jour de l'examen temporaire via POST"
    result="$(curl -sS -L -c "$COOKIE_FILE" -b "$COOKIE_FILE" \
        -o "$edit_page" \
        -w '%{http_code}|%{url_effective}' \
        "${BASE_URL}/admin/examens/exams/${CREATED_EXAM_ID}/edit")"
    assert_http_ok "$result" "Chargement formulaire edition examen"

    raw="$(extract_csrf "$edit_page")"
    csrf_name="${raw%%|*}"
    csrf_value="${raw#*|}"

    if [[ -n "$csrf_name" && -n "$csrf_value" ]]; then
        result="$(curl -sS -c "$COOKIE_FILE" -b "$COOKIE_FILE" \
            -o "$update_out" \
            -w '%{http_code}|%{url_effective}' \
            --data "${csrf_name}=${csrf_value}" \
            --data-urlencode "name=${UPDATED_EXAM_NAME}" \
            --data-urlencode 'exam_type=FINAL' \
            --data-urlencode "class_id=${class_id}" \
            --data-urlencode "exam_date=$(date +%F)" \
            --data-urlencode 'total_marks=20' \
            --data-urlencode 'coefficient=2' \
            --data-urlencode 'status=COMPLETED' \
            --data-urlencode 'description=Mise a jour automatique de regression' \
            "${BASE_URL}/admin/examens/exams/${CREATED_EXAM_ID}/update")"
    else
        result="$(curl -sS -c "$COOKIE_FILE" -b "$COOKIE_FILE" \
            -o "$update_out" \
            -w '%{http_code}|%{url_effective}' \
            --data-urlencode "name=${UPDATED_EXAM_NAME}" \
            --data-urlencode 'exam_type=FINAL' \
            --data-urlencode "class_id=${class_id}" \
            --data-urlencode "exam_date=$(date +%F)" \
            --data-urlencode 'total_marks=20' \
            --data-urlencode 'coefficient=2' \
            --data-urlencode 'status=COMPLETED' \
            --data-urlencode 'description=Mise a jour automatique de regression' \
            "${BASE_URL}/admin/examens/exams/${CREATED_EXAM_ID}/update")"
    fi
    assert_http_ok "$result" "POST mise a jour examen"

    local db_snapshot
    db_snapshot="$(sql "SELECT CONCAT(name, '|', exam_type, '|', total_marks, '|', coefficient) FROM exams WHERE id = ${CREATED_EXAM_ID};")"
    [[ "$db_snapshot" == "${UPDATED_EXAM_NAME}|FINAL|20|2" || "$db_snapshot" == "${UPDATED_EXAM_NAME}|FINAL|20.00|2.00" || "$db_snapshot" == "${UPDATED_EXAM_NAME}|FINAL|20.0|2.0" ]] \
        || fail "Mise a jour SQL incoherente pour l'examen ${CREATED_EXAM_ID}: ${db_snapshot}"
    pass "Verification SQL de la mise a jour de l'examen"
}

test_search_filter_after_update() {
    local result html_file

    html_file="$TMP_DIR/examens_grades_search.html"
    log "Verification de la recherche et du filtre dynamique apres mise a jour"
    result="$(curl -sS -L -c "$COOKIE_FILE" -b "$COOKIE_FILE" \
        -o "$html_file" \
        -w '%{http_code}|%{url_effective}' \
        "${BASE_URL}/admin/examens/grades?academic_year=${CURRENT_YEAR}&search=${UPDATED_EXAM_NAME}&status=COMPLETED&per_page=5&page=1")"
    assert_http_ok "$result" "Recherche examen via liste des notes"
    assert_contains "$html_file" "$UPDATED_EXAM_NAME" "Le filtre retourne l'examen mis a jour"
}

delete_exam_and_verify() {
    local result remaining

    log "Suppression de l'examen temporaire"
    result="$(curl -sS -c "$COOKIE_FILE" -b "$COOKIE_FILE" \
        -o "$TMP_DIR/exam_delete.html" \
        -w '%{http_code}|%{url_effective}' \
        "${BASE_URL}/admin/examens/exams/${CREATED_EXAM_ID}/delete")"
    assert_http_ok "$result" "Bouton Supprimer examen"

    remaining="$(sql "SELECT COUNT(*) FROM exams WHERE id = ${CREATED_EXAM_ID};")"
    [[ "$remaining" == "0" ]] || fail "Suppression SQL incoherente pour l'examen ${CREATED_EXAM_ID}"
    pass "Suppression verifiee en base de donnees"
    CREATED_EXAM_ID=""
}

main() {
    compute_academic_years
    login
    test_dashboard_ui
    test_dynamic_academic_year_filters
    test_dashboard_action_links
    test_filters_and_pagination
    create_exam
    test_contextual_actions
    update_exam
    test_search_filter_after_update
    delete_exam_and_verify

    echo
    pass "Campagne dashboard + CRUD examens terminee avec succes"
    echo "Rapports HTML temporaires: $TMP_DIR"
}

main "$@"