<?php

namespace App\Providers;

use App\Models\AppointmentRequest;
use App\Observers\AppointmentRequestObserver;
use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
/*
        Inertia::share([
            'auth.user' => function () {
                return Auth::check() ? Auth::user() : null;
            },
        ]);*/

        AppointmentRequest::observe(AppointmentRequestObserver::class);
    }
}
