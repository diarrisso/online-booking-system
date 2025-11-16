<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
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
                $prescription->prescription_number = 'ORD-'.strtoupper(Str::random(10));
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

    // ============================================================================
    // SCOPES - Spatie Query Builder Support
    // ============================================================================

    /**
     * Filter active prescriptions
     */
    #[Scope]
    public function active(Builder $query): Builder
    {
        return $query->where('status', 'active')
            ->where('valid_until', '>=', now());
    }

    /**
     * Filter expired prescriptions
     */
    #[Scope]
    public function expired(Builder $query): Builder
    {
        return $query->where('valid_until', '<', now());
    }

    /**
     * Filter dispensed prescriptions
     */
    #[Scope]
    public function dispensed(Builder $query): Builder
    {
        return $query->where('status', 'dispensed');
    }

    /**
     * Filter cancelled prescriptions
     */
    #[Scope]
    public function cancelled(Builder $query): Builder
    {
        return $query->where('status', 'cancelled');
    }

    /**
     * Filter prescriptions by status
     */
    #[Scope]
    public function status(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    /**
     * Filter prescriptions for a specific patient
     */
    #[Scope]
    public function forPatient(Builder $query, int $patientId): Builder
    {
        return $query->where('patient_id', $patientId);
    }

    /**
     * Filter prescriptions for a specific doctor
     */
    #[Scope]
    public function forDoctor(Builder $query, int $doctorId): Builder
    {
        return $query->where('doctor_id', $doctorId);
    }

    /**
     * Search prescriptions by prescription number or patient name
     */
    #[Scope]
    public function search(Builder $query, string $search): Builder
    {
        return $query->where(function ($q) use ($search) {
            $q->where('prescription_number', 'like', "%{$search}%")
                ->orWhereHas('patient.user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
        });
    }

    /**
     * Filter renewable prescriptions
     */
    #[Scope]
    public function renewable(Builder $query): Builder
    {
        return $query->where('is_renewable', true);
    }

    /**
     * Filter narcotic/controlled substance prescriptions
     */
    #[Scope]
    public function narcotic(Builder $query): Builder
    {
        return $query->where('is_narcotic', true);
    }

    /**
     * Filter prescriptions expiring soon (within 7 days)
     */
    #[Scope]
    public function expiringSoon(Builder $query): Builder
    {
        return $query->where('status', 'active')
            ->whereBetween('valid_until', [now(), now()->addDays(7)]);
    }

    /**
     * Filter prescriptions created this month
     */
    #[Scope]
    public function thisMonth(Builder $query): Builder
    {
        return $query->whereMonth('prescription_date', now()->month)
            ->whereYear('prescription_date', now()->year);
    }

    /**
     * Filter prescriptions by type (initial, renewal, emergency)
     */
    #[Scope]
    public function byType(Builder $query, string $type): Builder
    {
        return $query->where('prescription_type', $type);
    }

    /**
     * Filter prescriptions valid on a specific date
     */
    #[Scope]
    public function validOn(Builder $query, string $date): Builder
    {
        return $query->where('prescription_date', '<=', $date)
            ->where('valid_until', '>=', $date)
            ->where('status', 'active');
    }

    /**
     * Filter prescriptions created between dates
     */
    #[Scope]
    public function createdBetween(Builder $query, string $startDate, string $endDate): Builder
    {
        return $query->whereBetween('prescription_date', [$startDate, $endDate]);
    }

    /**
     * Filter prescriptions requiring ID verification
     */
    #[Scope]
    public function requiresIdVerification(Builder $query): Builder
    {
        return $query->where('requires_id_verification', true);
    }

    /**
     * Filter prescriptions with renewals
     */
    #[Scope]
    public function hasRenewals(Builder $query): Builder
    {
        return $query->where('renewal_count', '>', 0);
    }

    /**
     * Filter recent prescriptions (last 30 days)
     */
    #[Scope]
    public function recent(Builder $query): Builder
    {
        return $query->where('prescription_date', '>=', now()->subDays(30));
    }
}
