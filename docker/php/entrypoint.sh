#!/bin/sh
set -e

mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache || true

if [ -f .env ]; then
  if ! grep -q '^APP_KEY=base64:' .env; then
    php artisan key:generate --force || true
  fi

  php artisan config:clear || true
  php artisan route:clear || true

  if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force || true
  fi

  if [ "${RUN_SEEDERS:-true}" = "true" ]; then
    php artisan db:seed --force || true
  fi
fi

exec "$@"
