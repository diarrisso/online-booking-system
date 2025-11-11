<?php

return [

    /*
    |--------------------------------------------------------------------------
    | AI Provider
    |--------------------------------------------------------------------------
    |
    | The AI provider to use for medical analysis.
    | Supported: "openai", "anthropic", "ollama"
    |
    */

    'provider' => env('AI_PROVIDER', 'ollama'),

    /*
    |--------------------------------------------------------------------------
    | API Key
    |--------------------------------------------------------------------------
    |
    | Your API key for the selected provider.
    | OpenAI: Get from https://platform.openai.com/api-keys
    | Anthropic: Get from https://console.anthropic.com/
    |
    */

    'api_key' => env('AI_API_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Model
    |--------------------------------------------------------------------------
    |
    | The AI model to use.
    | OpenAI: gpt-4-turbo-preview, gpt-4, gpt-3.5-turbo
    | Anthropic: claude-3-opus-20240229, claude-3-sonnet-20240229, claude-3-haiku-20240307
    | Ollama: llama3:70b, mistral:latest, mixtral:8x7b, gemma:7b, medllama2:latest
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
        'url' => env('OLLAMA_URL', 'http://localhost:11434'),
        'timeout' => env('OLLAMA_TIMEOUT', 120), // Ollama peut être plus lent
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
