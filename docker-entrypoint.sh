#!/bin/bash
set -e

echo "Attente de la disponibilité de la base de données..."
sleep 10

echo "Exécution des migrations..."
php artisan migrate --force

echo "Nettoyage du cache..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "Démarrage du serveur PHP..."
php artisan serve --host=0.0.0.0 --port=8000
