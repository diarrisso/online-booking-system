<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Crypt;

class MedicalRecord extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id',
        'appointment_id',
        'doctor_id',
        'consultation_type',
        'chief_complaint',
        'history_of_present_illness',
        'physical_examination',
        'temperature',
        'blood_pressure',
        'heart_rate',
        'respiratory_rate',
        'weight',
        'height',
        'bmi',
        'oxygen_saturation',
        'diagnosis',
        'icd_code',
        'differential_diagnosis',
        'treatment_plan',
        'medications_prescribed',
        'lab_tests_ordered',
        'imaging_ordered',
        'follow_up_instructions',
        'next_appointment_date',
        'private_notes',
        'attachments',
        'patient_consent_given',
        'patient_consent_date',
        'is_encrypted',
        'encryption_key_version',
        'created_by',
        'updated_by',
        'last_accessed_at',
        'last_accessed_by',
    ];

    protected $casts = [
        'attachments' => 'array',
        'patient_consent_given' => 'boolean',
        'is_encrypted' => 'boolean',
        'patient_consent_date' => 'datetime',
        'next_appointment_date' => 'date',
        'last_accessed_at' => 'datetime',
        'weight' => 'decimal:2',
        'height' => 'decimal:2',
        'bmi' => 'decimal:2',
        'heart_rate' => 'integer',
        'respiratory_rate' => 'integer',
        'oxygen_saturation' => 'integer',
    ];

    // Champs sensibles à chiffrer (RGPD)
    protected $encrypted = [
        'chief_complaint',
        'history_of_present_illness',
        'physical_examination',
        'diagnosis',
        'differential_diagnosis',
        'treatment_plan',
        'medications_prescribed',
        'lab_tests_ordered',
        'imaging_ordered',
        'follow_up_instructions',
        'private_notes',
    ];

    // Auto-encrypt/decrypt sensitive data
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
                // Si le déchiffrement échoue, retourner la valeur brute
                return $value;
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

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function lastAccessedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'last_accessed_by');
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(MedicalCertificate::class);
    }

    // Calculer automatiquement l'IMC
    public static function boot()
    {
        parent::boot();

        static::saving(function ($record) {
            if ($record->weight && $record->height) {
                $heightInMeters = $record->height / 100;
                $record->bmi = round($record->weight / ($heightInMeters * $heightInMeters), 2);
            }
        });

        // Log l'accès au dossier médical (audit trail)
        static::retrieved(function ($record) {
            $record->update([
                'last_accessed_at' => now(),
                'last_accessed_by' => auth()->id(),
            ]);
        });
    }

    // ============================================================================
    // SCOPES - Spatie Query Builder Support
    // ============================================================================

    /**
     * Filter medical records for a specific patient
     */
    #[Scope]
    public function forPatient(Builder $query, int $patientId): Builder
    {
        return $query->where('patient_id', $patientId);
    }

    /**
     * Filter medical records for a specific doctor
     */
    #[Scope]
    public function forDoctor(Builder $query, int $doctorId): Builder
    {
        return $query->where('doctor_id', $doctorId);
    }

    /**
     * Search medical records by patient name or diagnosis
     */
    #[Scope]
    public function search(Builder $query, string $search): Builder
    {
        return $query->where(function ($q) use ($search) {
            $q->whereHas('patient.user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })
                ->orWhere('diagnosis', 'like', "%{$search}%")
                ->orWhere('chief_complaint', 'like', "%{$search}%");
        });
    }

    /**
     * Filter medical records created this month
     */
    #[Scope]
    public function thisMonth(Builder $query): Builder
    {
        return $query->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year);
    }

    /**
     * Filter medical records created this week
     */
    #[Scope]
    public function thisWeek(Builder $query): Builder
    {
        return $query->whereBetween('created_at', [
            now()->startOfWeek(),
            now()->endOfWeek(),
        ]);
    }

    /**
     * Filter medical records created today
     */
    #[Scope]
    public function today(Builder $query): Builder
    {
        return $query->whereDate('created_at', today());
    }

    /**
     * Filter medical records with diagnosis
     */
    #[Scope]
    public function withDiagnosis(Builder $query): Builder
    {
        return $query->whereNotNull('diagnosis');
    }

    /**
     * Filter medical records by consultation type
     */
    #[Scope]
    public function byConsultationType(Builder $query, string $type): Builder
    {
        return $query->where('consultation_type', $type);
    }

    /**
     * Filter medical records created between dates
     */
    #[Scope]
    public function createdBetween(Builder $query, string $startDate, string $endDate): Builder
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    /**
     * Filter medical records with vital signs recorded
     */
    #[Scope]
    public function withVitals(Builder $query): Builder
    {
        return $query->where(function ($q) {
            $q->whereNotNull('blood_pressure')
                ->orWhereNotNull('heart_rate')
                ->orWhereNotNull('temperature');
        });
    }

    /**
     * Filter medical records requiring follow-up
     */
    #[Scope]
    public function requiresFollowUp(Builder $query): Builder
    {
        return $query->whereNotNull('next_appointment_date')
            ->where('next_appointment_date', '>=', today());
    }

    /**
     * Filter medical records with patient consent
     */
    #[Scope]
    public function withConsent(Builder $query): Builder
    {
        return $query->where('patient_consent_given', true);
    }

    /**
     * Filter medical records by ICD code
     */
    #[Scope]
    public function byIcdCode(Builder $query, string $code): Builder
    {
        return $query->where('icd_code', 'like', "%{$code}%");
    }

    /**
     * Filter recent medical records (last 30 days)
     */
    #[Scope]
    public function recent(Builder $query): Builder
    {
        return $query->where('created_at', '>=', now()->subDays(30));
    }
}
