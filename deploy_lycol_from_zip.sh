#!/usr/bin/env bash
set -euo pipefail

# Deploy LyCol from a zip archive, then start Docker Compose stack.
# Usage:
#   ./deploy_lycol_from_zip.sh /path/to/LyCol_Project_Complete_xxx.zip [local|remote]
#
# Remote mode requires environment variables:
#   REMOTE_DB_HOST, REMOTE_DB_PORT, REMOTE_DB_USER, REMOTE_DB_PASS, REMOTE_DB_NAME

ZIP_PATH="${1:-}"
DEPLOY_MODE="${2:-local}"
TIMESTAMP="$(date +%Y%m%d_%H%M%S)"
WORK_DIR="${HOME}/lycol_deployments"
EXTRACT_DIR="${WORK_DIR}/lycol_${TIMESTAMP}"

if [[ -z "${ZIP_PATH}" ]]; then
  echo "Usage: $0 /path/to/LyCol_Project_Complete_xxx.zip [local|remote]"
  exit 1
fi

if [[ ! -f "${ZIP_PATH}" ]]; then
  echo "Archive not found: ${ZIP_PATH}"
  exit 1
fi

if [[ "${DEPLOY_MODE}" != "local" && "${DEPLOY_MODE}" != "remote" ]]; then
  echo "Invalid mode: ${DEPLOY_MODE}. Use local or remote."
  exit 1
fi

if ! command -v unzip >/dev/null 2>&1; then
  echo "Missing required command: unzip"
  exit 1
fi

if command -v docker-compose >/dev/null 2>&1; then
  COMPOSE_CMD="docker-compose"
elif docker compose version >/dev/null 2>&1; then
  COMPOSE_CMD="docker compose"
else
  echo "Docker Compose not found (docker-compose or docker compose)."
  exit 1
fi

mkdir -p "${EXTRACT_DIR}"

echo "[1/5] Extracting archive..."
unzip -q "${ZIP_PATH}" -d "${EXTRACT_DIR}"

echo "[2/5] Locating docker-apache stack..."
STACK_DIR="$(find "${EXTRACT_DIR}" -type f -path "*/AUDIT_EXPERT_2026_05_11/docker-apache/docker-compose.yml" | head -n 1 | xargs -r dirname)"

if [[ -z "${STACK_DIR}" ]]; then
  STACK_DIR="$(find "${EXTRACT_DIR}" -type f -path "*/docker-apache/docker-compose.yml" | head -n 1 | xargs -r dirname)"
fi

if [[ -z "${STACK_DIR}" ]]; then
  echo "Unable to locate docker-apache/docker-compose.yml in extracted archive."
  exit 1
fi

echo "Stack found: ${STACK_DIR}"
cd "${STACK_DIR}"

echo "[3/5] Preparing environment..."
mkdir -p apache/ssl apache/mods-enabled

if [[ "${DEPLOY_MODE}" == "remote" ]]; then
  : "${REMOTE_DB_HOST:?REMOTE_DB_HOST is required in remote mode}"
  : "${REMOTE_DB_PORT:?REMOTE_DB_PORT is required in remote mode}"
  : "${REMOTE_DB_USER:?REMOTE_DB_USER is required in remote mode}"
  : "${REMOTE_DB_PASS:?REMOTE_DB_PASS is required in remote mode}"
  : "${REMOTE_DB_NAME:?REMOTE_DB_NAME is required in remote mode}"
fi

echo "[4/5] Starting Docker services (${DEPLOY_MODE} mode)..."
if [[ "${DEPLOY_MODE}" == "local" ]]; then
  ${COMPOSE_CMD} up -d --build
else
  ${COMPOSE_CMD} -f docker-compose.remote-db.yml up -d --build
fi

echo "[5/5] Deployment summary"
${COMPOSE_CMD} ps

echo
echo "Deployment completed."
echo "Extracted project path: ${EXTRACT_DIR}"
echo "Docker stack path: ${STACK_DIR}"
echo "Application URL: http://localhost"
echo
if [[ "${DEPLOY_MODE}" == "remote" ]]; then
  echo "Remote DB host used: ${REMOTE_DB_HOST}:${REMOTE_DB_PORT}"
fi
