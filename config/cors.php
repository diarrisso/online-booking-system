<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    /*
     * Paths that should have CORS enabled
     * Wildcards (*) supported
     */
    'paths' => [
        'api/*',
        'api/mobile/*',
        'api/external/*',
        'sanctum/csrf-cookie',
    ],

    /*
     * Allowed HTTP methods
     */
    'allowed_methods' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],

    /*
     * Allowed origins (domains that can make requests)
     *
     * IMPORTANT: Set this to your actual frontend domains in production!
     * Never use '*' in production for authenticated APIs.
     *
     * Examples:
     * - Development: 'http://localhost:3000'
     * - Production: 'https://medical-app.com'
     * - Multiple: ['https://app.example.com', 'https://mobile.example.com']
     *
     * Use CORS_ALLOWED_ORIGINS env variable (comma-separated):
     * CORS_ALLOWED_ORIGINS=https://medical-app.com,https://mobile.medical-app.com
     */
    'allowed_origins' => env('CORS_ALLOWED_ORIGINS')
        ? explode(',', env('CORS_ALLOWED_ORIGINS'))
        : ['http://localhost:3000', 'http://localhost:8000'],

    /*
     * Regex patterns for allowed origins
     * Useful for dynamic subdomains
     *
     * Example: '/^https:\/\/.*\.example\.com$/'
     */
    'allowed_origins_patterns' => env('CORS_ALLOWED_ORIGIN_PATTERNS')
        ? explode(',', env('CORS_ALLOWED_ORIGIN_PATTERNS'))
        : [],

    /*
     * Allowed request headers
     * Use ['*'] to allow all headers or specify explicitly
     */
    'allowed_headers' => ['*'],

    /*
     * Headers exposed to the browser
     * These headers can be accessed by JavaScript
     */
    'exposed_headers' => [
        'X-RateLimit-Limit',
        'X-RateLimit-Remaining',
        'X-Request-ID',
    ],

    /*
     * Maximum age (in seconds) for caching preflight requests
     * 0 = no caching, 86400 = 24 hours
     */
    'max_age' => env('CORS_MAX_AGE', 0),

    /*
     * Allow credentials (cookies, authorization headers)
     * IMPORTANT: Must be true for Sanctum authentication
     */
    'supports_credentials' => true,

];
