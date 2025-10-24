<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicOpeningHour extends Model
{
    protected $fillable = [
        'day_of_week',
        'open_time',
        'close_time',
        'is_closed',
    ];

    protected $casts = [
        'is_closed' => 'boolean',
        'open_time' => 'datetime:H:i',
        'close_time' => 'datetime:H:i',
    ];

    /**
     * Get opening hours for a specific day
     */
    public static function forDay(int $dayOfWeek): ?self
    {
        return self::query()->where('day_of_week', $dayOfWeek)->first();
    }

    /**
     * Check if clinic is open on a specific day
     */
    public static function isOpenOnDay(int $dayOfWeek): bool
    {
        $hours = self::forDay($dayOfWeek);

        return $hours && ! $hours->is_closed;
    }

    /**
     * Get all opening hours sorted by day
     */
    public static function getAllSorted(): \Illuminate\Database\Eloquent\Collection
    {
        return self::query()->orderBy('day_of_week')->get();
    }

    /**
     * Day of week name accessor
     */
    public function getDayNameAttribute(): string
    {
        $days = [
            0 => 'Sunday',
            1 => 'Monday',
            2 => 'Tuesday',
            3 => 'Wednesday',
            4 => 'Thursday',
            5 => 'Friday',
            6 => 'Saturday',
        ];

        return $days[$this->day_of_week] ?? 'Unknown';
    }
}
