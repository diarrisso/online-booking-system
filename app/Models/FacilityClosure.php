<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FacilityClosure extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'closure_type',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'is_full_day',
        'is_recurring',
        'recurrence_rule',
        'emergency_contact',
        'notify_patients',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'is_full_day' => 'boolean',
        'is_recurring' => 'boolean',
        'notify_patients' => 'boolean',
    ];

    /**
     * Scope: Upcoming closures
     */
    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>=', now()->toDateString());
    }

    /**
     * Scope: Current closures (ongoing)
     */
    public function scopeCurrent($query)
    {
        return $query->where('start_date', '<=', now()->toDateString())
            ->where('end_date', '>=', now()->toDateString());
    }

    /**
     * Scope: Past closures
     */
    public function scopePast($query)
    {
        return $query->where('end_date', '<', now()->toDateString());
    }

    /**
     * Scope: Filter by closure type
     */
    public function scopeType($query, string $type)
    {
        return $query->where('closure_type', $type);
    }

    /**
     * Scope: Holidays only
     */
    public function scopeHolidays($query)
    {
        return $query->where('closure_type', 'holiday');
    }

    /**
     * Scope: Full day closures
     */
    public function scopeFullDay($query)
    {
        return $query->where('is_full_day', true);
    }

    /**
     * Scope: Recurring closures
     */
    public function scopeRecurring($query)
    {
        return $query->where('is_recurring', true);
    }

    /**
     * Check if a given date falls within this closure
     */
    public function includesDate(\Carbon\Carbon $date): bool
    {
        return $date->between($this->start_date, $this->end_date);
    }

    /**
     * Check if closure is currently active
     */
    public function isActive(): bool
    {
        $today = now()->toDateString();

        if (! $this->includesDate(now())) {
            return false;
        }

        // If it's a full day closure, it's active
        if ($this->is_full_day) {
            return true;
        }

        // Check time if partial closure
        if ($this->start_time && $this->end_time) {
            $currentTime = now()->format('H:i');

            return $currentTime >= $this->start_time->format('H:i')
                && $currentTime <= $this->end_time->format('H:i');
        }

        return false;
    }

    /**
     * Get duration in days
     */
    public function getDurationAttribute(): int
    {
        return $this->start_date->diffInDays($this->end_date) + 1;
    }

    /**
     * Get affected appointments (for notification purposes)
     */
    public function getAffectedAppointmentsCount(): int
    {
        return Appointment::whereBetween('appointment_date', [
            $this->start_date,
            $this->end_date,
        ])->whereIn('status', ['scheduled', 'confirmed'])->count();
    }

    /**
     * Generate recurrence dates based on RRULE
     * Simplified implementation - would need proper RRULE parser for production
     */
    public function getRecurrenceDates(int $limit = 10): array
    {
        if (! $this->is_recurring || ! $this->recurrence_rule) {
            return [];
        }

        // Placeholder - implement proper RRULE parsing
        // This would use a library like recurr/recurr
        return [];
    }
}
