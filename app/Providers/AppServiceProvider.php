<?php

namespace App\Providers;

use App\Models\ApplicationSettings;
use App\Models\AppointmentRequest;
use App\Models\User;
use App\Observers\AppointmentRequestObserver;
use App\Observers\UserObserver;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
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

        Model::automaticallyEagerLoadRelationships();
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

        // Laravel 12: Strict mode for Eloquent models in development
        // This will prevent lazy loading, missing attributes, and more
        Model::shouldBeStrict(! app()->isProduction());

        // Alternatively, configure specific strict behaviors:
        Model::preventLazyLoading(! app()->isProduction());
        Model::preventSilentlyDiscardingAttributes(! app()->isProduction());
        Model::preventAccessingMissingAttributes(! app()->isProduction());

        // Configure rate limiters for API protection
        $this->configureRateLimiting();

        // Apply timezone from ApplicationSettings
        $this->applyApplicationTimezone();
    }

    /**
     * Apply timezone from ApplicationSettings to PHP and config
     */
    protected function applyApplicationTimezone(): void
    {
        try {
            // Check if table exists (for migrations)
            if (Schema::hasTable('application_settings')) {
                $settings = ApplicationSettings::current();
                if ($settings && $settings->timezone) {
                    config(['app.timezone' => $settings->timezone]);
                    date_default_timezone_set($settings->timezone);
                }
            }
        } catch (\Exception $e) {
            // Silently fail during migrations or if DB is not available
        }
    }

    /**
     * Configure rate limiting for API endpoints
     */
    protected function configureRateLimiting(): void
    {
        // Standard API rate limit: 60 requests per minute
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        // Sensitive operations: 10 requests per minute
        RateLimiter::for('api-sensitive', function (Request $request) {
            return Limit::perMinute(10)->by($request->user()?->id ?: $request->ip());
        });

        // Data export: 1 request per hour
        RateLimiter::for('api-export', function (Request $request) {
            return Limit::perHour(1)->by($request->user()?->id ?: $request->ip());
        });

        // Account deletion: 1 request per day
        RateLimiter::for('api-critical', function (Request $request) {
            return Limit::perDay(1)->by($request->user()?->id ?: $request->ip());
        });

        // File uploads: 20 requests per hour
        RateLimiter::for('api-upload', function (Request $request) {
            return Limit::perHour(20)->by($request->user()?->id ?: $request->ip());
        });
    }
}
