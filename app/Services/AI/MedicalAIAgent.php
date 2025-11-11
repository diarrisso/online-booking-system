<?php

namespace App\Services\AI;

use App\Models\Consultation;
use App\Models\Patient;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Medical AI Agent
 * Analyzes patient records and generates medical reports using AI
 *
 * Supports: OpenAI GPT-4, Anthropic Claude, Ollama (Local)
 * Security: Protected against prompt injection attacks
 */
class MedicalAIAgent
{
    private string $provider;

    private ?string $apiKey;

    private string $model;

    private PromptSecurityGuard $security;

    public function __construct()
    {
        // Check database settings first, fallback to config
        $this->provider = Setting::get('ai_provider', config('ai.provider', 'ollama'));
        $this->apiKey = Setting::get('ai_api_key', config('ai.api_key'));
        $this->model = Setting::get('ai_model', config('ai.model', 'llama3:70b'));

        // Initialiser le garde de sécurité
        $this->security = new PromptSecurityGuard;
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

        return json_decode($response['content'] ?? '{}', true);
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

        return json_decode($response['content'] ?? '{}', true);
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
            throw new \Exception("Image file not found: {$imagePath}");
        }

        // Build context prompt
        $contextPrompt = $this->buildImageAnalysisContext($imageType, $context);

        // Call appropriate vision API
        try {
            if ($this->provider === 'anthropic') {
                return $this->analyzeImageWithAnthropic($imagePath, $contextPrompt);
            } elseif ($this->provider === 'ollama') {
                return $this->analyzeImageWithOllama($imagePath, $contextPrompt);
            } else {
                // OpenAI GPT-4 Vision
                return $this->analyzeImageWithOpenAI($imagePath, $contextPrompt);
            }
        } catch (\Exception $e) {
            Log::error('Medical image analysis failed', [
                'provider' => $this->provider,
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
     * Build context prompt for image analysis
     */
    private function buildImageAnalysisContext(string $imageType, array $context): string
    {
        $typeDescriptions = [
            'xray' => 'radiographie',
            'ultrasound' => 'échographie',
            'ct' => 'scanner (tomodensitométrie)',
            'mri' => 'IRM (imagerie par résonance magnétique)',
            'ecg' => 'électrocardiogramme',
            'other' => 'image médicale',
        ];

        $imageDesc = $typeDescriptions[$imageType] ?? 'image médicale';

        $prompt = "Tu es un médecin radiologue expert. Analyse cette {$imageDesc} médicale.\n\n";

        // Add patient context if provided
        if (! empty($context['symptoms'])) {
            $prompt .= "Symptômes du patient: {$context['symptoms']}\n";
        }

        if (! empty($context['clinical_question'])) {
            $prompt .= "Question clinique: {$context['clinical_question']}\n";
        }

        if (! empty($context['patient_age'])) {
            $prompt .= "Âge du patient: {$context['patient_age']} ans\n";
        }

        if (! empty($context['patient_history'])) {
            $prompt .= "Antécédents médicaux: {$context['patient_history']}\n";
        }

        $prompt .= "\nFournis une analyse structurée en JSON avec les clés suivantes:\n";
        $prompt .= "- image_quality: Qualité de l'image (excellent, good, poor)\n";
        $prompt .= "- technique_adequacy: Technique d'acquisition adéquate (true/false)\n";
        $prompt .= "- anatomical_region: Région anatomique visualisée\n";
        $prompt .= "- findings: Liste détaillée des observations (array d'objets avec: description, location, severity, clinical_significance)\n";
        $prompt .= "- normal_findings: Structures normalement visualisées (array)\n";
        $prompt .= "- abnormal_findings: Anomalies détectées (array)\n";
        $prompt .= "- diagnosis_suggestions: Diagnostics différentiels possibles (array avec: diagnosis, probability, reasoning)\n";
        $prompt .= "- treatment_recommendations: Suggestions de traitement (array avec: recommendation, priority, rationale)\n";
        $prompt .= "- follow_up_needed: Suivi nécessaire (true/false)\n";
        $prompt .= "- follow_up_recommendations: Recommandations de suivi si nécessaire\n";
        $prompt .= "- urgency_level: Niveau d'urgence (routine, urgent, emergent)\n";
        $prompt .= "- additional_exams: Examens complémentaires recommandés (array)\n";
        $prompt .= "- limitations: Limitations de cette analyse\n";
        $prompt .= "- confidence_score: Score de confiance de l'analyse (0-100)\n\n";
        $prompt .= 'IMPORTANT: Ceci est une aide à la décision médicale. Le diagnostic définitif doit être confirmé par un médecin qualifié.';

        return $prompt;
    }

    /**
     * Analyze image with OpenAI GPT-4 Vision
     */
    private function analyzeImageWithOpenAI(string $imagePath, string $prompt): array
    {
        // Encode image to base64
        $imageData = base64_encode(file_get_contents($imagePath));
        $mimeType = mime_content_type($imagePath);

        $systemPrompt = $this->security->secureSystemPrompt(
            'Tu es un médecin radiologue expert. Tu analyses des images médicales et fournis des observations cliniques détaillées. IMPORTANT: Tes analyses sont des aides à la décision, pas des diagnostics médicaux définitifs.'
        );

        $response = Http::withHeaders([
            'Authorization' => 'Bearer '.$this->apiKey,
            'Content-Type' => 'application/json',
        ])->timeout(120)->post('https://api.openai.com/v1/chat/completions', [
            'model' => 'gpt-4o', // GPT-4 with vision
            'messages' => [
                [
                    'role' => 'system',
                    'content' => $systemPrompt,
                ],
                [
                    'role' => 'user',
                    'content' => [
                        [
                            'type' => 'text',
                            'text' => $prompt,
                        ],
                        [
                            'type' => 'image_url',
                            'image_url' => [
                                'url' => "data:{$mimeType};base64,{$imageData}",
                                'detail' => 'high', // High detail for medical images
                            ],
                        ],
                    ],
                ],
            ],
            'max_tokens' => 2000,
            'temperature' => 0.3, // Lower temperature for medical analysis
        ]);

        if (! $response->successful()) {
            throw new \Exception('OpenAI Vision API error: '.$response->body());
        }

        $data = $response->json();
        $content = $data['choices'][0]['message']['content'] ?? '';

        // Try to parse JSON response
        $analysis = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            // If not valid JSON, return raw content
            return [
                'success' => true,
                'raw_analysis' => $content,
                'findings' => [],
                'diagnosis_suggestions' => [],
                'treatment_recommendations' => [],
            ];
        }

        return array_merge(['success' => true], $analysis);
    }

    /**
     * Analyze image with Anthropic Claude Vision
     */
    private function analyzeImageWithAnthropic(string $imagePath, string $prompt): array
    {
        // Encode image to base64
        $imageData = base64_encode(file_get_contents($imagePath));
        $mimeType = mime_content_type($imagePath);

        $systemPrompt = $this->security->secureSystemPrompt(
            'Tu es un médecin radiologue expert. Tu analyses des images médicales et fournis des observations cliniques détaillées.'
        );

        $response = Http::withHeaders([
            'x-api-key' => $this->apiKey,
            'anthropic-version' => '2023-06-01',
            'Content-Type' => 'application/json',
        ])->timeout(120)->post('https://api.anthropic.com/v1/messages', [
            'model' => 'claude-3-5-sonnet-20241022', // Claude 3.5 Sonnet with vision
            'max_tokens' => 2000,
            'temperature' => 0.3,
            'system' => $systemPrompt,
            'messages' => [
                [
                    'role' => 'user',
                    'content' => [
                        [
                            'type' => 'image',
                            'source' => [
                                'type' => 'base64',
                                'media_type' => $mimeType,
                                'data' => $imageData,
                            ],
                        ],
                        [
                            'type' => 'text',
                            'text' => $prompt,
                        ],
                    ],
                ],
            ],
        ]);

        if (! $response->successful()) {
            throw new \Exception('Anthropic Vision API error: '.$response->body());
        }

        $data = $response->json();
        $content = $data['content'][0]['text'] ?? '';

        // Try to parse JSON response
        $analysis = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return [
                'success' => true,
                'raw_analysis' => $content,
                'findings' => [],
                'diagnosis_suggestions' => [],
                'treatment_recommendations' => [],
            ];
        }

        return array_merge(['success' => true], $analysis);
    }

    /**
     * Analyze image with Ollama LLaVA (Local vision model)
     */
    private function analyzeImageWithOllama(string $imagePath, string $prompt): array
    {
        $ollamaUrl = Setting::get('ollama_url', config('ai.ollama.url', 'http://localhost:11434'));

        // Encode image to base64
        $imageData = base64_encode(file_get_contents($imagePath));

        // Use LLaVA model for vision (or llama3.2-vision)
        $visionModel = Setting::get('ollama_vision_model', 'llava:13b');

        $response = Http::timeout(180)->post("{$ollamaUrl}/api/generate", [
            'model' => $visionModel,
            'prompt' => $prompt,
            'images' => [$imageData],
            'stream' => false,
            'options' => [
                'temperature' => 0.3,
                'num_predict' => 2000,
            ],
        ]);

        if (! $response->successful()) {
            throw new \Exception('Ollama Vision API error: '.$response->body());
        }

        $data = $response->json();
        $content = $data['response'] ?? '';

        // Try to parse JSON response
        $analysis = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return [
                'success' => true,
                'raw_analysis' => $content,
                'findings' => [],
                'diagnosis_suggestions' => [],
                'treatment_recommendations' => [],
            ];
        }

        return array_merge(['success' => true], $analysis);
    }

    /**
     * Call AI API (OpenAI, Anthropic, or Ollama)
     */
    private function callAI(string $prompt, int $maxTokens = 1500, float $temperature = 0.7): array
    {
        try {
            if ($this->provider === 'anthropic') {
                return $this->callAnthropic($prompt, $maxTokens, $temperature);
            } elseif ($this->provider === 'ollama') {
                return $this->callOllama($prompt, $maxTokens, $temperature);
            } else {
                return $this->callOpenAI($prompt, $maxTokens, $temperature);
            }
        } catch (\Exception $e) {
            Log::error('AI API call failed', [
                'provider' => $this->provider,
                'error' => $e->getMessage(),
            ]);

            return [
                'content' => 'Erreur lors de l\'analyse AI: '.$e->getMessage(),
                'error' => true,
            ];
        }
    }

    /**
     * Call OpenAI API
     */
    private function callOpenAI(string $prompt, int $maxTokens, float $temperature): array
    {
        // 🛡️ Sécuriser le prompt système
        $systemPrompt = $this->security->secureSystemPrompt(
            'Tu es un assistant médical expert. Tu analyses des dossiers médicaux et fournis des insights cliniques. Réponds toujours en français, de manière structurée et professionnelle. IMPORTANT: Tes analyses sont des aides à la décision, pas des diagnostics médicaux.'
        );

        $response = Http::withHeaders([
            'Authorization' => 'Bearer '.$this->apiKey,
            'Content-Type' => 'application/json',
        ])->timeout(60)->post('https://api.openai.com/v1/chat/completions', [
            'model' => $this->model,
            'messages' => [
                [
                    'role' => 'system',
                    'content' => $systemPrompt,
                ],
                [
                    'role' => 'user',
                    'content' => $prompt,
                ],
            ],
            'max_tokens' => $maxTokens,
            'temperature' => $temperature,
        ]);

        if (! $response->successful()) {
            throw new \Exception('OpenAI API error: '.$response->body());
        }

        $data = $response->json();

        return [
            'content' => $data['choices'][0]['message']['content'] ?? '',
            'usage' => $data['usage'] ?? [],
        ];
    }

    /**
     * Call Anthropic Claude API
     */
    private function callAnthropic(string $prompt, int $maxTokens, float $temperature): array
    {
        // 🛡️ Sécuriser le prompt système
        $systemPrompt = $this->security->secureSystemPrompt(
            'Tu es un assistant médical expert. Tu analyses des dossiers médicaux et fournis des insights cliniques. Réponds toujours en français, de manière structurée et professionnelle.'
        );

        $response = Http::withHeaders([
            'x-api-key' => $this->apiKey,
            'anthropic-version' => '2023-06-01',
            'Content-Type' => 'application/json',
        ])->timeout(60)->post('https://api.anthropic.com/v1/messages', [
            'model' => $this->model,
            'max_tokens' => $maxTokens,
            'temperature' => $temperature,
            'system' => $systemPrompt,
            'messages' => [
                [
                    'role' => 'user',
                    'content' => $prompt,
                ],
            ],
        ]);

        if (! $response->successful()) {
            throw new \Exception('Anthropic API error: '.$response->body());
        }

        $data = $response->json();

        return [
            'content' => $data['content'][0]['text'] ?? '',
            'usage' => $data['usage'] ?? [],
        ];
    }

    /**
     * Call Ollama API (Local AI - 100% GDPR compliant)
     */
    private function callOllama(string $prompt, int $maxTokens, float $temperature): array
    {
        $ollamaUrl = Setting::get('ollama_url', config('ai.ollama.url', 'http://localhost:11434'));
        $timeout = config('ai.ollama.timeout', 120);

        $systemPrompt = 'Tu es un assistant médical expert. Tu analyses des dossiers médicaux et fournis des insights cliniques. Réponds toujours en français, de manière structurée et professionnelle. IMPORTANT: Tes analyses sont des aides à la décision, pas des diagnostics médicaux.';

        $response = Http::timeout($timeout)->post("{$ollamaUrl}/api/generate", [
            'model' => $this->model,
            'prompt' => $systemPrompt."\n\n".$prompt,
            'stream' => false,
            'options' => [
                'temperature' => $temperature,
                'num_predict' => $maxTokens,
            ],
        ]);

        if (! $response->successful()) {
            throw new \Exception('Ollama API error: '.$response->body());
        }

        $data = $response->json();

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
