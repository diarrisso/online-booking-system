<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class AppSetting extends Model
{
    protected $fillable = [
        'primary_color',
        'secondary_color',
        'default_locale',
        'fallback_locale',
        'app_name',
        'timezone',
        'default_theme',
    ];

    protected $casts = [
        'default_locale' => 'string',
        'default_theme' => 'string',
    ];

    /**
     * Cache key for application settings
     */
    public const CACHE_KEY = 'app.settings';

    /**
     * Cache TTL in seconds (24 hours)
     */
    public const CACHE_TTL = 86400;

    /**
     * Get the singleton instance of application settings
     * Uses cache for performance
     */
    public static function get(): self
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return self::query()->firstOrCreate(
                ['id' => 1],
                [
                    'primary_color' => '204 70% 57%',
                    'secondary_color' => '0 0% 92.1%',
                    'default_locale' => 'fr',
                    'fallback_locale' => 'en',
                    'app_name' => 'Cabinet Médical',
                    'timezone' => 'Europe/Paris',
                    'default_theme' => 'system',
                ]
            );
        });
    }

    /**
     * Update application settings and clear cache
     */
    public static function updateSettings(array $data): bool
    {
        $settings = self::query()->firstOrCreate(['id' => 1]);

        $updated = $settings->update($data);

        if ($updated) {
            self::clearCache();
        }

        return $updated;
    }

    /**
     * Clear the settings cache
     */
    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Get a specific setting value
     */
    public static function getSetting(string $key, mixed $default = null): mixed
    {
        return self::get()->$key ?? $default;
    }

    /**
     * Boot method to clear cache on model events
     */
    protected static function booted(): void
    {
        static::saved(function () {
            self::clearCache();
        });

        static::deleted(function () {
            self::clearCache();
        });
    }
}
