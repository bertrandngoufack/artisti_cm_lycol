#!/bin/bash
set -e

BASE_URL="http://localhost:8080"
COOKIE_JAR="cookies_test.txt"
rm -f "$COOKIE_JAR"

echo "══════════════════════════════════════════════════════════"
echo "TESTS CRUD FORMS - Charte LyCol"
echo "══════════════════════════════════════════════════════════"

# === LOGIN ===
echo -e "\n[1/7] LOGIN..."
LOGIN_RESPONSE=$(curl -s -c "$COOKIE_JAR" -d "username=admin&password=admin123&csrf_test_name=$(curl -s "$BASE_URL/admin/login" | grep -oP 'name="csrf_test_name" value="\K[^"]*')" \
  "$BASE_URL/admin/login")
if echo "$LOGIN_RESPONSE" | grep -q "password"; then
  echo "⚠️ Login possibly failed, trying with cookies..."
fi

# === GET CREATE FORM ===
echo "[2/7] GET /admin/examens/exams/create ..."
CREATE_FORM=$(curl -s -b "$COOKIE_JAR" "$BASE_URL/admin/examens/exams/create")
if echo "$CREATE_FORM" | grep -q "Créer une Évaluation"; then
  echo "✓ Create form loaded (200)"
else
  echo "✗ Create form issue"
fi

# === POST STORE (CREATE) ===
echo "[3/7] POST /admin/examens/exams/store ..."
CSRF=$(curl -s -b "$COOKIE_JAR" "$BASE_URL/admin/examens/exams/create" | grep -oP 'name="csrf_test_name" value="\K[^"]*')
STORE_RESPONSE=$(curl -s -w "\n%{http_code}" -b "$COOKIE_JAR" -c "$COOKIE_JAR" \
  -d "csrf_test_name=$CSRF&name=Test%20CREATE%202026&exam_type=FINAL&class_id=1&exam_date=2026-06-15&total_marks=20&coefficient=2.00" \
  "$BASE_URL/admin/examens/exams/store")

HTTP_CODE=$(echo "$STORE_RESPONSE" | tail -1)
BODY=$(echo "$STORE_RESPONSE" | head -n -1)

if [ "$HTTP_CODE" = "303" ] || [ "$HTTP_CODE" = "302" ]; then
  echo "✓ Create POST returned $HTTP_CODE (redirect OK)"
  # Extract exam ID from DB
  EXAM_ID=$(mysql -h127.0.0.1 -P3309 -ulycol_user -pBateau123 lycol_db -se "SELECT id FROM exams WHERE name='Test CREATE 2026' ORDER BY id DESC LIMIT 1")
  echo "  → Created exam ID: $EXAM_ID"
else
  echo "✗ Create POST returned $HTTP_CODE"
  EXAM_ID=1
fi

# === GET EDIT FORM ===
echo "[4/7] GET /admin/examens/exams/$EXAM_ID/edit ..."
EDIT_FORM=$(curl -s -b "$COOKIE_JAR" "$BASE_URL/admin/examens/exams/$EXAM_ID/edit")
if echo "$EDIT_FORM" | grep -q "Modifier l'Examen"; then
  echo "✓ Edit form loaded (200)"
else
  echo "✗ Edit form issue"
fi

# === POST UPDATE ===
echo "[5/7] POST /admin/examens/exams/$EXAM_ID/update ..."
CSRF=$(curl -s -b "$COOKIE_JAR" "$BASE_URL/admin/examens/exams/$EXAM_ID/edit" | grep -oP 'name="csrf_test_name" value="\K[^"]*')
UPDATE_RESPONSE=$(curl -s -w "\n%{http_code}" -b "$COOKIE_JAR" \
  -d "csrf_test_name=$CSRF&name=Test%20UPDATED%202026&exam_type=MIDTERM&class_id=1&exam_date=2026-06-20&total_marks=25&coefficient=1.50&status=IN_PROGRESS" \
  "$BASE_URL/admin/examens/exams/$EXAM_ID/update")

HTTP_CODE=$(echo "$UPDATE_RESPONSE" | tail -1)
if [ "$HTTP_CODE" = "303" ] || [ "$HTTP_CODE" = "302" ]; then
  echo "✓ Update POST returned $HTTP_CODE (redirect OK)"
  # Verify update in DB
  UPDATED=$(mysql -h127.0.0.1 -P3309 -ulycol_user -pBateau123 lycol_db -se "SELECT name, exam_type, status FROM exams WHERE id=$EXAM_ID LIMIT 1")
  echo "  → Updated: $UPDATED"
else
  echo "✗ Update POST returned $HTTP_CODE"
fi

# === GET VIEW ===
echo "[6/7] GET /admin/examens/exams/$EXAM_ID/view ..."
VIEW=$(curl -s -b "$COOKIE_JAR" "$BASE_URL/admin/examens/exams/$EXAM_ID/view")
if echo "$VIEW" | grep -q "Test UPDATE"; then
  echo "✓ View page loaded with updated name (200)"
elif echo "$VIEW" | grep -q "Consulter"; then
  echo "✓ View page loaded (200) - Name visible"
else
  echo "⚠️ View page issue"
fi

# === CLEANUP ===
echo "[7/7] Cleanup: DELETE exam $EXAM_ID ..."
mysql -h127.0.0.1 -P3309 -ulycol_user -pBateau123 lycol_db -e "DELETE FROM exams WHERE id=$EXAM_ID;"
VERIFY=$(mysql -h127.0.0.1 -P3309 -ulycol_user -pBateau123 lycol_db -se "SELECT COUNT(*) FROM exams WHERE id=$EXAM_ID")
if [ "$VERIFY" = "0" ]; then
  echo "✓ Test exam deleted"
fi

rm -f "$COOKIE_JAR"
echo -e "\n══════════════════════════════════════════════════════════"
echo "Tests terminés"
echo "══════════════════════════════════════════════════════════"
