<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WaitingRoom extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_id',
        'patient_id',
        'doctor_id',
        'status',
        'checked_in_at',
        'called_at',
        'consultation_started_at',
        'consultation_ended_at',
        'wait_time_minutes',
        'consultation_duration_minutes',
        'queue_position',
        'estimated_wait_minutes',
        'checkin_method',
        'checkin_location',
        'patient_notes',
        'staff_notes',
        'is_urgent',
        'priority',
        'sms_sent',
        'sms_sent_at',
        'called_by_staff',
        'satisfaction_rating',
        'satisfaction_comment',
        'checked_in_by',
    ];

    protected $casts = [
        'checked_in_at' => 'datetime',
        'called_at' => 'datetime',
        'consultation_started_at' => 'datetime',
        'consultation_ended_at' => 'datetime',
        'sms_sent_at' => 'datetime',
        'is_urgent' => 'boolean',
        'sms_sent' => 'boolean',
    ];

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function checkedInBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_in_by');
    }

    // ============================================================================
    // SCOPES - Spatie Query Builder Support
    // ============================================================================

    /**
     * Filter entries for today
     */
    #[Scope]
    public function today(Builder $query): Builder
    {
        return $query->whereHas('appointment', function ($q) {
            $q->whereDate('appointment_date', today());
        });
    }

    /**
     * Filter entries by status
     */
    #[Scope]
    public function byStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    /**
     * Filter waiting entries (checked_in or waiting status)
     */
    #[Scope]
    public function waiting(Builder $query): Builder
    {
        return $query->whereIn('status', ['checked_in', 'waiting']);
    }

    /**
     * Filter entries in consultation
     */
    #[Scope]
    public function inConsultation(Builder $query): Builder
    {
        return $query->where('status', 'in_consultation');
    }

    /**
     * Filter completed entries
     */
    #[Scope]
    public function completed(Builder $query): Builder
    {
        return $query->where('status', 'completed');
    }

    /**
     * Filter no-show entries
     */
    #[Scope]
    public function noShow(Builder $query): Builder
    {
        return $query->where('status', 'no_show');
    }

    /**
     * Filter entries by doctor
     */
    #[Scope]
    public function forDoctor(Builder $query, int $doctorId): Builder
    {
        return $query->where('doctor_id', $doctorId);
    }

    /**
     * Filter entries by patient
     */
    #[Scope]
    public function forPatient(Builder $query, int $patientId): Builder
    {
        return $query->where('patient_id', $patientId);
    }

    /**
     * Filter entries by priority
     */
    #[Scope]
    public function byPriority(Builder $query, string $priority): Builder
    {
        return $query->where('priority', $priority);
    }

    /**
     * Filter urgent entries
     */
    #[Scope]
    public function urgent(Builder $query): Builder
    {
        return $query->where('priority', 'urgent');
    }

    /**
     * Filter high priority entries
     */
    #[Scope]
    public function highPriority(Builder $query): Builder
    {
        return $query->where('priority', 'high');
    }

    /**
     * Filter entries with wait time recorded
     */
    #[Scope]
    public function withWaitTime(Builder $query): Builder
    {
        return $query->whereNotNull('wait_time_minutes');
    }

    /**
     * Filter entries by date range (via appointment date)
     */
    #[Scope]
    public function betweenDates(Builder $query, string $startDate, string $endDate): Builder
    {
        return $query->whereHas('appointment', function ($q) use ($startDate, $endDate) {
            $q->whereBetween('appointment_date', [$startDate, $endDate]);
        });
    }

    /**
     * Order by priority (urgent first)
     */
    #[Scope]
    public function orderedByPriority(Builder $query): Builder
    {
        return $query->orderByRaw("CASE
            WHEN priority = 'urgent' THEN 1
            WHEN priority = 'high' THEN 2
            WHEN priority = 'normal' THEN 3
            WHEN priority = 'low' THEN 4
            ELSE 5
        END");
    }

    /**
     * Filter entries checked in by receptionist
     */
    #[Scope]
    public function checkedInByReceptionist(Builder $query): Builder
    {
        return $query->where('checkin_method', 'receptionist');
    }

    /**
     * Filter entries with SMS sent
     */
    #[Scope]
    public function smsSent(Builder $query): Builder
    {
        return $query->where('sms_sent', true);
    }
}
