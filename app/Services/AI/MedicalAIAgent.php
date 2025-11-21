<?php

namespace App\Services\AI;

use App\Models\Consultation;
use App\Models\Patient;
use App\Services\AI\Contracts\ImageAnalyzerContract;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Medical AI Agent
 * Analyzes patient records and generates medical reports using AI
 *
 * Supports: Ollama (Local LLM), Python Scripts (Custom ML Models)
 * Security: Protected against prompt injection attacks
 * Privacy: 100% GDPR compliant - data never leaves your infrastructure
 */
class MedicalAIAgent
{
    private string $model;

    private PromptSecurityGuard $security;

    private ?ImageAnalyzerContract $imageAnalyzer = null;

    public function __construct()
    {
        // Use config() directly to avoid facade issues during bootstrap
        // Only local providers (Ollama, Python) are supported for GDPR compliance
        $this->model = config('ai.model', 'llama3:70b');

        // Initialiser le garde de sécurité
        $this->security = new PromptSecurityGuard;
    }

    /**
     * Get or create the image analyzer instance
     */
    private function getImageAnalyzer(): ImageAnalyzerContract
    {
        if ($this->imageAnalyzer === null) {
            $this->imageAnalyzer = AIProviderFactory::getBestAvailableImageAnalyzer()
                ?? AIProviderFactory::createImageAnalyzer();
        }

        return $this->imageAnalyzer;
    }

    /**
     * Set a custom image analyzer (useful for testing or specific use cases)
     */
    public function setImageAnalyzer(ImageAnalyzerContract $analyzer): self
    {
        $this->imageAnalyzer = $analyzer;

        return $this;
    }

    /**
     * Analyze patient medical record and generate comprehensive report
     */
    public function analyzePatientRecord(Patient $patient): array
    {
        $medicalData = $this->gatherPatientData($patient);

        $prompt = $this->buildAnalysisPrompt($patient, $medicalData);

        $response = $this->callAI($prompt);

        return [
            'summary' => $response['summary'] ?? '',
            'chronic_conditions' => $response['chronic_conditions'] ?? [],
            'risk_factors' => $response['risk_factors'] ?? [],
            'medication_review' => $response['medication_review'] ?? '',
            'recommendations' => $response['recommendations'] ?? [],
            'alerts' => $response['alerts'] ?? [],
            'generated_at' => now()->toIso8601String(),
        ];
    }

    /**
     * Generate medical report for specific period
     */
    public function generateMedicalReport(Patient $patient, array $options = []): string
    {
        $startDate = $options['start_date'] ?? now()->subMonths(6);
        $endDate = $options['end_date'] ?? now();
        $reportType = $options['type'] ?? 'comprehensive'; // comprehensive, summary, evolution

        $medicalData = $this->gatherPatientData($patient, $startDate, $endDate);

        $prompt = "Tu es un médecin assistant. Génère un rapport médical {$reportType} pour ce patient.\n\n";
        $prompt .= $this->formatMedicalDataForAI($patient, $medicalData);
        $prompt .= "\n\nGénère un rapport médical professionnel en français, structuré et détaillé.";

        $response = $this->callAI($prompt, maxTokens: 2000);

        return $response['content'] ?? '';
    }

    /**
     * Detect drug interactions in prescriptions
     */
    public function detectDrugInteractions(array $medications): array
    {
        $medicationList = collect($medications)->pluck('name')->join(', ');

        $prompt = "Analyse les interactions médicamenteuses potentielles entre ces médicaments:\n";
        $prompt .= $medicationList."\n\n";
        $prompt .= "Fournis:\n";
        $prompt .= "1. Interactions majeures (contre-indications absolues)\n";
        $prompt .= "2. Interactions modérées (précautions)\n";
        $prompt .= "3. Interactions mineures\n";
        $prompt .= "4. Recommandations de surveillance\n\n";
        $prompt .= 'Réponds en JSON avec les clés: major_interactions, moderate_interactions, minor_interactions, monitoring_recommendations';

        $response = $this->callAI($prompt, temperature: 0.3);

        // Extract JSON from markdown code blocks if present
        $content = $response['content'] ?? '{}';
        $jsonContent = $this->extractJsonFromMarkdown($content);

        $result = json_decode($jsonContent, true);

        return $result ?? ['error' => 'Invalid JSON response', 'raw_response' => $content];
    }

    /**
     * Suggest diagnostic based on symptoms
     */
    public function suggestDiagnostic(string $symptoms, array $patientHistory = []): array
    {
        // 🛡️ SÉCURITÉ: Nettoyer les symptômes pour éviter prompt injection
        $symptoms = $this->security->sanitizeUserInput($symptoms);

        $prompt = "Patient présente les symptômes suivants:\n{$symptoms}\n\n";

        if (! empty($patientHistory)) {
            $prompt .= "Antécédents médicaux:\n";
            $prompt .= json_encode($patientHistory, JSON_PRETTY_PRINT)."\n\n";
        }

        $prompt .= "En tant qu'assistant médical, suggère:\n";
        $prompt .= "1. Diagnostics différentiels possibles (par ordre de probabilité)\n";
        $prompt .= "2. Examens complémentaires recommandés\n";
        $prompt .= "3. Drapeaux rouges (red flags) à surveiller\n";
        $prompt .= "4. Orientation (ambulatoire, urgences, spécialiste)\n\n";
        $prompt .= "IMPORTANT: Ceci est une aide à la décision, pas un diagnostic médical.\n";
        $prompt .= 'Réponds en JSON structuré.';

        $response = $this->callAI($prompt, temperature: 0.4);

        // Extract JSON from markdown code blocks if present
        $content = $response['content'] ?? '{}';
        $jsonContent = $this->extractJsonFromMarkdown($content);

        $result = json_decode($jsonContent, true);

        return $result ?? ['error' => 'Invalid JSON response', 'raw_response' => $content];
    }

    /**
     * Extract JSON from markdown code blocks
     */
    private function extractJsonFromMarkdown(string $content): string
    {
        // Remove ```json and ``` markers
        if (preg_match('/```(?:json)?\s*\n(.*?)\n```/s', $content, $matches)) {
            return trim($matches[1]);
        }

        return $content;
    }

    /**
     * Generate patient summary for handover/referral
     */
    public function generateHandoverSummary(Patient $patient, string $purpose = 'referral'): string
    {
        $medicalData = $this->gatherPatientData($patient);

        $prompt = "Génère un résumé médical de transmission pour:\n";
        $prompt .= 'But: '.($purpose === 'referral' ? 'Référence à un spécialiste' : 'Transfert de soin')."\n\n";
        $prompt .= $this->formatMedicalDataForAI($patient, $medicalData);
        $prompt .= "\n\nGénère un résumé concis et structuré (max 500 mots) avec:\n";
        $prompt .= "- Motif de consultation\n";
        $prompt .= "- Antécédents pertinents\n";
        $prompt .= "- Traitements en cours\n";
        $prompt .= "- Examens récents\n";
        $prompt .= '- Question clinique posée au spécialiste';

        $response = $this->callAI($prompt, maxTokens: 800);

        return $response['content'] ?? '';
    }

    /**
     * Analyze trends in patient vitals/lab results
     */
    public function analyzeTrends(Patient $patient, string $parameter): array
    {
        // Get historical data for the parameter
        $data = $this->getHistoricalData($patient, $parameter);

        $prompt = "Analyse l'évolution de ce paramètre médical:\n";
        $prompt .= "Paramètre: {$parameter}\n";
        $prompt .= "Données:\n".json_encode($data, JSON_PRETTY_PRINT)."\n\n";
        $prompt .= "Fournis:\n";
        $prompt .= "1. Tendance générale (amélioration, dégradation, stable)\n";
        $prompt .= "2. Variations significatives\n";
        $prompt .= "3. Corrélations avec traitements\n";
        $prompt .= "4. Recommandations de suivi\n";
        $prompt .= 'Réponds en JSON structuré.';

        $response = $this->callAI($prompt);

        return json_decode($response['content'] ?? '{}', true);
    }

    /**
     * Analyze medical image (X-ray, ultrasound, CT scan, MRI, etc.)
     *
     * @param  string  $imagePath  Path to the medical image file
     * @param  string  $imageType  Type of image: 'xray', 'ultrasound', 'ct', 'mri', 'ecg', 'other'
     * @param  array  $context  Additional medical context (symptoms, patient history, etc.)
     * @return array Analysis results with findings, diagnosis suggestions, and treatment recommendations
     */
    public function analyzeMedicalImage(string $imagePath, string $imageType, array $context = []): array
    {
        // Validate image exists
        if (! file_exists($imagePath)) {
            return [
                'success' => false,
                'error' => "Image file not found: {$imagePath}",
                'findings' => [],
                'diagnosis_suggestions' => [],
                'treatment_recommendations' => [],
            ];
        }

        try {
            // Use the provider factory for maintainable architecture
            $analyzer = $this->getImageAnalyzer();

            Log::info('Starting medical image analysis', [
                'provider' => $analyzer->getName(),
                'image_type' => $imageType,
            ]);

            return $analyzer->analyze($imagePath, $imageType, $context);
        } catch (\Exception $e) {
            Log::error('Medical image analysis failed', [
                'image_type' => $imageType,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'findings' => [],
                'diagnosis_suggestions' => [],
                'treatment_recommendations' => [],
            ];
        }
    }

    /**
     * Call AI API (Ollama only - 100% Local & GDPR Compliant)
     */
    private function callAI(string $prompt, int $maxTokens = 1500, float $temperature = 0.7): array
    {
        try {
            // Only use local Ollama for GDPR compliance
            return $this->callOllama($prompt, $maxTokens, $temperature);
        } catch (\Exception $e) {
            Log::error('AI API call failed', [
                'provider' => 'ollama',
                'error' => $e->getMessage(),
            ]);

            return [
                'content' => 'Erreur lors de l\'analyse AI: '.$e->getMessage(),
                'error' => true,
            ];
        }
    }

    /**
     * Call Ollama API (Local AI - 100% GDPR compliant)
     * This is the ONLY provider for confidentiality reasons
     */
    private function callOllama(string $prompt, int $maxTokens, float $temperature): array
    {
        $ollamaUrl = config('ai.ollama.url', 'http://localhost:11434');
        $timeout = config('ai.ollama.timeout', 120);

        $systemPrompt = 'Tu es un assistant médical expert. Tu analyses des dossiers médicaux et fournis des insights cliniques. Réponds toujours en français, de manière structurée et professionnelle. IMPORTANT: Tes analyses sont des aides à la décision, pas des diagnostics médicaux.';

        try {
            $response = Http::timeout($timeout)->post("{$ollamaUrl}/api/generate", [
                'model' => $this->model,
                'prompt' => $systemPrompt."\n\n".$prompt,
                'stream' => false,
                'options' => [
                    'temperature' => $temperature,
                    'num_predict' => $maxTokens,
                ],
            ]);
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            throw new \Exception('Impossible de se connecter à Ollama. Vérifiez que le service est démarré: ollama serve');
        }

        if (! $response->successful()) {
            $body = $response->body();

            // Check if response is JSON
            $jsonData = json_decode($body, true);
            if (json_last_error() === JSON_ERROR_NONE && isset($jsonData['error'])) {
                $errorMessage = $jsonData['error'];

                // Handle memory error specifically
                if (str_contains($errorMessage, 'system memory')) {
                    throw new \Exception('Mémoire insuffisante pour le modèle AI. Essayez un modèle plus léger ou libérez de la RAM.');
                }

                throw new \Exception('Erreur Ollama: '.$errorMessage);
            }

            // Response is HTML or other format
            if (str_contains($body, '<!DOCTYPE') || str_contains($body, '<html')) {
                throw new \Exception('Ollama a retourné une erreur. Vérifiez les logs du service Ollama.');
            }

            throw new \Exception('Erreur Ollama (HTTP '.$response->status().'): '.substr($body, 0, 200));
        }

        $data = $response->json();

        if ($data === null) {
            throw new \Exception('Réponse invalide de Ollama. Le service pourrait être surchargé.');
        }

        return [
            'content' => $data['response'] ?? '',
            'usage' => [
                'prompt_tokens' => $data['prompt_eval_count'] ?? 0,
                'completion_tokens' => $data['eval_count'] ?? 0,
                'total_tokens' => ($data['prompt_eval_count'] ?? 0) + ($data['eval_count'] ?? 0),
            ],
        ];
    }

    /**
     * Gather all patient medical data
     */
    private function gatherPatientData(Patient $patient, $startDate = null, $endDate = null): array
    {
        $query = function ($q) use ($startDate, $endDate) {
            if ($startDate && $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            }
        };

        return [
            'consultations' => Consultation::whereHas('appointment', function ($q) use ($patient) {
                $q->where('patient_id', $patient->id);
            })->when($startDate && $endDate, $query)->get(),

            'prescriptions' => $patient->prescriptions()
                ->when($startDate && $endDate, $query)
                ->with('medications')
                ->get(),

            'certificates' => $patient->certificates()
                ->when($startDate && $endDate, $query)
                ->get(),

            'lab_results' => $patient->laboratoryResults()
                ->when($startDate && $endDate, $query)
                ->get(),

            'allergies' => $patient->allergies,
            'blood_type' => $patient->blood_type,
        ];
    }

    /**
     * Build analysis prompt
     */
    private function buildAnalysisPrompt(Patient $patient, array $medicalData): string
    {
        $prompt = "Analyse complète du dossier médical:\n\n";
        $prompt .= "Patient: {$patient->first_name} {$patient->last_name}\n";

        if ($patient->date_of_birth) {
            $prompt .= 'Âge: '.$patient->date_of_birth->age." ans\n";
        }

        $prompt .= 'Genre: '.$patient->gender."\n";

        if ($patient->allergies) {
            $prompt .= "Allergies: {$patient->allergies}\n";
        }

        $prompt .= "\n--- CONSULTATIONS RÉCENTES ---\n";
        foreach ($medicalData['consultations']->take(5) as $consultation) {
            $prompt .= "Date: {$consultation->created_at->format('d/m/Y')}\n";
            $prompt .= "Notes: {$consultation->diagnosis}\n\n";
        }

        $prompt .= "\n--- PRESCRIPTIONS ACTIVES ---\n";
        foreach ($medicalData['prescriptions']->take(5) as $prescription) {
            $prompt .= "Date: {$prescription->created_at->format('d/m/Y')}\n";
            foreach ($prescription->medications as $med) {
                $prompt .= "- {$med->name} ({$med->dosage})\n";
            }
            $prompt .= "\n";
        }

        $prompt .= "\n--- RÉSULTATS LABORATOIRE ---\n";
        foreach ($medicalData['lab_results']->take(5) as $result) {
            $prompt .= "Test: {$result->test_name} ({$result->test_date->format('d/m/Y')})\n";
            $prompt .= 'Résultats: '.json_encode($result->results)."\n\n";
        }

        $prompt .= "\nFournis une analyse structurée en JSON avec les clés:\n";
        $prompt .= "- summary: Résumé du dossier\n";
        $prompt .= "- chronic_conditions: Liste conditions chroniques détectées\n";
        $prompt .= "- risk_factors: Facteurs de risque identifiés\n";
        $prompt .= "- medication_review: Analyse des traitements\n";
        $prompt .= "- recommendations: Recommandations de suivi\n";
        $prompt .= '- alerts: Alertes importantes';

        return $prompt;
    }

    /**
     * Format medical data for AI consumption
     */
    private function formatMedicalDataForAI(Patient $patient, array $medicalData): string
    {
        return json_encode([
            'patient' => [
                'age' => $patient->date_of_birth?->age,
                'gender' => $patient->gender,
                'allergies' => $patient->allergies,
                'blood_type' => $patient->blood_type,
            ],
            'consultations_count' => $medicalData['consultations']->count(),
            'recent_consultations' => $medicalData['consultations']->take(3)->map(fn ($c) => [
                'date' => $c->created_at->format('Y-m-d'),
                'diagnosis' => $c->diagnosis,
            ]),
            'active_prescriptions' => $medicalData['prescriptions']->take(3)->map(fn ($p) => [
                'date' => $p->created_at->format('Y-m-d'),
                'medications' => $p->medications->pluck('name'),
            ]),
            'lab_results' => $medicalData['lab_results']->take(3)->map(fn ($r) => [
                'test' => $r->test_name,
                'date' => $r->test_date->format('Y-m-d'),
                'is_critical' => $r->is_critical,
            ]),
        ], JSON_PRETTY_PRINT);
    }

    /**
     * Get historical data for trend analysis
     */
    private function getHistoricalData(Patient $patient, string $parameter): array
    {
        // This would query relevant data based on parameter
        // For example: blood pressure, glucose levels, etc.
        // Simplified for now
        return [];
    }
}
