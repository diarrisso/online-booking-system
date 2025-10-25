<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Appointment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'appointment_type_id',
        'insurance_id',
        'doctor_id',
        'time_slot_id',
        'appointment_date',
        'appointment_time',
        'reason',
        'status',
        'notes',
        'patient_id',
        'confirmation_token',
        'token_expires_at',
        'confirmed_at',
        'cancellation_reason',
        'appointment_reference_number',
        'is_first_visit',
    ];

    protected $dates = [
        'date',
        'token_expires_at',
        'confirmed_at',
    ];

    protected $casts = [
        'is_first_visite' => 'boolean',
        'token_expires_at' => 'datetime',
        'confirmed_at' => 'datetime',
        'date' => 'datetime',

    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($appointment) {
            $appointment->reference = 'TERMIN-'.mt_rand(1000, 9999).'-'.strtoupper(Str::random(4));
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function appointmentType(): BelongsTo
    {
        return $this->belongsTo(AppointmentType::class);
    }

    public function patient(): belongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): belongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function timeSlot(): belongsTo
    {
        return $this->belongsTo(TimeSlot::class);
    }

    public function treatment(): belongsTo
    {
        return $this->belongsTo(Treatment::class);
    }

    public function insurance(): belongsTo
    {
        return $this->belongsTo(Insurance::class);
    }

    public function waitingRoom(): HasOne
    {
        return $this->hasOne(WaitingRoom::class);
    }

    public function medicalRecords(): HasMany
    {
        return $this->hasMany(MedicalRecord::class);
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    public function generateConfirmAppointmentToken()
    {
        $this->confirmation_token = Str::random(64);
        $this->token_expires_at = now()->addHours(24);
        $this->save();

        return $this->confirmation_token;
    }

    public function isConfirmAppointmentValid(): bool
    {
        return $this->token_expires_at > now();
    }

    public function appointmentConfirm(): bool
    {
        if ($this->isConfirmAppointmentValid()) {

            $this->confirmed_at = now();
            $this->save();

            return true;

        }

        return false;
    }
}
