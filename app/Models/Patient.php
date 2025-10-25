<?php

namespace App\Models;

use App\Enums\InsuranceType;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use HasFactory, softDeletes;

    protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'gender',
        'address',
        'comment',
        'city',
        'state',
        'country',
        'postal_code',
        'date_of_birth',
        'user_id',
        'primary_doctor_id',
        'primary_insurance_id',
        'relation',
        'email',
        'blood_type',
        'allergies',
        'profile_photo_path',
    ];

    protected $casts = [
        'insurance_type' => InsuranceType::class,
        'date_of_birth' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function appointments(): hasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function insurance(): belongsTo
    {
        return $this->belongsTo(Insurance::class);
    }

    public function treatments(): hasMany
    {
        return $this->hasMany(Treatment::class);
    }

    public function primaryDoctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'primary_doctor_id');
    }

    public function secondaryDoctors(): BelongsToMany
    {
        return $this->belongsToMany(Doctor::class, 'doctor_patient')->withTimestamps();
    }

    public function allDoctors()
    {
        $primary = $this->primaryDoctor;
        $secondaries = $this->secondaryDoctors->filter(function ($doc) {
            return $doc->id !== $this->primary_doctor_id;
        });

        return $primary ? $secondaries->prepend($primary) : $secondaries;
    }

    public function insurances(): BelongsToMany
    {
        return $this->belongsToMany(Insurance::class, 'patient_insurance')
            ->withPivot(['policy_number', 'start_date', 'end_date', 'is_primary'])
            ->withTimestamps();
    }

    public function primaryInsurance(): ?Insurance
    {
        return $this->insurances()->wherePivot('is_primary', true)->first();
    }

    public function doctors(): BelongsToMany
    {
        return $this->belongsToMany(Doctor::class)->withTimestamps();
    }

    public function getAgeAttribute(): ?int
    {
        return $this->date_of_birth->age ?? null;
    }

    /**
     * Get all documents for this patient
     */
    public function documents(): HasMany
    {
        return $this->hasMany(PatientDocument::class);
    }

    /**
     * Get all medical records
     */
    public function medicalRecords(): HasMany
    {
        return $this->hasMany(MedicalRecord::class);
    }

    /**
     * Get all prescriptions
     */
    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    /**
     * Get all medical certificates
     */
    public function medicalCertificates(): HasMany
    {
        return $this->hasMany(MedicalCertificate::class);
    }

    /**
     * Get all invoices
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    /**
     * Get all medical documents (scans, images, etc.)
     */
    public function medicalDocuments(): HasMany
    {
        return $this->hasMany(MedicalDocument::class);
    }

    /**
     * Get emergency contact relationship
     */
    public function emergencyContact(): BelongsTo
    {
        return $this->belongsTo(EmergencyContact::class, 'emergency_contact_id');
    }

    /**
     * Get family members
     */
    public function familyMembers(): HasMany
    {
        return $this->hasMany(FamilyMember::class);
    }

    /**
     * Get full name
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /**
     * Get profile photo URL
     */
    public function getProfilePhotoUrlAttribute(): ?string
    {
        return $this->profile_photo_path
            ? \Storage::url($this->profile_photo_path)
            : null;
    }

    #[Scope]
    public function patientWhereAgeBetween(Builder $query, ?int $minAge = null, ?int $maxAge = null): Builder
    {
        $today = Carbon::today();

        if ($minAge !== null) {
            $maxDate = $today->subYears($minAge);
            $query->where('date_of_birth', '<=', $maxDate->toDateString());
        }

        if ($maxAge !== null) {
            $minDate = $today->copy()->subYears($maxAge + 1)->addDay();
            $query->where('date_of_birth', '>=', $minDate->toDateString());
        }

        return $query;
    }
}
