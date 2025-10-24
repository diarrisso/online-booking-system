<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\StoreAppSettingsRequest;
use App\Services\AppSettingsService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class AppearanceSettingsController extends Controller
{
    public function __construct(
        private readonly AppSettingsService $settingsService
    ) {}

    /**
     * Display appearance settings page
     */
    public function index(): Response
    {
        $settings = $this->settingsService->getSettings();

        return Inertia::render('Admin/Settings/Appearance', [
            'currentLocale' => app()->getLocale(),
            'availableLocales' => [
                ['code' => 'en', 'name' => 'English', 'flag' => '🇬🇧'],
                ['code' => 'fr', 'name' => 'Français', 'flag' => '🇫🇷'],
                ['code' => 'de', 'name' => 'Deutsch', 'flag' => '🇩🇪'],
            ],
            'availableThemes' => [
                ['value' => 'light', 'label' => __('ui.settings.theme_light')],
                ['value' => 'dark', 'label' => __('ui.settings.theme_dark')],
                ['value' => 'system', 'label' => __('ui.settings.theme_system')],
            ],
            'appSettings' => [
                'primary_color' => $settings->primary_color,
                'secondary_color' => $settings->secondary_color,
                'default_locale' => $settings->default_locale,
                'fallback_locale' => $settings->fallback_locale,
                'timezone' => $settings->timezone,
                'app_name' => $settings->app_name,
                'default_theme' => $settings->default_theme,
            ],
            'defaultSettings' => [
                'primary_color' => '204 70% 57%',
                'secondary_color' => '0 0% 92.1%',
                'default_locale' => 'fr',
                'fallback_locale' => 'en',
                'timezone' => 'Europe/Paris',
                'app_name' => 'Cabinet Médical',
                'default_theme' => 'system',
            ],
        ]);
    }

    /**
     * Update application appearance settings
     */
    public function update(StoreAppSettingsRequest $request): RedirectResponse
    {
        $this->settingsService->updateSettings($request->validated());

        return back()->with('toast', [
            'type' => 'success',
            'message' => __('ui.messages.settings_updated'),
        ]);
    }

    /**
     * Reset settings to defaults
     */
    public function reset(): RedirectResponse
    {
        $this->settingsService->resetToDefaults();

        return back()->with('toast', [
            'type' => 'success',
            'message' => __('ui.messages.settings_reset'),
        ]);
    }
}
