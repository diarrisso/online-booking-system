<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StaffAttendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'staff_id',
        'date',
        'clock_in',
        'clock_out',
        'break_start',
        'break_end',
        'total_minutes',
        'status',
        'notes',
        'clock_in_ip',
        'clock_out_ip',
    ];

    protected $casts = [
        'date' => 'date',
        'clock_in' => 'datetime:H:i',
        'clock_out' => 'datetime:H:i',
        'break_start' => 'datetime:H:i',
        'break_end' => 'datetime:H:i',
        'total_minutes' => 'integer',
    ];

    /**
     * Get the staff member for this attendance record
     */
    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    /**
     * Scope: Today's attendance
     */
    #[Scope]
    public function today(Builder $query): Builder
    {
        return $query->whereDate('date', now());
    }

    /**
     * Scope: This week's attendance
     */
    #[Scope]
    public function thisWeek(Builder $query): Builder
    {
        return $query->whereBetween('date', [
            now()->startOfWeek(),
            now()->endOfWeek(),
        ]);
    }

    /**
     * Scope: This month's attendance
     */
    #[Scope]
    public function thisMonth(Builder $query): Builder
    {
        return $query->whereMonth('date', now()->month)
            ->whereYear('date', now()->year);
    }

    /**
     * Scope: Filter by status
     */
    #[Scope]
    public function status(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    /**
     * Scope: Filter by staff
     */
    #[Scope]
    public function forStaff(Builder $query, int $staffId): Builder
    {
        return $query->where('staff_id', $staffId);
    }

    /**
     * Scope: Filter by date range
     */
    #[Scope]
    public function dateBetween(Builder $query, string $startDate, string $endDate): Builder
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    /**
     * Scope: Present records
     */
    #[Scope]
    public function present(Builder $query): Builder
    {
        return $query->where('status', 'present');
    }

    /**
     * Scope: Late arrivals
     */
    #[Scope]
    public function late(Builder $query): Builder
    {
        return $query->where('status', 'late');
    }

    /**
     * Scope: Absences
     */
    #[Scope]
    public function absent(Builder $query): Builder
    {
        return $query->where('status', 'absent');
    }

    /**
     * Calculate total working hours
     */
    public function calculateTotalMinutes(): int
    {
        if (! $this->clock_in || ! $this->clock_out) {
            return 0;
        }

        $clockIn = \Carbon\Carbon::parse($this->clock_in);
        $clockOut = \Carbon\Carbon::parse($this->clock_out);
        $totalMinutes = $clockOut->diffInMinutes($clockIn);

        // Subtract break time if recorded
        if ($this->break_start && $this->break_end) {
            $breakStart = \Carbon\Carbon::parse($this->break_start);
            $breakEnd = \Carbon\Carbon::parse($this->break_end);
            $breakMinutes = $breakEnd->diffInMinutes($breakStart);
            $totalMinutes -= $breakMinutes;
        }

        return $totalMinutes;
    }

    /**
     * Clock in
     */
    public function clockIn(string $ipAddress): bool
    {
        $this->clock_in = now();
        $this->clock_in_ip = $ipAddress;

        return $this->save();
    }

    /**
     * Clock out and calculate total time
     */
    public function clockOut(string $ipAddress): bool
    {
        $this->clock_out = now();
        $this->clock_out_ip = $ipAddress;
        $this->total_minutes = $this->calculateTotalMinutes();

        return $this->save();
    }

    /**
     * Start break
     */
    public function startBreak(): bool
    {
        $this->break_start = now();

        return $this->save();
    }

    /**
     * End break
     */
    public function endBreak(): bool
    {
        $this->break_end = now();

        return $this->save();
    }

    /**
     * Get total hours as decimal
     */
    public function getTotalHoursAttribute(): float
    {
        return round($this->total_minutes / 60, 2);
    }

    /**
     * Check if staff member is currently clocked in
     */
    public function isClockedIn(): bool
    {
        return $this->clock_in !== null && $this->clock_out === null;
    }

    /**
     * Check if on break
     */
    public function isOnBreak(): bool
    {
        return $this->break_start !== null && $this->break_end === null;
    }

    /**
     * Determine if arrival was late based on schedule
     */
    public function isLateArrival(): bool
    {
        $schedule = StaffSchedule::where('staff_id', $this->staff_id)
            ->where('date', $this->date)
            ->first();

        if (! $schedule || ! $this->clock_in) {
            return false;
        }

        $scheduledStart = \Carbon\Carbon::parse($schedule->start_time);
        $actualStart = \Carbon\Carbon::parse($this->clock_in);

        // Late if more than 5 minutes after scheduled start
        return $actualStart->diffInMinutes($scheduledStart, false) > 5;
    }

    /**
     * Get overtime minutes (if worked more than scheduled)
     */
    public function getOvertimeMinutes(): int
    {
        $schedule = StaffSchedule::where('staff_id', $this->staff_id)
            ->where('date', $this->date)
            ->first();

        if (! $schedule || ! $this->total_minutes) {
            return 0;
        }

        $scheduledMinutes = $schedule->total_hours * 60;

        return max(0, $this->total_minutes - $scheduledMinutes);
    }
}
