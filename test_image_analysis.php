#!/usr/bin/env php
<?php

/**
 * Script de test pour l'analyse d'images médicales
 * Teste l'intégration complète avec Ollama
 */

require __DIR__.'/vendor/autoload.php';

use App\Services\AI\MedicalAIAgent;

// Bootstrap Laravel
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "🏥 Test d'analyse d'images médicales avec IA\n";
echo str_repeat('=', 60)."\n\n";

// Configuration
echo "✓ Configuration:\n";
echo '  Provider: '.config('ai.provider')."\n";
echo '  Model: '.config('ai.model')."\n";
echo '  Enabled: '.(config('ai.enabled') ? 'Oui' : 'Non')."\n";
echo '  Ollama URL: '.config('ai.ollama.url')."\n\n";

// Vérifier la connexion à Ollama
echo "🔍 Vérification de la connexion à Ollama...\n";
try {
    $ch = curl_init(config('ai.ollama.url').'/api/tags');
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
    echo '✗ Erreur de connexion: '.$e->getMessage()."\n";
    exit(1);
}

// Test d'analyse de texte (diagnostic)
echo "📋 Test 1: Analyse de diagnostic médical (texte)\n";
echo str_repeat('-', 60)."\n";

try {
    $agent = app(MedicalAIAgent::class);

    $symptoms = 'Douleur thoracique, essoufflement, fatigue';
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

    if (isset($result['error'])) {
        echo "✗ Échec de l'analyse: ".$result['error']."\n";
        if (isset($result['raw_response'])) {
            echo "\nRéponse brute:\n".$result['raw_response']."\n";
        }
    } else {
        echo "✓ Analyse réussie!\n\n";

        // Display diagnostic suggestions
        if (isset($result['diagnostic_suggestions']) && is_array($result['diagnostic_suggestions'])) {
            echo "Suggestions de diagnostic:\n";
            foreach ($result['diagnostic_suggestions'] as $idx => $diag) {
                if (is_array($diag)) {
                    echo '  '.($idx + 1).'. '.($diag['symptom'] ?? 'Symptôme inconnu')."\n";
                    if (isset($diag['causes'])) {
                        echo '     Causes possibles: '.implode(', ', $diag['causes'])."\n";
                    }
                    if (isset($diag['recommandations']) && is_array($diag['recommandations'])) {
                        echo '     Recommandations: '.implode(' ', $diag['recommandations'])."\n";
                    }
                } else {
                    echo '  '.($idx + 1).'. '.$diag."\n";
                }
                echo "\n";
            }
        }

        // Display general recommendations
        if (isset($result['recommandations_generales']) && is_array($result['recommandations_generales'])) {
            echo "Recommandations générales:\n";
            foreach ($result['recommandations_generales'] as $idx => $rec) {
                echo '  '.($idx + 1).'. '.$rec."\n";
            }
            echo "\n";
        }

        // Display full result for debugging
        echo "Réponse complète (JSON):\n";
        echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)."\n\n";
    }

} catch (Exception $e) {
    echo '✗ Erreur: '.$e->getMessage()."\n";
    echo "\nTrace:\n".$e->getTraceAsString()."\n";
}

echo "\n".str_repeat('=', 60)."\n";
echo "📝 Note: L'analyse d'images réelles nécessite le modèle LLaVA.\n";
echo "Pour tester avec des images:\n";
echo "  ollama pull llava:7b\n";
echo "  Puis modifier AI_MODEL=llava:7b dans .env\n";
echo str_repeat('=', 60)."\n";
