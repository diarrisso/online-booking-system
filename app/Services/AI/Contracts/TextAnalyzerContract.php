<?php

namespace App\Services\AI\Contracts;

interface TextAnalyzerContract
{
    /**
     * Analyze patient data and medical history
     *
     * @param  array  $patientData  Patient information and medical history
     * @return array Analysis result
     */
    public function analyzePatient(array $patientData): array;

    /**
     * Detect drug interactions
     *
     * @param  array  $medications  List of medications
     * @param  array  $patientHistory  Patient medical history
     * @return array Interaction analysis
     */
    public function detectInteractions(array $medications, array $patientHistory = []): array;

    /**
     * Suggest diagnosis based on symptoms
     *
     * @param  array  $symptoms  List of symptoms
     * @param  array  $patientData  Patient context
     * @return array Diagnostic suggestions
     */
    public function suggestDiagnosis(array $symptoms, array $patientData = []): array;

    /**
     * Generate a medical report
     *
     * @param  string  $reportType  Type of report to generate
     * @param  array  $data  Data for the report
     * @return array Generated report
     */
    public function generateReport(string $reportType, array $data): array;

    /**
     * Check if the provider is available
     */
    public function isAvailable(): bool;

    /**
     * Get the provider name
     */
    public function getName(): string;
}
