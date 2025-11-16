<?php

namespace Tests\Unit\Services\AI;

use App\Services\AI\AIProviderFactory;
use App\Services\AI\Contracts\ImageAnalyzerContract;
use App\Services\AI\Providers\OllamaImageAnalyzer;
use App\Services\AI\Providers\PythonScriptImageAnalyzer;
use InvalidArgumentException;
use Tests\TestCase;

class AIProviderFactoryTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        AIProviderFactory::clearCache();
    }

    protected function tearDown(): void
    {
        AIProviderFactory::clearCache();
        parent::tearDown();
    }

    public function test_creates_ollama_image_analyzer(): void
    {
        $analyzer = AIProviderFactory::createImageAnalyzer('ollama');

        $this->assertInstanceOf(OllamaImageAnalyzer::class, $analyzer);
        $this->assertInstanceOf(ImageAnalyzerContract::class, $analyzer);
        $this->assertEquals('ollama', $analyzer->getName());
    }

    public function test_creates_python_image_analyzer(): void
    {
        $analyzer = AIProviderFactory::createImageAnalyzer('python');

        $this->assertInstanceOf(PythonScriptImageAnalyzer::class, $analyzer);
        $this->assertInstanceOf(ImageAnalyzerContract::class, $analyzer);
        $this->assertEquals('python', $analyzer->getName());
    }

    public function test_throws_exception_for_unknown_provider(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Unknown image analyzer provider: invalid');

        AIProviderFactory::createImageAnalyzer('invalid');
    }

    public function test_caches_analyzer_instances(): void
    {
        $analyzer1 = AIProviderFactory::createImageAnalyzer('ollama');
        $analyzer2 = AIProviderFactory::createImageAnalyzer('ollama');

        $this->assertSame($analyzer1, $analyzer2);
    }

    public function test_clear_cache_removes_cached_instances(): void
    {
        $analyzer1 = AIProviderFactory::createImageAnalyzer('ollama');
        AIProviderFactory::clearCache();
        $analyzer2 = AIProviderFactory::createImageAnalyzer('ollama');

        $this->assertNotSame($analyzer1, $analyzer2);
    }

    public function test_uses_default_provider_from_config(): void
    {
        config(['ai.image_analyzer.provider' => 'ollama']);

        $analyzer = AIProviderFactory::createImageAnalyzer();

        $this->assertInstanceOf(OllamaImageAnalyzer::class, $analyzer);
    }

    public function test_get_available_image_analyzers_returns_array(): void
    {
        $analyzers = AIProviderFactory::getAvailableImageAnalyzers();

        $this->assertIsArray($analyzers);
        // All returned analyzers should implement the contract
        foreach ($analyzers as $name => $analyzer) {
            $this->assertInstanceOf(ImageAnalyzerContract::class, $analyzer);
        }
    }

    public function test_is_provider_available_returns_boolean(): void
    {
        $result = AIProviderFactory::isProviderAvailable('ollama');
        $this->assertIsBool($result);

        $result = AIProviderFactory::isProviderAvailable('python');
        $this->assertIsBool($result);
    }

    public function test_is_provider_available_returns_false_for_unknown(): void
    {
        $result = AIProviderFactory::isProviderAvailable('unknown_provider');
        $this->assertFalse($result);
    }
}
