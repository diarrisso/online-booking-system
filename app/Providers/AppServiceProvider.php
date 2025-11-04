<?php

namespace App\Providers;

use App\Models\AppointmentRequest;
use App\Models\User;
use App\Observers\AppointmentRequestObserver;
use App\Observers\UserObserver;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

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
