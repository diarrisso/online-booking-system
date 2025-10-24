<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClinicClosure extends Model
{
    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'type',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Get the user who created this closure
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Check if clinic is closed on a specific date
     */
    public static function isClosedOn(Carbon $date): bool
    {
        return self::query()
            ->where('is_active', true)
            ->where('start_date', '<=', $date->format('Y-m-d'))
            ->where('end_date', '>=', $date->format('Y-m-d'))
            ->exists();
    }

    /**
     * Get closures in a date range
     */
    public static function getClosuresInRange(Carbon $startDate, Carbon $endDate): \Illuminate\Database\Eloquent\Collection
    {
        return self::query()
            ->where('is_active', true)
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('start_date', [$startDate, $endDate])
                    ->orWhereBetween('end_date', [$startDate, $endDate])
                    ->orWhere(function ($q) use ($startDate, $endDate) {
                        $q->where('start_date', '<=', $startDate)
                            ->where('end_date', '>=', $endDate);
                    });
            })
            ->orderBy('start_date')
            ->get();
    }

    /**
     * Get upcoming closures
     */
    public static function getUpcoming(int $days = 90): \Illuminate\Database\Eloquent\Collection
    {
        $today = Carbon::today();
        $futureDate = Carbon::today()->addDays($days);

        return self::query()
            ->where('is_active', true)
            ->where('end_date', '>=', $today)
            ->where('start_date', '<=', $futureDate)
            ->orderBy('start_date')
            ->get();
    }

    /**
     * Get the number of days this closure covers
     */
    public function getDurationInDaysAttribute(): int
    {
        return $this->start_date->diffInDays($this->end_date) + 1;
    }

    /**
     * Check if closure is active now
     */
    public function isActiveNow(): bool
    {
        $today = Carbon::today();

        return $this->is_active &&
            $this->start_date->lte($today) &&
            $this->end_date->gte($today);
    }
}
