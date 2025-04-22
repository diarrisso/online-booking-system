#!/bin/bash
set -e

echo "waite for database ..."
sleep 10

echo "make migration..."
php artisan migrate --force

echo "cache clear..."
php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "starting production server..."
php -S 0.0.0.0:${PORT:-8000} -t public
