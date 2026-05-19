#!/usr/bin/env bash
set -e

cd /var/www/html

if [[ -f composer.json && ! -f vendor/autoload.php ]]; then
  echo "[lycol-entrypoint] Installing composer dependencies..."
  composer install --no-interaction --prefer-dist --optimize-autoloader
fi

mkdir -p writable/cache writable/logs writable/session writable/uploads
chown -R www-data:www-data writable || true

exec "$@"
