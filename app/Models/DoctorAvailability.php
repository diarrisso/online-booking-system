<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DoctorAvailability extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'doctor_id',
        'type',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'all_day',
        'is_recurring',
        'recurrence_pattern',
        'recurrence_days',
        'recurrence_end_date',
        'title',
        'reason',
        'notes',
        'replacement_doctor_id',
        'existing_appointments_action',
        'notify_patients',
        'patients_notified',
        'patients_notified_at',
        'status',
        'approved_by',
        'approved_at',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'recurrence_end_date' => 'date',
        'recurrence_days' => 'array', // Critical: Converts JSON to/from array
        'all_day' => 'boolean',
        'is_recurring' => 'boolean',
        'notify_patients' => 'boolean',
        'patients_notified' => 'boolean',
        'patients_notified_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function replacementDoctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'replacement_doctor_id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
