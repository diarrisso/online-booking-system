<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class StaffLeave extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'staff_id',
        'leave_type',
        'start_date',
        'end_date',
        'total_days',
        'reason',
        'medical_certificate_path',
        'status',
        'approved_by',
        'approved_at',
        'rejection_reason',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'total_days' => 'integer',
        'approved_at' => 'datetime',
    ];

    /**
     * Get the staff member for this leave
     */
    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    /**
     * Get the user who approved this leave
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Scope: Pending leaves
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope: Approved leaves
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope: Current leaves (ongoing)
     */
    public function scopeCurrent($query)
    {
        return $query->where('status', 'approved')
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now());
    }

    /**
     * Scope: Upcoming leaves
     */
    public function scopeUpcoming($query)
    {
        return $query->where('status', 'approved')
            ->where('start_date', '>', now());
    }

    /**
     * Scope: Filter by leave type
     */
    public function scopeType($query, string $type)
    {
        return $query->where('leave_type', $type);
    }

    /**
     * Scope: Filter by year
     */
    public function scopeYear($query, int $year)
    {
        return $query->whereYear('start_date', $year);
    }

    /**
     * Check if leave is currently active
     */
    public function isActive(): bool
    {
        return $this->status === 'approved'
            && $this->start_date <= now()
            && $this->end_date >= now();
    }

    /**
     * Check if leave overlaps with another leave
     */
    public function overlaps(StaffLeave $other): bool
    {
        if ($this->staff_id !== $other->staff_id) {
            return false;
        }

        return $this->start_date <= $other->end_date
            && $this->end_date >= $other->start_date;
    }

    /**
     * Calculate total business days (excluding weekends)
     */
    public function calculateBusinessDays(): int
    {
        $start = $this->start_date;
        $end = $this->end_date;
        $days = 0;

        while ($start <= $end) {
            if (! $start->isWeekend()) {
                $days++;
            }
            $start->addDay();
        }

        return $days;
    }

    /**
     * Approve the leave request
     */
    public function approve(User $approver): bool
    {
        $this->status = 'approved';
        $this->approved_by = $approver->id;
        $this->approved_at = now();

        return $this->save();
    }

    /**
     * Reject the leave request
     */
    public function reject(User $approver, string $reason): bool
    {
        $this->status = 'rejected';
        $this->approved_by = $approver->id;
        $this->approved_at = now();
        $this->rejection_reason = $reason;

        return $this->save();
    }
}
