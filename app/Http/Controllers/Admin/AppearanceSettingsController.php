<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Inertia\Inertia;
use Inertia\Response;

class AppearanceSettingsController extends Controller
{
    /**
     * Display appearance settings page
     */
    public function index(): Response
    {
        return Inertia::render('Admin/Settings/Appearance', [
            'currentLocale' => app()->getLocale(),
            'availableLocales' => [
                ['code' => 'en', 'name' => 'English', 'flag' => '🇬🇧'],
                ['code' => 'fr', 'name' => 'Français', 'flag' => '🇫🇷'],
                ['code' => 'de', 'name' => 'Deutsch', 'flag' => '🇩🇪'],
            ],
            'appSettings' => [
                'default_locale' => Config::get('app.locale'),
                'fallback_locale' => Config::get('app.fallback_locale'),
                'timezone' => Config::get('app.timezone'),
                'app_name' => Config::get('app.name'),
            ],
        ]);
    }

    /**
     * Update application appearance settings
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'default_locale' => 'required|in:en,fr,de',
            'app_name' => 'required|string|max:255',
            'timezone' => 'required|string|timezone',
        ]);

        // Update .env file (for production, use a settings table)
        $this->updateEnvFile([
            'APP_LOCALE' => $validated['default_locale'],
            'APP_NAME' => '"'.$validated['app_name'].'"',
            'APP_TIMEZONE' => $validated['timezone'],
        ]);

        // Clear config cache
        Cache::forget('app.settings');

        return back()->with('toast', [
            'type' => 'success',
            'message' => __('ui.messages.settings_updated'),
        ]);
    }

    /**
     * Update environment file
     */
    private function updateEnvFile(array $data): void
    {
        $envFile = base_path('.env');
        $envContent = file_get_contents($envFile);

        foreach ($data as $key => $value) {
            // Check if key exists
            if (preg_match("/^{$key}=.*/m", $envContent)) {
                // Replace existing value
                $envContent = preg_replace(
                    "/^{$key}=.*/m",
                    "{$key}={$value}",
                    $envContent
                );
            } else {
                // Add new key-value pair
                $envContent .= "\n{$key}={$value}";
            }
        }

        file_put_contents($envFile, $envContent);
    }
}
