#!/bin/sh
set -e

cd /var/www/html

if [ ! -f .env ]; then
  cp .env.example .env
fi

# Safe demo defaults when platform env vars are not set.
if [ -z "$APP_ENV" ]; then export APP_ENV=production; fi
if [ -z "$APP_DEBUG" ]; then export APP_DEBUG=false; fi
if [ -z "$APP_URL" ]; then export APP_URL=http://localhost; fi
if [ -z "$DB_CONNECTION" ]; then export DB_CONNECTION=sqlite; fi
if [ -z "$SESSION_DRIVER" ]; then export SESSION_DRIVER=database; fi
if [ -z "$CACHE_STORE" ]; then export CACHE_STORE=database; fi
if [ -z "$QUEUE_CONNECTION" ]; then export QUEUE_CONNECTION=database; fi

php artisan key:generate --force --no-interaction

mkdir -p database storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
touch database/database.sqlite

php artisan migrate:fresh --seed --force --no-interaction
php artisan storage:link --force --no-interaction || true
php artisan config:clear --no-interaction
php artisan route:clear --no-interaction
php artisan view:clear --no-interaction

php artisan serve --host=0.0.0.0 --port=${PORT:-8080}
