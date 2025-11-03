<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StaffLeaveBalance extends Model
{
    use HasFactory;

    protected $fillable = [
        'staff_id',
        'year',
        'leave_type',
        'total_days',
        'used_days',
        'remaining_days',
        'carried_over',
    ];

    protected $casts = [
        'year' => 'integer',
        'total_days' => 'decimal:2',
        'used_days' => 'decimal:2',
        'remaining_days' => 'decimal:2',
        'carried_over' => 'decimal:2',
    ];

    /**
     * Get the staff member for this balance
     */
    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    /**
     * Scope: Current year balances
     */
    public function scopeCurrentYear($query)
    {
        return $query->where('year', now()->year);
    }

    /**
     * Scope: Filter by leave type
     */
    public function scopeType($query, string $type)
    {
        return $query->where('leave_type', $type);
    }

    /**
     * Scope: Vacation balances
     */
    public function scopeVacation($query)
    {
        return $query->where('leave_type', 'vacation');
    }

    /**
     * Scope: Sick leave balances
     */
    public function scopeSickLeave($query)
    {
        return $query->where('leave_type', 'sick_leave');
    }

    /**
     * Use days from balance
     */
    public function useDays(float $days): bool
    {
        if ($this->remaining_days < $days) {
            return false;
        }

        $this->used_days += $days;
        $this->remaining_days -= $days;

        return $this->save();
    }

    /**
     * Return days to balance (e.g., cancelled leave)
     */
    public function returnDays(float $days): bool
    {
        $this->used_days -= $days;
        $this->remaining_days += $days;

        // Ensure values don't go negative
        $this->used_days = max(0, $this->used_days);
        $this->remaining_days = min($this->total_days, $this->remaining_days);

        return $this->save();
    }

    /**
     * Reset balance for new year
     */
    public function resetForNewYear(int $newYear, float $carryOver = 0): self
    {
        return self::create([
            'staff_id' => $this->staff_id,
            'year' => $newYear,
            'leave_type' => $this->leave_type,
            'total_days' => $this->total_days + $carryOver,
            'used_days' => 0,
            'remaining_days' => $this->total_days + $carryOver,
            'carried_over' => $carryOver,
        ]);
    }

    /**
     * Check if staff member can take requested days
     */
    public function canTake(float $days): bool
    {
        return $this->remaining_days >= $days;
    }

    /**
     * Get usage percentage
     */
    public function getUsagePercentageAttribute(): float
    {
        if ($this->total_days == 0) {
            return 0;
        }

        return round(($this->used_days / $this->total_days) * 100, 2);
    }
}
