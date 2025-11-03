<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StaffSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'staff_id',
        'date',
        'start_time',
        'end_time',
        'break_start',
        'break_end',
        'shift_type',
        'location',
        'notes',
        'status',
    ];

    protected $casts = [
        'date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'break_start' => 'datetime:H:i',
        'break_end' => 'datetime:H:i',
    ];

    /**
     * Get the staff member for this schedule
     */
    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    /**
     * Scope: Today's schedules
     */
    public function scopeToday($query)
    {
        return $query->whereDate('date', now());
    }

    /**
     * Scope: This week's schedules
     */
    public function scopeThisWeek($query)
    {
        return $query->whereBetween('date', [
            now()->startOfWeek(),
            now()->endOfWeek(),
        ]);
    }

    /**
     * Scope: Filter by status
     */
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope: Filter by shift type
     */
    public function scopeShiftType($query, string $shiftType)
    {
        return $query->where('shift_type', $shiftType);
    }

    /**
     * Calculate total working hours (excluding break)
     */
    public function getTotalHoursAttribute(): float
    {
        $start = \Carbon\Carbon::parse($this->start_time);
        $end = \Carbon\Carbon::parse($this->end_time);
        $totalMinutes = $end->diffInMinutes($start);

        if ($this->break_start && $this->break_end) {
            $breakStart = \Carbon\Carbon::parse($this->break_start);
            $breakEnd = \Carbon\Carbon::parse($this->break_end);
            $breakMinutes = $breakEnd->diffInMinutes($breakStart);
            $totalMinutes -= $breakMinutes;
        }

        return round($totalMinutes / 60, 2);
    }

    /**
     * Check if schedule overlaps with another schedule
     */
    public function overlaps(StaffSchedule $other): bool
    {
        if ($this->date !== $other->date || $this->staff_id !== $other->staff_id) {
            return false;
        }

        $thisStart = \Carbon\Carbon::parse($this->start_time);
        $thisEnd = \Carbon\Carbon::parse($this->end_time);
        $otherStart = \Carbon\Carbon::parse($other->start_time);
        $otherEnd = \Carbon\Carbon::parse($other->end_time);

        return $thisStart->lt($otherEnd) && $thisEnd->gt($otherStart);
    }
}
