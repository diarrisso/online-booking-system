<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmergencyAdmission extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id', 'emergency_room_id', 'attending_doctor_id', 'admission_number',
        'arrival_datetime', 'triage_datetime', 'treatment_start', 'discharge_datetime',
        'triage_level', 'arrival_mode', 'chief_complaint', 'vital_signs', 'triage_notes',
        'treatment_notes', 'discharge_type', 'discharge_instructions', 'status', 'total_cost',
    ];

    protected $casts = [
        'arrival_datetime' => 'datetime',
        'triage_datetime' => 'datetime',
        'treatment_start' => 'datetime',
        'discharge_datetime' => 'datetime',
        'vital_signs' => 'array',
        'total_cost' => 'decimal:2',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function emergencyRoom(): BelongsTo
    {
        return $this->belongsTo(EmergencyRoom::class);
    }

    public function attendingDoctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'attending_doctor_id');
    }

    public function scopeWaiting($query)
    {
        return $query->where('status', 'waiting');
    }

    public function scopeCritical($query)
    {
        return $query->where('triage_level', 'immediate');
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['waiting', 'triage', 'in_treatment']);
    }

    public function startTriage(): bool
    {
        $this->status = 'triage';
        $this->triage_datetime = now();

        return $this->save();
    }

    public function startTreatment(): bool
    {
        $this->status = 'in_treatment';
        $this->treatment_start = now();

        return $this->save();
    }
}
