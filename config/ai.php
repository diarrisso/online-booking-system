<?php

return [

    /*
    |--------------------------------------------------------------------------
    | AI Provider (Local Only - GDPR Compliant)
    |--------------------------------------------------------------------------
    |
    | The AI provider to use for medical analysis.
    | Only local providers are supported for data confidentiality.
    | Supported: "ollama" (recommended), "python" (custom ML models)
    |
    | ⚠️  Cloud providers (OpenAI, Anthropic) are NOT supported
    |     to ensure patient data never leaves your infrastructure.
    |
    */

    'provider' => env('AI_PROVIDER', 'ollama'),

    /*
    |--------------------------------------------------------------------------
    | Model
    |--------------------------------------------------------------------------
    |
    | The AI model to use with Ollama.
    | Text: llama3:70b, mistral:latest, mixtral:8x7b, gemma:7b, medllama2:latest
    | Vision: llava:13b, llama3.2-vision:11b
    |
    */

    'model' => env('AI_MODEL', 'llama3:70b'),

    /*
    |--------------------------------------------------------------------------
    | Ollama Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for local Ollama server.
    | Default URL: http://localhost:11434
    | 100% GDPR compliant - data never leaves your server
    |
    */

    'ollama' => [
        'base_url' => env('OLLAMA_URL', 'http://localhost:11434'),
        'url' => env('OLLAMA_URL', 'http://localhost:11434'), // Legacy support
        'timeout' => env('OLLAMA_TIMEOUT', 120),
        'text_model' => env('OLLAMA_TEXT_MODEL', 'llama3:70b'),
        'vision_model' => env('OLLAMA_VISION_MODEL', 'llava:13b'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Image Analyzer Configuration
    |--------------------------------------------------------------------------
    |
    | Settings for medical image analysis (X-ray, CT, MRI, etc.)
    |
    */

    'image_analyzer' => [
        'provider' => env('AI_IMAGE_PROVIDER', 'ollama'),
        'fallback_order' => ['ollama', 'python'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Python Script Provider
    |--------------------------------------------------------------------------
    |
    | Use custom Python scripts for AI analysis.
    | Useful for custom ML models (TensorFlow, PyTorch, etc.)
    |
    */

    'python' => [
        'binary' => env('PYTHON_BINARY', 'python3'),
        'script_path' => env('AI_PYTHON_SCRIPT', base_path('scripts/ai/analyze_image.py')),
        'timeout' => env('AI_PYTHON_TIMEOUT', 300),
    ],

    /*
    |--------------------------------------------------------------------------
    | Enable AI Features
    |--------------------------------------------------------------------------
    |
    | Enable or disable AI features globally.
    | Useful for development/testing without consuming API credits.
    |
    */

    'enabled' => env('AI_ENABLED', false),

    /*
    |--------------------------------------------------------------------------
    | Default Temperature
    |--------------------------------------------------------------------------
    |
    | Controls randomness in AI responses.
    | 0.0 = Deterministic, 1.0 = Very creative
    | Medical use cases typically use 0.3-0.7
    |
    */

    'temperature' => env('AI_TEMPERATURE', 0.5),

    /*
    |--------------------------------------------------------------------------
    | Max Tokens
    |--------------------------------------------------------------------------
    |
    | Maximum number of tokens to generate in responses.
    | Helps control costs and response length.
    |
    */

    'max_tokens' => env('AI_MAX_TOKENS', 1500),

    /*
    |--------------------------------------------------------------------------
    | Timeout
    |--------------------------------------------------------------------------
    |
    | HTTP request timeout in seconds for AI API calls.
    |
    */

    'timeout' => env('AI_TIMEOUT', 60),

    /*
    |--------------------------------------------------------------------------
    | Rate Limiting
    |--------------------------------------------------------------------------
    |
    | Rate limit AI requests to prevent excessive API usage.
    | Format: requests per minute
    |
    */

    'rate_limit' => [
        'enabled' => env('AI_RATE_LIMIT_ENABLED', true),
        'max_requests_per_minute' => env('AI_RATE_LIMIT_MAX', 10),
    ],

    /*
    |--------------------------------------------------------------------------
    | Logging
    |--------------------------------------------------------------------------
    |
    | Log AI requests and responses for debugging and audit.
    | Warning: May contain sensitive medical data.
    |
    */

    'logging' => [
        'enabled' => env('AI_LOGGING_ENABLED', true),
        'channel' => env('AI_LOG_CHANNEL', 'daily'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Cache Settings
    |--------------------------------------------------------------------------
    |
    | Cache AI responses to reduce API costs for identical queries.
    | TTL in minutes.
    |
    */

    'cache' => [
        'enabled' => env('AI_CACHE_ENABLED', true),
        'ttl' => env('AI_CACHE_TTL', 60), // 1 hour
    ],

];
