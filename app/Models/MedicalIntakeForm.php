<?php

namespace App\Models;

use App\Enums\AlcoholConsumption;
use App\Enums\IntakeFormStatus;
use App\Enums\SmokingStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class MedicalIntakeForm extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id',
        'user_id',
        'appointment_id',
        'access_token',
        'token_expires_at',
        'is_completed',
        'first_name',
        'last_name',
        'date_of_birth',
        'gender',
        'email',
        'phone',
        'address',
        'city',
        'postal_code',
        'country',
        'blood_type',
        'allergies',
        'current_medications',
        'chronic_conditions',
        'medical_history',
        'surgical_history',
        'family_history',
        'chief_complaint',
        'symptoms',
        'symptoms_start_date',
        'smoking_status',
        'alcohol_consumption',
        'occupation',
        'emergency_contact_name',
        'emergency_contact_phone',
        'emergency_contact_relationship',
        'insurance_id',
        'insurance_policy_number',
        'status',
        'reviewed_by',
        'reviewed_at',
        'reviewer_notes',
        'gdpr_consent',
        'data_sharing_consent',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'symptoms_start_date' => 'date',
        'token_expires_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'is_completed' => 'boolean',
        'gdpr_consent' => 'boolean',
        'data_sharing_consent' => 'boolean',
        'medical_history' => 'array',
        'surgical_history' => 'array',
        'family_history' => 'array',
        'status' => IntakeFormStatus::class,
        'smoking_status' => SmokingStatus::class,
        'alcohol_consumption' => AlcoholConsumption::class,
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($form) {
            if (! $form->access_token) {
                $form->access_token = Str::random(64);
            }
            if (! $form->token_expires_at) {
                $form->token_expires_at = now()->addDays(7); // Token valide 7 jours
            }
        });
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function insurance(): BelongsTo
    {
        return $this->belongsTo(Insurance::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Check if the access token is still valid
     */
    public function isTokenValid(): bool
    {
        return $this->token_expires_at && $this->token_expires_at->isFuture();
    }

    /**
     * Generate public access URL for QR code
     */
    public function getPublicUrl(): string
    {
        return route('intake-form.show', ['token' => $this->access_token]);
    }

    /**
     * Mark form as completed
     */
    public function markAsCompleted(): void
    {
        $this->update([
            'is_completed' => true,
            'status' => IntakeFormStatus::Pending,
        ]);
    }

    /**
     * Approve form and optionally create patient account
     */
    public function approve(User $reviewer, bool $createPatient = true): ?Patient
    {
        $this->update([
            'status' => IntakeFormStatus::Approved,
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
        ]);

        if ($createPatient && ! $this->patient_id) {
            return $this->createPatientFromForm();
        }

        return $this->patient;
    }

    /**
     * Reject form with reason
     */
    public function reject(User $reviewer, string $reason): void
    {
        $this->update([
            'status' => IntakeFormStatus::Rejected,
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
            'reviewer_notes' => $reason,
        ]);
    }

    /**
     * Create patient and user account from form data
     */
    protected function createPatientFromForm(): Patient
    {
        // Créer le compte utilisateur si email fourni
        $user = null;
        if ($this->email) {
            $user = User::create([
                'name' => "{$this->first_name} {$this->last_name}",
                'email' => $this->email,
                'password' => bcrypt(Str::random(16)), // Mot de passe temporaire
                'email_verified_at' => null, // Devra vérifier son email
            ]);

            // Assigner le rôle patient
            $patientRole = Role::where('name', 'patient')->first();
            if ($patientRole) {
                $user->roles()->attach($patientRole->id);
            }
        }

        // Créer le dossier patient
        $patient = Patient::create([
            'user_id' => $user?->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'date_of_birth' => $this->date_of_birth,
            'gender' => $this->gender,
            'address' => $this->address,
            'city' => $this->city,
            'postal_code' => $this->postal_code,
            'country' => $this->country,
            'blood_type' => $this->blood_type,
            'allergies' => $this->allergies,
        ]);

        // Lier le formulaire au patient créé
        $this->update(['patient_id' => $patient->id]);

        return $patient;
    }

    /**
     * Get full name
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /**
     * Scope: Only pending forms
     */
    public function scopePending($query)
    {
        return $query->where('status', IntakeFormStatus::Pending);
    }

    /**
     * Scope: Only completed forms
     */
    public function scopeCompleted($query)
    {
        return $query->where('is_completed', true);
    }

    /**
     * Scope: Forms awaiting review
     */
    public function scopeAwaitingReview($query)
    {
        return $query->where('is_completed', true)
            ->where('status', IntakeFormStatus::Pending);
    }
}
