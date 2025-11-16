<?php

namespace App\Http\Middleware;

use App\Models\AppSetting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Supported locales for the application
     */
    protected array $supportedLocales = ['en', 'fr', 'de'];

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $this->getPreferredLocale($request);

        if (in_array($locale, $this->supportedLocales)) {
            App::setLocale($locale);
            Session::put('locale', $locale);
        }

        return $next($request);
    }

    /**
     * Get the preferred locale for the request
     */
    protected function getPreferredLocale(Request $request): string
    {
        // 1. Check if user is authenticated and has a locale preference
        if ($request->user()) {
            try {
                $userLocale = $request->user()->locale;
                if ($userLocale) {
                    return $userLocale;
                }
            } catch (\Illuminate\Database\Eloquent\MissingAttributeException $e) {
                // Column doesn't exist in database, skip user locale check
            }
        }

        // 2. Check session for locale
        if (Session::has('locale')) {
            return Session::get('locale');
        }

        // 3. Check Accept-Language header from browser
        $browserLocale = $request->getPreferredLanguage($this->supportedLocales);
        if ($browserLocale) {
            return $browserLocale;
        }

        // 4. Fall back to database default locale (centralized setting)
        try {
            $defaultLocale = AppSetting::getSetting('default_locale');
            if ($defaultLocale && in_array($defaultLocale, $this->supportedLocales)) {
                return $defaultLocale;
            }
        } catch (\Exception $e) {
            // If database is not available or settings table doesn't exist yet,
            // fall back to config
        }

        // 5. Final fallback to config
        return config('app.locale', 'fr');
    }
}
