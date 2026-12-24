#!/bin/sh
set -eu

cd /app
: "${APP_KEY:?Set the Laravel application key}"
: "${DB_HOST:?Set the Supabase database host}"
: "${DB_USERNAME:?Set the PostgreSQL role}"
: "${DB_PASSWORD:?Set the PostgreSQL password}"
export APP_ENV=production APP_DEBUG=false LOG_CHANNEL=stderr
export SESSION_SECURE_COOKIE=true SESSION_ENCRYPT=true
export DB_CONNECTION=pgsql DB_SCHEMA=reyken DB_SSLMODE=require
export RAILPACK_SKIP_MIGRATIONS=true

if [ "${RAILWAY_VOLUME_MOUNT_PATH:-}" != "/app/storage/app/public" ]; then
    echo "Attach the product photo volume at /app/storage/app/public." >&2
    exit 1
fi

php artisan config:clear
php artisan migrate --force --no-interaction
php artisan shop:initialize
exec /start-container.sh
