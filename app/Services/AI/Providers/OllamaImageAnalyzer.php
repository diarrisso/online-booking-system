<?php

namespace App\Services\AI\Providers;

use App\Services\AI\Contracts\ImageAnalyzerContract;
use App\Services\AI\DTOs\ImageAnalysisResult;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OllamaImageAnalyzer implements ImageAnalyzerContract
{
    private string $baseUrl;

    private string $model;

    private int $timeout;

    public function __construct()
    {
        $this->baseUrl = config('ai.ollama.base_url', 'http://localhost:11434');
        $this->model = config('ai.ollama.vision_model', 'llava:13b');
        $this->timeout = config('ai.ollama.timeout', 120);
    }

    public function analyze(string $imagePath, string $imageType, array $context = []): array
    {
        if (! $this->isAvailable()) {
            return ImageAnalysisResult::error('Ollama service is not available')->toArray();
        }

        if (! file_exists($imagePath)) {
            return ImageAnalysisResult::error('Image file not found')->toArray();
        }

        try {
            $imageData = base64_encode(file_get_contents($imagePath));
            $prompt = $this->buildPrompt($imageType, $context);

            $response = Http::timeout($this->timeout)
                ->post("{$this->baseUrl}/api/generate", [
                    'model' => $this->model,
                    'prompt' => $prompt,
                    'images' => [$imageData],
                    'stream' => false,
                    'options' => [
                        'temperature' => 0.3,
                        'top_p' => 0.9,
                    ],
                ]);

            if (! $response->successful()) {
                Log::error('Ollama API error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return ImageAnalysisResult::error('Ollama API request failed')->toArray();
            }

            $responseData = $response->json();
            $rawResponse = $responseData['response'] ?? '';

            return $this->parseResponse($rawResponse);
        } catch (\Exception $e) {
            Log::error('Ollama image analysis failed', [
                'error' => $e->getMessage(),
                'image_type' => $imageType,
            ]);

            return ImageAnalysisResult::error($e->getMessage())->toArray();
        }
    }

    public function isAvailable(): bool
    {
        try {
            $response = Http::timeout(5)->get("{$this->baseUrl}/api/tags");

            return $response->successful();
        } catch (\Exception $e) {
            return false;
        }
    }

    public function getName(): string
    {
        return 'ollama';
    }

    private function buildPrompt(string $imageType, array $context): string
    {
        $typeDescriptions = [
            'xray' => 'radiographie (X-ray)',
            'ct' => 'scanner (CT scan)',
            'mri' => 'IRM (MRI)',
            'ultrasound' => 'échographie',
            'ecg' => 'électrocardiogramme (ECG)',
            'other' => 'image médicale',
        ];

        $imageDesc = $typeDescriptions[$imageType] ?? 'image médicale';

        $prompt = "Vous êtes un assistant radiologique expert. Analysez cette {$imageDesc} médicale et fournissez une analyse structurée.\n\n";

        if (! empty($context['patient_age'])) {
            $prompt .= "Patient: {$context['patient_age']} ans\n";
        }

        if (! empty($context['symptoms'])) {
            $prompt .= "Symptômes: {$context['symptoms']}\n";
        }

        if (! empty($context['clinical_question'])) {
            $prompt .= "Question clinique: {$context['clinical_question']}\n";
        }

        $prompt .= "\nVeuillez fournir votre analyse au format JSON avec la structure suivante:
{
    \"urgency_level\": \"routine|urgent|emergent\",
    \"confidence_score\": 0-100,
    \"findings\": [\"observation 1\", \"observation 2\"],
    \"diagnosis_suggestions\": [
        {\"diagnosis\": \"nom\", \"probability\": 0-100}
    ],
    \"treatment_recommendations\": [\"recommandation 1\", \"recommandation 2\"],
    \"limitations\": \"limites de l'analyse\"
}

IMPORTANT: Cette analyse est fournie à titre indicatif uniquement et doit être validée par un médecin qualifié.";

        return $prompt;
    }

    private function parseResponse(string $rawResponse): array
    {
        // Try to extract JSON from the response
        $jsonPattern = '/\{[\s\S]*\}/';
        if (preg_match($jsonPattern, $rawResponse, $matches)) {
            $jsonString = $matches[0];

            try {
                $parsed = json_decode($jsonString, true, 512, JSON_THROW_ON_ERROR);

                return (new ImageAnalysisResult(
                    success: true,
                    urgencyLevel: $parsed['urgency_level'] ?? null,
                    confidenceScore: isset($parsed['confidence_score']) ? (float) $parsed['confidence_score'] : null,
                    findings: $parsed['findings'] ?? [],
                    diagnosisSuggestions: $parsed['diagnosis_suggestions'] ?? [],
                    treatmentRecommendations: $parsed['treatment_recommendations'] ?? [],
                    rawAnalysis: null,
                    limitations: $parsed['limitations'] ?? 'Cette analyse IA est fournie à titre indicatif et doit être validée par un professionnel de santé.',
                ))->toArray();
            } catch (\JsonException $e) {
                Log::warning('Failed to parse JSON from Ollama response', [
                    'error' => $e->getMessage(),
                    'raw' => $rawResponse,
                ]);
            }
        }

        // If JSON parsing fails, return raw analysis
        return (new ImageAnalysisResult(
            success: true,
            rawAnalysis: $rawResponse,
            limitations: 'Cette analyse IA est fournie à titre indicatif et doit être validée par un professionnel de santé.',
        ))->toArray();
    }
}
