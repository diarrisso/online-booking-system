<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Application Performance Monitoring (APM)
    |--------------------------------------------------------------------------
    */

    'enabled' => env('APM_ENABLED', false),

    'provider' => env('APM_PROVIDER', 'datadog'), // datadog, newrelic, custom

    /*
    |--------------------------------------------------------------------------
    | DataDog Configuration
    |--------------------------------------------------------------------------
    */

    'datadog' => [
        'api_key' => env('DATADOG_API_KEY'),
        'app_key' => env('DATADOG_APP_KEY'),
        'host' => env('DATADOG_HOST', 'https://api.datadoghq.com'),
        'service_name' => env('APP_NAME', 'medical-app'),
        'env' => env('APP_ENV', 'production'),
    ],

    /*
    |--------------------------------------------------------------------------
    | New Relic Configuration
    |--------------------------------------------------------------------------
    */

    'newrelic' => [
        'license_key' => env('NEW_RELIC_LICENSE_KEY'),
        'app_name' => env('NEW_RELIC_APP_NAME', env('APP_NAME')),
    ],

    /*
    |--------------------------------------------------------------------------
    | Metrics to Track
    |--------------------------------------------------------------------------
    */

    'metrics' => [
        'requests' => true,
        'database_queries' => true,
        'cache_operations' => true,
        'queue_jobs' => true,
        'exceptions' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Performance Thresholds
    |--------------------------------------------------------------------------
    */

    'thresholds' => [
        'slow_request' => 1000, // ms
        'slow_query' => 100,    // ms
        'memory_limit' => 128,  // MB
    ],

    /*
    |--------------------------------------------------------------------------
    | Alerts Configuration
    |--------------------------------------------------------------------------
    */

    'alerts' => [
        'email' => env('ALERT_EMAIL'),
        'slack_webhook' => env('SLACK_WEBHOOK_URL'),
    ],
];
