#!/bin/bash

echo "🔧 Script de Correction des Tests - Système de Gestion de Cabinet Médical"
echo "=========================================================================="
echo ""

echo "📝 Étape 1: Sauvegarde des factories actuelles..."
cp database/factories/InvoiceFactory.php database/factories/InvoiceFactory.php.bak
cp database/factories/MedicalRecordFactory.php database/factories/MedicalRecordFactory.php.bak
echo "✅ Sauvegardes créées"
echo ""

echo "📝 Étape 2: Les fichiers suivants nécessitent des corrections manuelles:"
echo ""
echo "   1. database/factories/InvoiceFactory.php"
echo "      → Mettre 'appointment_id' => null"
echo "      → Mettre 'doctor_id' => null"  
echo "      → Mettre 'insurance_id' => null"
echo "      → Mettre 'created_by' => null"
echo "      → Mettre 'updated_by' => null"
echo ""
echo "   2. database/factories/MedicalRecordFactory.php"
echo "      → Ajouter 'created_by' => User::factory()"
echo "      → Ajouter 'updated_by' => User::factory()"
echo "      → Ajouter 'last_accessed_by' => User::factory()"
echo ""

read -p "Avez-vous fait ces modifications? (y/N) " -n 1 -r
echo ""
if [[ ! $REPLY =~ ^[Yy]$ ]]
then
    echo "❌ Veuillez faire les modifications puis relancer ce script"
    exit 1
fi

echo "📝 Étape 3: Formatage du code avec Pint..."
vendor/bin/pint database/factories/InvoiceFactory.php
vendor/bin/pint database/factories/MedicalRecordFactory.php
vendor/bin/pint tests/Feature/Admin/DashboardControllerTest.php
echo "✅ Code formaté"
echo ""

echo "📝 Étape 4: Exécution des tests DashboardController..."
php artisan test --filter=DashboardControllerTest
echo ""

echo "📝 Étape 5: Affichage du résumé..."
php artisan test --filter=DashboardControllerTest 2>&1 | grep "Tests:"
echo ""

echo "✅ Script terminé!"
echo ""
echo "📊 Prochaines étapes recommandées:"
echo "   1. Vérifier que 18-20 tests passent sur 21"
echo "   2. Retirer les tests skippés dans Admin/AppointmentControllerTest.php"
echo "   3. Créer InvoiceControllerTest selon TESTS_IMPLEMENTATION_REPORT.md"
echo ""
echo "📚 Voir RESUME_TESTS.md pour plus de détails"
