<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    protected $fillable = [
        'name',
        'date',
        'country_code',
        'is_recurring',
        'type',
        'is_active',
        'source',
    ];

    protected $casts = [
        'date' => 'date',
        'is_recurring' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Check if a given date is a holiday
     */
    public static function isHoliday(Carbon $date, string $countryCode = 'FR'): bool
    {
        return self::query()
            ->where('date', $date->format('Y-m-d'))
            ->where('country_code', $countryCode)
            ->where('is_active', true)
            ->exists();
    }

    /**
     * Get holidays for a date range
     */
    public static function getHolidaysInRange(Carbon $startDate, Carbon $endDate, string $countryCode = 'FR'): \Illuminate\Database\Eloquent\Collection
    {
        return self::query()
            ->whereBetween('date', [$startDate, $endDate])
            ->where('country_code', $countryCode)
            ->where('is_active', true)
            ->orderBy('date')
            ->get();
    }

    /**
     * Get all active holidays for a country
     */
    public static function getActiveForCountry(string $countryCode = 'FR'): \Illuminate\Database\Eloquent\Collection
    {
        return self::query()
            ->where('country_code', $countryCode)
            ->where('is_active', true)
            ->orderBy('date')
            ->get();
    }

    /**
     * Get upcoming holidays (next 90 days)
     */
    public static function getUpcoming(int $days = 90, string $countryCode = 'FR'): \Illuminate\Database\Eloquent\Collection
    {
        $startDate = Carbon::today();
        $endDate = Carbon::today()->addDays($days);

        return self::getHolidaysInRange($startDate, $endDate, $countryCode);
    }

    /**
     * Check if this holiday is from API
     */
    public function isFromApi(): bool
    {
        return $this->source === 'api';
    }

    /**
     * Check if this holiday is manually created
     */
    public function isManual(): bool
    {
        return $this->source === 'manual';
    }
}
