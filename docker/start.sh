#!/bin/sh
set -eu

if [ ! -f .env ]; then
    cp .env.example .env
fi

mkdir -p bootstrap/cache storage/app/public storage/app/private storage/logs \
    storage/framework/cache/data storage/framework/sessions storage/framework/views
rm -f bootstrap/cache/config.php
COMPOSER_ALLOW_SUPERUSER=1 composer install --no-interaction --prefer-dist --no-progress
php artisan package:discover
if ! grep -q '^APP_KEY=[^[:space:]]' .env; then
    php artisan key:generate --force
fi
php artisan migrate --force
php artisan config:clear
php artisan route:cache
chown -R www-data:www-data storage bootstrap/cache
exec php-fpm
