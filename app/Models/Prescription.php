<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Prescription extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'prescription_number',
        'patient_id',
        'doctor_id',
        'medical_record_id',
        'appointment_id',
        'prescription_date',
        'valid_until',
        'is_renewable',
        'renewal_count',
        'prescription_type',
        'medications',
        'general_instructions',
        'warnings',
        'status',
        'dispensed_at',
        'dispensed_by',
        'requires_id_verification',
        'is_narcotic',
        'controlled_substance_details',
        'pdf_path',
        'qr_code_path',
        'digital_signature',
        'signed_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'medications' => 'array',
        'prescription_date' => 'date',
        'valid_until' => 'date',
        'is_renewable' => 'boolean',
        'renewal_count' => 'integer',
        'dispensed_at' => 'datetime',
        'requires_id_verification' => 'boolean',
        'is_narcotic' => 'boolean',
        'signed_at' => 'datetime',
    ];

    // Relations
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function medicalRecord(): BelongsTo
    {
        return $this->belongsTo(MedicalRecord::class);
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Générer automatiquement un numéro d'ordonnance
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($prescription) {
            if (empty($prescription->prescription_number)) {
                $prescription->prescription_number = 'ORD-' . strtoupper(Str::random(10));
            }

            // Définir la date de validité par défaut (3 mois)
            if (empty($prescription->valid_until)) {
                $prescription->valid_until = now()->addMonths(3);
            }
        });
    }

    // Vérifier si l'ordonnance est encore valide
    public function isValid(): bool
    {
        return $this->status === 'active' &&
               $this->valid_until >= now();
    }

    // Vérifier si l'ordonnance est expirée
    public function isExpired(): bool
    {
        return $this->valid_until < now();
    }
}
