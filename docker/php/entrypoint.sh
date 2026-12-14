#!/bin/sh
set -eu

if [ -z "${APP_KEY:-}" ]; then
    key_file="${APP_KEY_FILE:-/var/www/html/storage/app/keys/app.key}"
    mkdir -p "$(dirname "$key_file")"
    if [ ! -s "$key_file" ]; then
        php artisan key:generate --show > "${key_file}.tmp"
        mv "${key_file}.tmp" "$key_file"
    fi
    APP_KEY="$(cat "$key_file")"
    export APP_KEY
fi

if [ "${APP_ENV:-production}" = "production" ]; then
    php artisan config:cache
    php artisan view:cache
fi

exec "$@"
