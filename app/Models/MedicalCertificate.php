<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

class MedicalCertificate extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'certificate_number',
        'patient_id',
        'doctor_id',
        'medical_record_id',
        'appointment_id',
        'certificate_type',
        'issue_date',
        'valid_from',
        'valid_until',
        'duration_days',
        'diagnosis_summary',
        'medical_findings',
        'recommendations',
        'restrictions',
        'additional_notes',
        'with_hospital_stay',
        'work_accident',
        'allows_outings',
        'workplace_restrictions',
        'sports_level',
        'sports_restrictions',
        'status',
        'amended_by_certificate_id',
        'pdf_path',
        'qr_code_path',
        'watermark_path',
        'digital_signature',
        'signed_at',
        'verification_code',
        'sent_to_employer',
        'employer_sent_at',
        'sent_to_insurance',
        'insurance_sent_at',
        'patient_consent',
        'consent_given_at',
        'is_confidential',
        'created_by',
        'updated_by',
        'verified_by',
        'last_accessed_at',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'valid_from' => 'date',
        'valid_until' => 'date',
        'duration_days' => 'integer',
        'with_hospital_stay' => 'boolean',
        'work_accident' => 'boolean',
        'allows_outings' => 'boolean',
        'signed_at' => 'datetime',
        'sent_to_employer' => 'boolean',
        'employer_sent_at' => 'datetime',
        'sent_to_insurance' => 'boolean',
        'insurance_sent_at' => 'datetime',
        'patient_consent' => 'boolean',
        'consent_given_at' => 'datetime',
        'is_confidential' => 'boolean',
        'last_accessed_at' => 'datetime',
    ];

    // Champs sensibles à chiffrer
    protected $encrypted = [
        'diagnosis_summary',
        'medical_findings',
        'recommendations',
        'restrictions',
        'additional_notes',
        'workplace_restrictions',
        'sports_restrictions',
    ];

    // Auto-encrypt/decrypt
    public function setAttribute($key, $value)
    {
        if (in_array($key, $this->encrypted) && ! empty($value)) {
            $value = Crypt::encryptString($value);
        }

        return parent::setAttribute($key, $value);
    }

    public function getAttribute($key)
    {
        $value = parent::getAttribute($key);

        if (in_array($key, $this->encrypted) && ! empty($value)) {
            try {
                $value = Crypt::decryptString($value);
            } catch (\Exception $e) {
                // Support legacy payloads encrypted via Crypt::encrypt (serialized)
                try {
                    $value = Crypt::decrypt($value);
                } catch (\Exception $e2) {
                    return $value;
                }
            }
        }

        return $value;
    }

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

    public function amendedBy(): BelongsTo
    {
        return $this->belongsTo(MedicalCertificate::class, 'amended_by_certificate_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Boot
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($certificate) {
            if (empty($certificate->certificate_number)) {
                $certificate->certificate_number = 'CERT-'.strtoupper(Str::random(12));
            }

            if (empty($certificate->verification_code)) {
                $certificate->verification_code = strtoupper(Str::random(8));
            }

            // Calculer valid_until si duration_days fourni
            if ($certificate->duration_days && ! $certificate->valid_until) {
                $certificate->valid_until = now()->addDays($certificate->duration_days);
            }
        });
    }

    // Vérifier si le certificat est valide
    public function isValid(): bool
    {
        return $this->status === 'active' &&
               ($this->valid_until === null || $this->valid_until >= now());
    }

    // Vérifier si expiré
    public function isExpired(): bool
    {
        return $this->valid_until && $this->valid_until < now();
    }
}
