<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class ClinicSetting extends Model
{
    public const CACHE_KEY = 'clinic.settings';

    public const CACHE_TTL = 86400; // 24 hours

    protected $fillable = [
        'clinic_name',
        'country_code',
        'timezone',
        'default_slot_duration',
        'buffer_time',
        'advance_booking_days',
        'min_booking_notice',
        'auto_generate_slots',
        'allow_weekend_bookings',
        'sync_public_holidays',
        'last_holiday_sync',
    ];

    protected $casts = [
        'auto_generate_slots' => 'boolean',
        'allow_weekend_bookings' => 'boolean',
        'sync_public_holidays' => 'boolean',
        'last_holiday_sync' => 'datetime',
    ];

    /**
     * Get the singleton clinic settings instance (cached)
     */
    public static function get(): self
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return self::query()->firstOrCreate(
                ['id' => 1],
                [
                    'clinic_name' => 'Cabinet Médical',
                    'country_code' => 'FR',
                    'timezone' => 'Europe/Paris',
                    'default_slot_duration' => 30,
                    'buffer_time' => 5,
                    'advance_booking_days' => 90,
                    'min_booking_notice' => 60,
                    'auto_generate_slots' => true,
                    'allow_weekend_bookings' => false,
                    'sync_public_holidays' => true,
                ]
            );
        });
    }

    /**
     * Get a specific setting value
     */
    public static function getSetting(string $key, mixed $default = null): mixed
    {
        $settings = self::get();

        return $settings->$key ?? $default;
    }

    /**
     * Update settings
     */
    public static function updateSettings(array $data): self
    {
        $settings = self::get();
        $settings->update($data);
        self::clearCache();

        return $settings->fresh();
    }

    /**
     * Clear the settings cache
     */
    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Boot method to handle cache invalidation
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
