<?php

namespace App\Models;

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
}
