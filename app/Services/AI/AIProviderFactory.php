<?php

namespace App\Services\AI;

use App\Services\AI\Contracts\ImageAnalyzerContract;
use App\Services\AI\Providers\OllamaImageAnalyzer;
use App\Services\AI\Providers\PythonScriptImageAnalyzer;
use InvalidArgumentException;

class AIProviderFactory
{
    private static array $imageAnalyzers = [];

    /**
     * Create an image analyzer based on the configured provider
     */
    public static function createImageAnalyzer(?string $provider = null): ImageAnalyzerContract
    {
        $provider = $provider ?? config('ai.image_analyzer.provider', 'ollama');

        if (isset(self::$imageAnalyzers[$provider])) {
            return self::$imageAnalyzers[$provider];
        }

        $analyzer = match ($provider) {
            'ollama' => new OllamaImageAnalyzer,
            'python' => new PythonScriptImageAnalyzer,
            default => throw new InvalidArgumentException("Unknown image analyzer provider: {$provider}"),
        };

        self::$imageAnalyzers[$provider] = $analyzer;

        return $analyzer;
    }

    /**
     * Get all available image analyzers
     *
     * @return array<string, ImageAnalyzerContract>
     */
    public static function getAvailableImageAnalyzers(): array
    {
        $providers = [
            'ollama' => new OllamaImageAnalyzer,
            'python' => new PythonScriptImageAnalyzer,
        ];

        return array_filter($providers, fn ($p) => $p->isAvailable());
    }

    /**
     * Check if a specific provider is available
     */
    public static function isProviderAvailable(string $provider): bool
    {
        try {
            $analyzer = self::createImageAnalyzer($provider);

            return $analyzer->isAvailable();
        } catch (InvalidArgumentException $e) {
            return false;
        }
    }

    /**
     * Get the best available provider (fallback logic)
     */
    public static function getBestAvailableImageAnalyzer(): ?ImageAnalyzerContract
    {
        $preferredOrder = config('ai.image_analyzer.fallback_order', ['ollama', 'python']);

        foreach ($preferredOrder as $provider) {
            if (self::isProviderAvailable($provider)) {
                return self::createImageAnalyzer($provider);
            }
        }

        return null;
    }

    /**
     * Clear cached instances (useful for testing)
     */
    public static function clearCache(): void
    {
        self::$imageAnalyzers = [];
    }
}
