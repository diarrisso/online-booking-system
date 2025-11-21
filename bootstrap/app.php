<?php

use App\Http\Middleware\AppointementConfirmMiddleware;
use App\Http\Middleware\AuthenticateExternalPartner;
use App\Http\Middleware\AutoLoginDevelopment;
use App\Http\Middleware\CheckDataAccess;
use App\Http\Middleware\CheckFacilityFeature;
use App\Http\Middleware\CheckPartnerAuth;
use App\Http\Middleware\CheckPatientConsents;
use App\Http\Middleware\CheckPermission;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetApiLocale;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
        then: function () {
            Route::prefix('api/mobile')
                ->middleware(['api', SetApiLocale::class])
                ->group(base_path('routes/mobile.php'));

            Route::prefix('api/external')
                ->middleware('api')
                ->group(base_path('routes/external.php'));

            Route::middleware('web')
                ->group(base_path('routes/external_web.php'));

            Route::middleware('web')
                ->group(base_path('routes/doctor.php'));

            Route::middleware('web')
                ->group(base_path('routes/partner.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->encryptCookies(except: ['appearance', 'sidebar_state']);

        $middleware->alias([
            'appointment.confirmed' => AppointementConfirmMiddleware::class,
            'role' => CheckRole::class,
            'permission' => CheckPermission::class,
            'log.access' => CheckDataAccess::class,
            'partner.auth' => AuthenticateExternalPartner::class,
            'partner.web' => CheckPartnerAuth::class,
            'facility.feature' => CheckFacilityFeature::class,
            'dev.autologin' => AutoLoginDevelopment::class,
            'consent.check' => CheckPatientConsents::class,
        ]);

        // Trust proxies for correct IP detection behind reverse proxy
        // In production with Nginx/Cloudflare/load balancer
        $middleware->trustProxies(
            at: env('TRUST_PROXIES', null) === '*' ? '*' : explode(',', env('TRUST_PROXIES', '127.0.0.1')),
            headers: Illuminate\Http\Request::HEADER_X_FORWARDED_FOR |
                     Illuminate\Http\Request::HEADER_X_FORWARDED_HOST |
                     Illuminate\Http\Request::HEADER_X_FORWARDED_PORT |
                     Illuminate\Http\Request::HEADER_X_FORWARDED_PROTO |
                     Illuminate\Http\Request::HEADER_X_FORWARDED_AWS_ELB
        );

        // Base middleware stack (without AutoLoginDevelopment for production safety)
        $webMiddleware = [
            SecurityHeaders::class,  // Security headers first (XSS, CSP, etc.)
            HandleAppearance::class,
            SetLocale::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ];

        // Add AutoLoginDevelopment ONLY in local environment
        // This prevents accidental authentication bypass in production
        if (env('APP_ENV') === 'local') {
            array_unshift($webMiddleware, AutoLoginDevelopment::class);
        }

        $middleware->web(append: $webMiddleware);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
