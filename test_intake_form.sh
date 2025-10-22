#!/bin/bash

echo "🧪 Test du Formulaire d'Admission Digital"
echo "=========================================="
echo ""

# Créer un formulaire de test
echo "1️⃣  Création d'un formulaire de test..."
php artisan tinker --execute="
\$form = App\Models\MedicalIntakeForm::create([
    'first_name' => 'Test',
    'last_name' => 'Patient',
    'phone' => '+41 79 999 99 99',
    'date_of_birth' => '1990-01-01',
]);

echo '\n✅ Formulaire créé avec succès!\n';
echo '📋 ID: ' . \$form->id . '\n';
echo '🔑 Token: ' . \$form->access_token . '\n';
echo '🌐 URL publique: ' . \$form->getPublicUrl() . '\n';
echo '⏰ Expire le: ' . \$form->token_expires_at . '\n';
echo '\n';
echo '🔗 Testez le formulaire en visitant:\n';
echo '   ' . \$form->getPublicUrl() . '\n';
"

echo ""
echo "2️⃣  Vérification des données en base..."
php artisan tinker --execute="
\$count = App\Models\MedicalIntakeForm::count();
echo '\n📊 Nombre total de formulaires: ' . \$count . '\n';

\$latest = App\Models\MedicalIntakeForm::latest()->first();
echo '📝 Dernier formulaire créé:\n';
echo '   - Nom: ' . \$latest->first_name . ' ' . \$latest->last_name . '\n';
echo '   - Statut: ' . \$latest->status->value . '\n';
echo '   - Complété: ' . (\$latest->is_completed ? 'Oui' : 'Non') . '\n';
"

echo ""
echo "3️⃣  Test de validation du token..."
php artisan tinker --execute="
\$form = App\Models\MedicalIntakeForm::latest()->first();
echo '\n🔐 Token valide: ' . (\$form->isTokenValid() ? '✅ Oui' : '❌ Non') . '\n';
"

echo ""
echo "=========================================="
echo "✨ Tests terminés!"
echo ""
echo "📌 Prochaines étapes:"
echo "   1. Visitez l'URL affichée ci-dessus"
echo "   2. Remplissez le formulaire"
echo "   3. Vérifiez la réception dans l'admin"
echo ""
