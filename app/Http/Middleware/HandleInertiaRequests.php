<?php

namespace App\Http\Middleware;

use App\Models\ApplicationSettings;
use App\Models\AppSetting;
use App\Services\SettingsMenuService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\File;
use Inertia\Middleware;
use Tighten\Ziggy\Ziggy;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        [$message, $author] = str(Inspiring::quotes()->random())->explode('-');

        // dd($request->session()->all());
        return [
            ...parent::share($request),

            'flash' => [
                'toast' => $request->session()->get('toast'),
            ],

            'appUrl' => config('app.url'),
            'name' => config('app.name'),
            'quote' => ['message' => trim($message), 'author' => trim($author)],
            'auth' => [
                'user' => $request->user() ? [
                    ...$request->user()->toArray(),
                    'permissions' => $request->user()->getAllPermissions()->pluck('name')->toArray(),
                    'roles' => $request->user()->roles->pluck('name')->toArray(),
                ] : null,
            ],
            'ziggy' => fn () => [
                ...(new Ziggy)->toArray(),
                'location' => $request->fullUrl(),
            ],
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
            'locale' => App::getLocale(),
            'translations' => $this->getTranslations(App::getLocale()),
            'availableLocales' => [
                ['code' => 'en', 'name' => 'English', 'flag' => '🇬🇧'],
                ['code' => 'fr', 'name' => 'Français', 'flag' => '🇫🇷'],
                ['code' => 'de', 'name' => 'Deutsch', 'flag' => '🇩🇪'],
            ],
            'appearance' => $request->cookie('appearance', 'system'),
            'settingsMenu' => $request->user() ? app(SettingsMenuService::class)->getMenuItems($request->user()) : [],
            'appSettings' => $this->getAppSettings(),
            'applicationSettings' => $this->getApplicationSettings(),
        ];

    }

    /**
     * Load translations for the given locale
     */
    protected function getTranslations(string $locale): array
    {
        $translations = [];
        $langPath = lang_path($locale);

        if (File::exists($langPath)) {
            $files = File::files($langPath);

            foreach ($files as $file) {
                $key = $file->getFilenameWithoutExtension();
                $translations[$key] = require $file->getPathname();
            }
        }

        return $translations;
    }

    /**
     * Get application settings for frontend
     */
    protected function getAppSettings(): array
    {
        try {
            $settings = AppSetting::get();

            return [
                'primary_color' => $settings->primary_color,
                'secondary_color' => $settings->secondary_color,
                'default_locale' => $settings->default_locale,
                'app_name' => $settings->app_name,
                'timezone' => $settings->timezone,
                'default_theme' => $settings->default_theme,
            ];
        } catch (\Exception $e) {
            // Fallback if database is not available or settings table doesn't exist yet
            return [
                'primary_color' => '204 70% 57%',
                'secondary_color' => '0 0% 92.1%',
                'default_locale' => 'fr',
                'app_name' => config('app.name', 'Cabinet Médical'),
                'timezone' => config('app.timezone', 'Europe/Paris'),
                'default_theme' => 'system',
            ];
        }
    }

    /**
     * Get application settings (facility configuration) for frontend
     */
    protected function getApplicationSettings(): ?array
    {
        try {
            $settings = ApplicationSettings::current();

            return $settings ? $settings->toArray() : null;
        } catch (\Exception $e) {
            // Fallback if database is not available or settings table doesn't exist yet
            return null;
        }
    }
}
