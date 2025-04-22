#!/bin/bash
set -e

echo "waite for database ..."
sleep 10

echo "make migration..."
php artisan migrate:fresh --seed

echo "cache clear..."
hp artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "serve start..."
php -S 0.0.0.0:${PORT:-8000} -t public
