<?php

return [
    /*
    |--------------------------------------------------------------------------
    | CDN Configuration
    |--------------------------------------------------------------------------
    |
    | Configure your CDN settings here. Supported providers:
    | - cloudflare
    | - aws_cloudfront
    | - custom
    |
    */

    'enabled' => env('CDN_ENABLED', false),

    'provider' => env('CDN_PROVIDER', 'cloudflare'),

    'url' => env('CDN_URL', 'https://cdn.votre-domaine.com'),

    'cloudflare' => [
        'zone_id' => env('CLOUDFLARE_ZONE_ID'),
        'api_key' => env('CLOUDFLARE_API_KEY'),
        'email' => env('CLOUDFLARE_EMAIL'),
    ],

    'aws_cloudfront' => [
        'distribution_id' => env('AWS_CLOUDFRONT_DISTRIBUTION_ID'),
        'access_key_id' => env('AWS_ACCESS_KEY_ID'),
        'secret_access_key' => env('AWS_SECRET_ACCESS_KEY'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Asset Types to Serve from CDN
    |--------------------------------------------------------------------------
    */

    'asset_types' => [
        'images' => ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'],
        'fonts' => ['woff', 'woff2', 'ttf', 'eot'],
        'styles' => ['css'],
        'scripts' => ['js'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Cache Control
    |--------------------------------------------------------------------------
    */

    'cache_control' => [
        'images' => 'public, max-age=31536000', // 1 year
        'fonts' => 'public, max-age=31536000',  // 1 year
        'styles' => 'public, max-age=2592000',  // 30 days
        'scripts' => 'public, max-age=2592000', // 30 days
    ],
];
