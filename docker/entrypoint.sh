#!/bin/sh
set -e

cd /var/www/html

# Sesuaikan port Apache dengan env PORT dari PaaS (Render/Railway), default 80.
APACHE_PORT="${PORT:-80}"
sed -ri "s/^Listen [0-9]+/Listen ${APACHE_PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${APACHE_PORT}>/" /etc/apache2/sites-available/*.conf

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

if [ -z "${APP_KEY:-}" ] && ! grep -qE '^APP_KEY=.+' /var/www/html/.env; then
    php artisan key:generate --force --ansi
fi

if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    php artisan migrate --force --ansi
fi

if [ "${RUN_SEED_ROLES:-false}" = "true" ]; then
    php artisan db:seed --class=RoleSeeder --force --ansi
fi

if [ "${RUN_SEED_DEMO:-false}" = "true" ]; then
    php artisan db:seed --force --ansi
fi

exec "$@"
