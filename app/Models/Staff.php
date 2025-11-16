<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Staff extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'staff';

    protected $fillable = [
        'user_id',
        'employee_number',
        'first_name',
        'last_name',
        'email',
        'phone',
        'employment_type',
        'position',
        'specialization',
        'license_number',
        'hire_date',
        'contract_end_date',
        'hourly_rate',
        'weekly_hours',
        'qualifications',
        'emergency_contact',
        'status',
    ];

    protected $casts = [
        'hire_date' => 'date',
        'contract_end_date' => 'date',
        'hourly_rate' => 'decimal:2',
        'weekly_hours' => 'integer',
        'qualifications' => 'array',
        'emergency_contact' => 'array',
    ];

    /**
     * Get the user account for this staff member
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the schedules for this staff member
     */
    public function schedules(): HasMany
    {
        return $this->hasMany(StaffSchedule::class);
    }

    /**
     * Get the leaves for this staff member
     */
    public function leaves(): HasMany
    {
        return $this->hasMany(StaffLeave::class);
    }

    /**
     * Get the leave balances for this staff member
     */
    public function leaveBalances(): HasMany
    {
        return $this->hasMany(StaffLeaveBalance::class);
    }

    /**
     * Get the evaluations for this staff member
     */
    public function evaluations(): HasMany
    {
        return $this->hasMany(StaffEvaluation::class);
    }

    /**
     * Get the attendance records for this staff member
     */
    public function attendance(): HasMany
    {
        return $this->hasMany(StaffAttendance::class);
    }

    /**
     * Get the nursing notes created by this staff member (if nurse)
     */
    public function nursingNotes(): HasMany
    {
        return $this->hasMany(NursingNote::class, 'nurse_id');
    }

    /**
     * Get the departments headed by this staff member
     */
    public function headedDepartments(): HasMany
    {
        return $this->hasMany(HospitalDepartment::class, 'head_nurse_id');
    }

    /**
     * Scope: Active staff only
     */
    #[Scope]
    public function active(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope: Filter by position
     */
    #[Scope]
    public function position(Builder $query, string $position): Builder
    {
        return $query->where('position', $position);
    }

    /**
     * Scope: Full-time employees
     */
    #[Scope]
    public function fullTime(Builder $query): Builder
    {
        return $query->where('employment_type', 'full_time');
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
     * Scope: Filter by employment type
     */
    #[Scope]
    public function employmentType(Builder $query, string $type): Builder
    {
        return $query->where('employment_type', $type);
    }

    /**
     * Scope: Search by name, email, or employee number
     */
    #[Scope]
    public function search(Builder $query, string $search): Builder
    {
        return $query->where(function ($q) use ($search) {
            $q->where('first_name', 'LIKE', '%'.$search.'%')
                ->orWhere('last_name', 'LIKE', '%'.$search.'%')
                ->orWhere('email', 'LIKE', '%'.$search.'%')
                ->orWhere('employee_number', 'LIKE', '%'.$search.'%');
        });
    }

    /**
     * Scope: Filter by on leave status
     */
    #[Scope]
    public function onLeave(Builder $query): Builder
    {
        return $query->where('status', 'on_leave');
    }

    /**
     * Get full name attribute
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /**
     * Check if staff member is currently on leave
     */
    public function isOnLeave(): bool
    {
        return $this->leaves()
            ->where('status', 'approved')
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->exists();
    }

    /**
     * Get current schedule for today
     */
    public function todaySchedule()
    {
        return $this->schedules()
            ->where('date', now()->toDateString())
            ->first();
    }

    /**
     * Calculate remaining vacation days for current year
     */
    public function getRemainingVacationDays(): float
    {
        $balance = $this->leaveBalances()
            ->where('year', now()->year)
            ->where('leave_type', 'vacation')
            ->first();

        return $balance ? $balance->remaining_days : 0;
    }
}
