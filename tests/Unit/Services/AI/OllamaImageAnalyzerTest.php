<?php

namespace Tests\Unit\Services\AI;

use App\Services\AI\Contracts\ImageAnalyzerContract;
use App\Services\AI\Providers\OllamaImageAnalyzer;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class OllamaImageAnalyzerTest extends TestCase
{
    private OllamaImageAnalyzer $analyzer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->analyzer = new OllamaImageAnalyzer;
    }

    public function test_implements_image_analyzer_contract(): void
    {
        $this->assertInstanceOf(ImageAnalyzerContract::class, $this->analyzer);
    }

    public function test_returns_ollama_as_provider_name(): void
    {
        $this->assertEquals('ollama', $this->analyzer->getName());
    }

    public function test_returns_error_when_image_not_found(): void
    {
        $result = $this->analyzer->analyze('/path/to/nonexistent.jpg', 'xray');

        $this->assertFalse($result['success']);
        $this->assertStringContainsString('not found', $result['error']);
    }

    public function test_checks_availability_by_connecting_to_ollama(): void
    {
        Http::fake([
            'localhost:11434/api/tags' => Http::response(['models' => []], 200),
        ]);

        $result = $this->analyzer->isAvailable();

        $this->assertTrue($result);
    }

    public function test_returns_false_when_ollama_not_available(): void
    {
        Http::fake([
            'localhost:11434/*' => Http::response(null, 500),
        ]);

        $result = $this->analyzer->isAvailable();

        $this->assertFalse($result);
    }

    public function test_analyze_returns_structured_result(): void
    {
        // Create a temporary test image
        $tempImage = tempnam(sys_get_temp_dir(), 'test_img');
        file_put_contents($tempImage, 'fake image data');

        Http::fake([
            'localhost:11434/api/tags' => Http::response(['models' => []], 200),
            'localhost:11434/api/generate' => Http::response([
                'response' => json_encode([
                    'urgency_level' => 'routine',
                    'confidence_score' => 85,
                    'findings' => ['No significant abnormalities'],
                    'diagnosis_suggestions' => [
                        ['diagnosis' => 'Normal', 'probability' => 95],
                    ],
                    'treatment_recommendations' => ['Continue monitoring'],
                    'limitations' => 'Limited analysis',
                ]),
            ], 200),
        ]);

        $result = $this->analyzer->analyze($tempImage, 'xray', [
            'symptoms' => 'chest pain',
            'patient_age' => 45,
        ]);

        unlink($tempImage);

        $this->assertTrue($result['success']);
        $this->assertEquals('routine', $result['urgency_level']);
        $this->assertEquals(85, $result['confidence_score']);
        $this->assertIsArray($result['findings']);
        $this->assertIsArray($result['diagnosis_suggestions']);
        $this->assertIsArray($result['treatment_recommendations']);
    }

    public function test_handles_non_json_response(): void
    {
        $tempImage = tempnam(sys_get_temp_dir(), 'test_img');
        file_put_contents($tempImage, 'fake image data');

        Http::fake([
            'localhost:11434/api/tags' => Http::response(['models' => []], 200),
            'localhost:11434/api/generate' => Http::response([
                'response' => 'This is a raw text analysis without JSON formatting.',
            ], 200),
        ]);

        $result = $this->analyzer->analyze($tempImage, 'xray');

        unlink($tempImage);

        $this->assertTrue($result['success']);
        $this->assertNotNull($result['raw_analysis']);
    }

    public function test_handles_api_error(): void
    {
        $tempImage = tempnam(sys_get_temp_dir(), 'test_img');
        file_put_contents($tempImage, 'fake image data');

        Http::fake([
            'localhost:11434/api/tags' => Http::response(['models' => []], 200),
            'localhost:11434/api/generate' => Http::response(['error' => 'API Error'], 500),
        ]);

        $result = $this->analyzer->analyze($tempImage, 'xray');

        unlink($tempImage);

        $this->assertFalse($result['success']);
        $this->assertNotNull($result['error']);
    }
}
