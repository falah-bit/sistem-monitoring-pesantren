#!/bin/sh
set -e

cd /var/www/html

mkdir -p \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache

if [ -d /var/www/html/.env ]; then
    echo "ERROR: .env terdeteksi sebagai direktori. Hapus folder .env lalu salin dari .env.example (cp .env.example .env)." >&2
    exit 1
fi

if [ ! -f /var/www/html/.env ]; then
    cp /var/www/html/.env.example /var/www/html/.env
fi

if ! grep -qE '^APP_KEY=.+' /var/www/html/.env; then
    php artisan key:generate --force --ansi
fi

exec "$@"
