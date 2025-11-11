#!/usr/bin/env php
<?php

/**
 * Script de test pour l'analyse d'images médicales
 * Teste l'intégration complète avec Ollama
 */

require __DIR__.'/vendor/autoload.php';

use Illuminate\Foundation\Application;
use App\Services\AI\MedicalAIAgent;

// Bootstrap Laravel
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "🏥 Test d'analyse d'images médicales avec IA\n";
echo str_repeat("=", 60) . "\n\n";

// Configuration
echo "✓ Configuration:\n";
echo "  Provider: " . config('ai.provider') . "\n";
echo "  Model: " . config('ai.model') . "\n";
echo "  Enabled: " . (config('ai.enabled') ? 'Oui' : 'Non') . "\n";
echo "  Ollama URL: " . config('ai.ollama.url') . "\n\n";

// Vérifier la connexion à Ollama
echo "🔍 Vérification de la connexion à Ollama...\n";
try {
    $ch = curl_init(config('ai.ollama.url') . '/api/tags');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200) {
        echo "✓ Ollama est accessible\n\n";
    } else {
        echo "✗ Ollama n'est pas accessible (HTTP $httpCode)\n";
        exit(1);
    }
} catch (Exception $e) {
    echo "✗ Erreur de connexion: " . $e->getMessage() . "\n";
    exit(1);
}

// Test d'analyse de texte (diagnostic)
echo "📋 Test 1: Analyse de diagnostic médical (texte)\n";
echo str_repeat("-", 60) . "\n";

try {
    $agent = app(MedicalAIAgent::class);

    $symptoms = "Douleur thoracique, essoufflement, fatigue";
    $context = [
        'age' => 45,
        'gender' => 'male',
        'history' => 'Hypertension',
    ];

    echo "Symptômes: $symptoms\n";
    echo "Âge: 45 ans, Homme\n";
    echo "Historique: Hypertension\n\n";
    echo "Analyse en cours (peut prendre 10-30 secondes)...\n\n";

    $result = $agent->suggestDiagnostic($symptoms, $context);

    if ($result['success']) {
        echo "✓ Analyse réussie!\n\n";
        echo "Diagnostic suggéré:\n";
        if (isset($result['diagnosis_suggestions']) && is_array($result['diagnosis_suggestions'])) {
            foreach ($result['diagnosis_suggestions'] as $idx => $diag) {
                echo "  " . ($idx + 1) . ". " . ($diag['diagnosis'] ?? $diag) . "\n";
                if (isset($diag['probability'])) {
                    echo "     Probabilité: " . $diag['probability'] . "\n";
                }
            }
        } else {
            echo wordwrap($result['diagnosis'] ?? $result['raw_response'] ?? 'Non disponible', 70) . "\n";
        }
        echo "\n";

        if (isset($result['recommendations'])) {
            echo "Recommandations:\n";
            echo wordwrap($result['recommendations'], 70) . "\n\n";
        }

        if (isset($result['urgency'])) {
            echo "Niveau d'urgence: " . strtoupper($result['urgency']) . "\n\n";
        }
    } else {
        echo "✗ Échec de l'analyse: " . ($result['error'] ?? 'Erreur inconnue') . "\n";
    }

} catch (Exception $e) {
    echo "✗ Erreur: " . $e->getMessage() . "\n";
    echo "\nTrace:\n" . $e->getTraceAsString() . "\n";
}

echo "\n" . str_repeat("=", 60) . "\n";
echo "📝 Note: L'analyse d'images réelles nécessite le modèle LLaVA.\n";
echo "Pour tester avec des images:\n";
echo "  ollama pull llava:7b\n";
echo "  Puis modifier AI_MODEL=llava:7b dans .env\n";
echo str_repeat("=", 60) . "\n";
