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

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function insurance(): BelongsTo
    {
        return $this->belongsTo(Insurance::class);
    }

    public function treatments(): HasMany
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
     * Alias for medicalCertificates() - used by AI services
     */
    public function certificates(): HasMany
    {
        return $this->medicalCertificates();
    }

    /**
     * Get all laboratory results
     */
    public function laboratoryResults(): HasMany
    {
        return $this->hasMany(LaboratoryResult::class);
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

    /**
     * Scope: Filter by age range
     * Usage: Patient::whereAgeBetween(18, 65)->get()
     */
    #[Scope]
    public function whereAgeBetween(Builder $query, ?int $minAge = null, ?int $maxAge = null): Builder
    {
        $today = Carbon::today();

        if ($minAge !== null) {
            $maxDate = $today->copy()->subYears($minAge);
            $query->where('date_of_birth', '<=', $maxDate->toDateString());
        }

        if ($maxAge !== null) {
            $minDate = $today->copy()->subYears($maxAge + 1)->addDay();
            $query->where('date_of_birth', '>=', $minDate->toDateString());
        }

        return $query;
    }

    /**
     * Scope: Active patients (not soft deleted)
     * Usage: Patient::active()->get()
     */
    #[Scope]
    public function active(Builder $query): Builder
    {
        return $query->whereNull('deleted_at');
    }

    /**
     * Scope: Inactive patients (soft deleted)
     * Usage: Patient::inactive()->get()
     */
    #[Scope]
    public function inactive(Builder $query): Builder
    {
        return $query->whereNotNull('deleted_at');
    }

    /**
     * Scope: Patients with insurance
     * Usage: Patient::hasInsurance()->get()
     */
    #[Scope]
    public function hasInsurance(Builder $query): Builder
    {
        return $query->whereHas('insurances');
    }

    /**
     * Scope: Recently created patients (last 7 days)
     * Usage: Patient::recentlyCreated()->get()
     */
    #[Scope]
    public function recentlyCreated(Builder $query): Builder
    {
        return $query->where('created_at', '>=', Carbon::now()->subDays(7));
    }

    /**
     * Scope: Filter by doctor
     * Usage: Patient::forDoctor(1)->get()
     */
    #[Scope]
    public function forDoctor(Builder $query, int $doctorId): Builder
    {
        return $query->where('primary_doctor_id', $doctorId);
    }

    /**
     * Scope: Patients without primary doctor
     * Usage: Patient::withoutPrimaryDoctor()->get()
     */
    #[Scope]
    public function withoutPrimaryDoctor(Builder $query): Builder
    {
        return $query->whereNull('primary_doctor_id');
    }

    /**
     * Scope: Full text search across patient fields
     * Usage: Patient::search('john doe')->get()
     */
    #[Scope]
    public function search(Builder $query, string $search): Builder
    {
        return $query->where(function (Builder $q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
                ->orWhere('last_name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhereHas('user', fn (Builder $subQ) => $subQ->where('email', 'like', "%{$search}%")
                );
        });
    }

    /**
     * Scope: Patients with upcoming appointments
     * Usage: Patient::withUpcomingAppointments()->get()
     */
    #[Scope]
    public function withUpcomingAppointments(Builder $query): Builder
    {
        return $query->whereHas('appointments', function (Builder $q) {
            $q->whereDate('appointment_date', '>=', Carbon::today())
                ->whereNotIn('status', ['cancelled', 'completed']);
        });
    }
}
