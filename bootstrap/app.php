<?php

use App\Http\Middleware\AppointementConfirmMiddleware;
use App\Http\Middleware\AuthenticateExternalPartner;
use App\Http\Middleware\AutoLoginDevelopment;
use App\Http\Middleware\CheckDataAccess;
use App\Http\Middleware\CheckFacilityFeature;
use App\Http\Middleware\CheckPermission;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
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
                ->middleware('api')
                ->group(base_path('routes/mobile.php'));

            Route::prefix('api/external')
                ->middleware('api')
                ->group(base_path('routes/external.php'));

            Route::middleware('web')
                ->group(base_path('routes/external_web.php'));

            Route::middleware('web')
                ->group(base_path('routes/doctor.php'));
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
            'facility.feature' => CheckFacilityFeature::class,
            'dev.autologin' => AutoLoginDevelopment::class,
        ]);

        /*$middleware->trustProxies(
            at: '*',
        );*/

        $middleware->web(append: [
            AutoLoginDevelopment::class,
            HandleAppearance::class,
            SetLocale::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
