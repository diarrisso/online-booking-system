<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctorLeave extends Model
{
    protected $fillable = [
        'doctor_id',
        'title',
        'reason',
        'start_date',
        'end_date',
        'type',
        'status',
        'approved_by',
        'approved_at',
        'approval_notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'approved_at' => 'datetime',
    ];

    /**
     * Get the doctor that owns this leave
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    /**
     * Get the user who approved this leave
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Check if doctor is on leave on a specific date
     */
    public static function isDoctorOnLeave(int $doctorId, Carbon $date): bool
    {
        return self::query()
            ->where('doctor_id', $doctorId)
            ->where('status', 'approved')
            ->where('start_date', '<=', $date->format('Y-m-d'))
            ->where('end_date', '>=', $date->format('Y-m-d'))
            ->exists();
    }

    /**
     * Get leaves for a doctor in a date range
     */
    public static function getLeavesForDoctor(int $doctorId, Carbon $startDate, Carbon $endDate): \Illuminate\Database\Eloquent\Collection
    {
        return self::query()
            ->where('doctor_id', $doctorId)
            ->whereIn('status', ['approved', 'pending'])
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
     * Get pending leaves
     */
    public static function getPending(): \Illuminate\Database\Eloquent\Collection
    {
        return self::query()
            ->where('status', 'pending')
            ->with('doctor.user')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Approve this leave
     */
    public function approve(int $approvedBy, ?string $notes = null): bool
    {
        return $this->update([
            'status' => 'approved',
            'approved_by' => $approvedBy,
            'approved_at' => Carbon::now(),
            'approval_notes' => $notes,
        ]);
    }

    /**
     * Reject this leave
     */
    public function reject(int $rejectedBy, ?string $notes = null): bool
    {
        return $this->update([
            'status' => 'rejected',
            'approved_by' => $rejectedBy,
            'approved_at' => Carbon::now(),
            'approval_notes' => $notes,
        ]);
    }

    /**
     * Cancel this leave
     */
    public function cancel(): bool
    {
        return $this->update(['status' => 'cancelled']);
    }

    /**
     * Get the number of days this leave covers
     */
    public function getDurationInDaysAttribute(): int
    {
        return $this->start_date->diffInDays($this->end_date) + 1;
    }

    /**
     * Check if leave is approved
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Check if leave is pending
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if leave is rejected
     */
    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }
}
