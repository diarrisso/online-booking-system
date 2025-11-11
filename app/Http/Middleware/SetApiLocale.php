<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetApiLocale
{
    /**
     * Handle an incoming request.
     *
     * Detects and sets the locale for API requests based on:
     * 1. Accept-Language header
     * 2. User's preferred locale (if authenticated)
     * 3. Application default locale
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $this->detectLocale($request);

        // Validate against supported locales
        if (in_array($locale, ['fr', 'en', 'de'])) {
            app()->setLocale($locale);
        }

        return $next($request);
    }

    /**
     * Detect the preferred locale for the request
     */
    private function detectLocale(Request $request): string
    {
        // 1. Check Accept-Language header first
        $headerLocale = $request->header('Accept-Language');
        if ($headerLocale) {
            // Extract language code (en-US -> en, de-DE -> de)
            $locale = substr($headerLocale, 0, 2);
            if (in_array($locale, ['fr', 'en', 'de'])) {
                return $locale;
            }
        }

        // 2. Check authenticated user's preferred locale
        if ($request->user() && method_exists($request->user(), 'preferredLocale')) {
            $userLocale = $request->user()->preferredLocale();
            if ($userLocale && in_array($userLocale, ['fr', 'en', 'de'])) {
                return $userLocale;
            }
        }

        // 3. Fall back to application default
        return config('app.locale', 'fr');
    }
}
