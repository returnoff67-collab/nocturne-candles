#!/usr/bin/env bash
set -e

cd /var/www/html

mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache/data storage/logs storage/app/private/invoices bootstrap/cache

# Ensure SQLite database exists when using sqlite
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    mkdir -p database
    touch database/database.sqlite
    chown -R www-data:www-data database
fi

# Ensure APP_KEY is a valid Laravel base64 key
if [ -z "${APP_KEY}" ] || [[ "${APP_KEY}" != base64:* ]]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
fi

# Recreate storage symlink cleanly
rm -rf public/storage
php artisan storage:link

# Run migrations and seeders
php artisan migrate --force
php artisan db:seed --class=SettingsSeeder --force
php -d memory_limit=384M artisan db:seed --class=ProductSeeder --force
php artisan seo:sitemap

# Cache config, routes, views
php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data storage bootstrap/cache

# Render injects $PORT (default 80)
PORT="${PORT:-80}"
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/:80/:${PORT}/g" /etc/apache2/sites-available/*.conf

exec apache2-foreground
