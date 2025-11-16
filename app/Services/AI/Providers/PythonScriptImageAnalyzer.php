<?php

namespace App\Services\AI\Providers;

use App\Services\AI\Contracts\ImageAnalyzerContract;
use App\Services\AI\DTOs\ImageAnalysisResult;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;

class PythonScriptImageAnalyzer implements ImageAnalyzerContract
{
    private string $scriptPath;

    private string $pythonBinary;

    private int $timeout;

    public function __construct()
    {
        $this->scriptPath = config('ai.python.script_path', base_path('scripts/ai/analyze_image.py'));
        $this->pythonBinary = config('ai.python.binary', 'python3');
        $this->timeout = config('ai.python.timeout', 300);
    }

    public function analyze(string $imagePath, string $imageType, array $context = []): array
    {
        if (! $this->isAvailable()) {
            return ImageAnalysisResult::error('Python script is not available')->toArray();
        }

        if (! file_exists($imagePath)) {
            return ImageAnalysisResult::error('Image file not found')->toArray();
        }

        try {
            $contextJson = json_encode($context);

            $process = new Process([
                $this->pythonBinary,
                $this->scriptPath,
                '--image', $imagePath,
                '--type', $imageType,
                '--context', $contextJson,
            ]);

            $process->setTimeout($this->timeout);
            $process->run();

            if (! $process->isSuccessful()) {
                throw new ProcessFailedException($process);
            }

            $output = $process->getOutput();
            $result = json_decode($output, true, 512, JSON_THROW_ON_ERROR);

            return ImageAnalysisResult::fromArray($result)->toArray();
        } catch (\JsonException $e) {
            Log::error('Failed to parse Python script output', [
                'error' => $e->getMessage(),
                'output' => $output ?? 'No output',
            ]);

            return ImageAnalysisResult::error('Failed to parse analysis result')->toArray();
        } catch (\Exception $e) {
            Log::error('Python script analysis failed', [
                'error' => $e->getMessage(),
                'image_type' => $imageType,
            ]);

            return ImageAnalysisResult::error($e->getMessage())->toArray();
        }
    }

    public function isAvailable(): bool
    {
        if (! file_exists($this->scriptPath)) {
            return false;
        }

        try {
            $process = new Process([$this->pythonBinary, '--version']);
            $process->setTimeout(5);
            $process->run();

            return $process->isSuccessful();
        } catch (\Exception $e) {
            return false;
        }
    }

    public function getName(): string
    {
        return 'python';
    }
}
