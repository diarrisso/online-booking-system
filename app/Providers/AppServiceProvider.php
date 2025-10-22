<?php

namespace App\Providers;

use URL;
use App\Models\AppointmentRequest;
use App\Models\User;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use App\Observers\AppointmentRequestObserver;
use App\Observers\UserObserver;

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
        User::observe(UserObserver::class);

        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        Password::defaults(static function () {
            return Password::min(8)
                ->mixedCase()
                ->numbers()
                ->uncompromised();
        });

    }
}