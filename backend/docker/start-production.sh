#!/bin/sh
set -eu

: "${APP_KEY:?Set APP_KEY before starting the production API}"
export SERVER_NAME="http://:${PORT:-8080}"
export APP_URL="${APP_URL:-${RENDER_EXTERNAL_URL:-http://localhost:${PORT:-8080}}}"

if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    php artisan migrate --force --no-interaction
fi

if [ "${SEED_EXAMPLE_DATA:-false}" = "true" ]; then
    php artisan db:seed --class=EquipmentSeeder --force --no-interaction
fi

exec frankenphp run --config /etc/caddy/Caddyfile
