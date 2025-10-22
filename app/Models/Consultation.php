<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_id',
        'doctor_id',
        'patient_id',
        'chief_complaint',
        'symptoms',
        'diagnosis',
        'treatment_plan',
        'notes',
        'prescriptions_notes',
        'follow_up_notes',
        'next_appointment_date',
        'vital_signs',
        'started_at',
        'completed_at',
        'duration_minutes',
        'status',
    ];

    protected $casts = [
        'vital_signs' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'next_appointment_date' => 'date',
    ];

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function internalMessages(): HasMany
    {
        return $this->hasMany(InternalMessage::class);
    }
}
