<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    /**
     * Supported locales
     */
    protected array $supportedLocales = ['en', 'fr', 'de'];

    /**
     * Switch the application locale
     */
    public function switch(Request $request): JsonResponse
    {
        // Validate the request
        $validated = $request->validate([
            'locale' => ['required', 'string', 'in:'.implode(',', $this->supportedLocales)],
        ]);

        $locale = $validated['locale'];

        // Set locale in session
        Session::put('locale', $locale);
        App::setLocale($locale);

        // If user is authenticated, save locale to user profile
        if ($request->user()) {
            $request->user()->update(['locale' => $locale]);
        }

        return response()->json([
            'success' => true,
            'locale' => $locale,
            'message' => __('ui.messages.success.saved'),
        ]);
    }

    /**
     * Get current locale
     */
    public function current(): JsonResponse
    {
        return response()->json([
            'locale' => App::getLocale(),
            'supported' => $this->supportedLocales,
        ]);
    }

    /**
     * Get available locales
     */
    public function available(): JsonResponse
    {
        return response()->json([
            'locales' => [
                'en' => [
                    'code' => 'en',
                    'name' => 'English',
                    'flag' => '🇬🇧',
                ],
                'fr' => [
                    'code' => 'fr',
                    'name' => 'Français',
                    'flag' => '🇫🇷',
                ],
                'de' => [
                    'code' => 'de',
                    'name' => 'Deutsch',
                    'flag' => '🇩🇪',
                ],
            ],
        ]);
    }
}
