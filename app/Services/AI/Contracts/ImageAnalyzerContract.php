<?php

namespace App\Services\AI\Contracts;

interface ImageAnalyzerContract
{
    /**
     * Analyze a medical image
     *
     * @param  string  $imagePath  Full path to the image file
     * @param  string  $imageType  Type of image (xray, ct, mri, etc.)
     * @param  array  $context  Additional context (symptoms, patient age, etc.)
     * @return array Analysis result with standardized structure
     */
    public function analyze(string $imagePath, string $imageType, array $context = []): array;

    /**
     * Check if the provider is available and configured
     */
    public function isAvailable(): bool;

    /**
     * Get the provider name
     */
    public function getName(): string;
}
