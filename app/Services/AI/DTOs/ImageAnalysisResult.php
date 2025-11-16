<?php

namespace App\Services\AI\DTOs;

class ImageAnalysisResult
{
    public function __construct(
        public readonly bool $success,
        public readonly ?string $urgencyLevel = null,
        public readonly ?float $confidenceScore = null,
        public readonly array $findings = [],
        public readonly array $diagnosisSuggestions = [],
        public readonly array $treatmentRecommendations = [],
        public readonly ?string $rawAnalysis = null,
        public readonly ?string $limitations = null,
        public readonly ?string $error = null,
    ) {}

    public function toArray(): array
    {
        return [
            'success' => $this->success,
            'urgency_level' => $this->urgencyLevel,
            'confidence_score' => $this->confidenceScore,
            'findings' => $this->findings,
            'diagnosis_suggestions' => $this->diagnosisSuggestions,
            'treatment_recommendations' => $this->treatmentRecommendations,
            'raw_analysis' => $this->rawAnalysis,
            'limitations' => $this->limitations,
            'error' => $this->error,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            success: $data['success'] ?? false,
            urgencyLevel: $data['urgency_level'] ?? null,
            confidenceScore: $data['confidence_score'] ?? null,
            findings: $data['findings'] ?? [],
            diagnosisSuggestions: $data['diagnosis_suggestions'] ?? [],
            treatmentRecommendations: $data['treatment_recommendations'] ?? [],
            rawAnalysis: $data['raw_analysis'] ?? null,
            limitations: $data['limitations'] ?? null,
            error: $data['error'] ?? null,
        );
    }

    public static function error(string $message): self
    {
        return new self(
            success: false,
            error: $message,
        );
    }
}
