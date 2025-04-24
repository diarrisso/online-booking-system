#!/bin/bash
set -e




echo "waite for database ..."
sleep 10

echo "make migration and seed forced..."
php artisan migrate --force
#php artisan migrate --seed --force

echo "new key generate..."
php artisan key:generate --force

echo "cache clear..."
php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

php artisan route:list
echo "Current directory: $(pwd)"
echo "Files in public directory:"
ls -la public/

echo "starting production server..."
php -S 0.0.0.0:"$PORT" -t public
