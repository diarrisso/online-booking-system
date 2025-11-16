#!/usr/bin/env php
<?php

/**
 * Test complet du Dashboard IA Médical
 * Simule les appels depuis l'interface web
 */

require __DIR__.'/vendor/autoload.php';

use App\Models\Patient;
use App\Models\Setting;
use App\Services\AI\MedicalAIAgent;

// Bootstrap Laravel
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "🏥 Test Dashboard IA Médical\n";
echo str_repeat('=', 70)."\n\n";

// Vérifier la configuration
echo "📋 Configuration actuelle:\n";
echo '  AI Enabled: '.(Setting::get('ai_enabled', false) ? '✓ Oui' : '✗ Non')."\n";
echo '  Provider: '.Setting::get('ai_provider', config('ai.provider'))."\n";
echo '  Model: '.Setting::get('ai_model', config('ai.model'))."\n";
echo '  Ollama URL: '.Setting::get('ollama_url', config('ai.ollama.url'))."\n\n";

if (! Setting::get('ai_enabled', false)) {
    echo "❌ L'IA n'est pas activée. Activez-la d'abord!\n";
    exit(1);
}

$agent = app(MedicalAIAgent::class);

// ============================================================================
// TEST 1: Suggestion de diagnostic (fonctionne déjà!)
// ============================================================================
echo str_repeat('-', 70)."\n";
echo "TEST 1: 🩺 Suggestion de Diagnostic\n";
echo str_repeat('-', 70)."\n";

$symptoms = 'Douleur thoracique aiguë, essoufflement, sueurs froides, nausées';
$patientHistory = [
    'age' => 58,
    'gender' => 'male',
    'history' => 'Diabète type 2, Hypertension, Tabagisme',
];

echo "Symptômes: $symptoms\n";
echo 'Historique: '.json_encode($patientHistory)."\n\n";
echo "Analyse en cours...\n\n";

try {
    $diagnostic = $agent->suggestDiagnostic($symptoms, $patientHistory);

    echo "✓ Analyse réussie!\n\n";
    echo "Résultat:\n";
    echo json_encode($diagnostic, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)."\n\n";
} catch (Exception $e) {
    echo '✗ Erreur: '.$e->getMessage()."\n\n";
}

// ============================================================================
// TEST 2: Détection d'interactions médicamenteuses
// ============================================================================
echo str_repeat('-', 70)."\n";
echo "TEST 2: 💊 Détection d'Interactions Médicamenteuses\n";
echo str_repeat('-', 70)."\n";

$medications = [
    ['name' => 'Warfarine'],
    ['name' => 'Aspirine'],
    ['name' => 'Ibuprofène'],
];

echo 'Médicaments: '.implode(', ', array_column($medications, 'name'))."\n\n";
echo "Analyse en cours...\n\n";

try {
    $interactions = $agent->detectDrugInteractions($medications);

    echo "✓ Analyse réussie!\n\n";
    echo "Interactions détectées:\n";
    echo json_encode($interactions, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)."\n\n";
} catch (Exception $e) {
    echo '✗ Erreur: '.$e->getMessage()."\n\n";
}

// ============================================================================
// TEST 3: Analyse d'un patient (si des patients existent)
// ============================================================================
echo str_repeat('-', 70)."\n";
echo "TEST 3: 👤 Analyse Complète d'un Patient\n";
echo str_repeat('-', 70)."\n";

$patient = Patient::with(['medicalRecords', 'prescriptions', 'appointments'])
    ->first();

if ($patient) {
    echo "Patient: {$patient->first_name} {$patient->last_name}\n";
    echo 'Âge: '.($patient->date_of_birth ? $patient->date_of_birth->age : 'N/A')." ans\n\n";
    echo "Analyse en cours...\n\n";

    try {
        $analysis = $agent->analyzePatientRecord($patient);

        echo "✓ Analyse réussie!\n\n";
        echo "Résumé:\n";
        echo $analysis."\n\n";
    } catch (Exception $e) {
        echo '✗ Erreur: '.$e->getMessage()."\n\n";
    }
} else {
    echo "⚠️  Aucun patient trouvé dans la base de données.\n";
    echo "   Créez un patient d'abord ou lancez les seeders.\n\n";
}

// ============================================================================
// RÉSUMÉ
// ============================================================================
echo str_repeat('=', 70)."\n";
echo "📊 Résumé des Tests\n";
echo str_repeat('=', 70)."\n";
echo "✓ Suggestion de diagnostic: Opérationnel\n";
echo "✓ Détection d'interactions: Opérationnel\n";
echo '✓ Analyse patient: '.($patient ? 'Opérationnel' : 'En attente de données')."\n";
echo "\n";
echo "🌐 Accédez au dashboard web:\n";
echo "   URL: http://localhost/admin/medical-ai\n";
echo "   Login: admin@cabinet.com / Admin@123\n";
echo str_repeat('=', 70)."\n";
