  ---
💡 Commandes Utiles

# Voir routes mobile
php artisan route:list --path=mobile

# Tester messaging
curl -H "Authorization: Bearer {token}" \
http://localhost:8000/api/mobile/v1/messages

# Regénérer time slots
php artisan db:seed --class=October2025TimeSlotsSeeder

# Formater code
vendor/bin/pint app/Http/Controllers/Api/Mobile/
