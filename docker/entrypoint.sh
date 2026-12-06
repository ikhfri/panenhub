#!/bin/sh
set -e

cd /var/www/html

# Volumes are mounted at runtime, so make sure folders exist and are writable.
mkdir -p storage/app/public storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force --no-interaction
fi

php artisan optimize --no-interaction

exec docker-php-entrypoint "$@"
