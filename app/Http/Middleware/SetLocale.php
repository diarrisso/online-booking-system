<?php

namespace App\Http\Middleware;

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
     * Default locale
     */
    protected string $defaultLocale = 'fr';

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
        if ($request->user() && $request->user()->locale) {
            return $request->user()->locale;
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

        // 4. Fall back to default locale
        return config('app.locale', $this->defaultLocale);
    }
}
