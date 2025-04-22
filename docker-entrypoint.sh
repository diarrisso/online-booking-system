#!/bin/bash
set -e

echo "waite for database ..."
sleep 10

echo "make migration..."
php artisan migrate --force

echo "cache clear..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "serve start..."
php artisan serve --host=0.0.0.0 --port=${PORT:-8000}
