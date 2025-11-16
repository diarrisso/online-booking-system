<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Doctor extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'full_name',
        'specialty',
        'specialization_id',
        'email',
        'phone',
        'address',
        'city',
        'state',
        'country',
        'postal_code',
        'first_name',
        'last_name',
        'license_number',
        'bio',
        'consultation_fee',
        'profile_photo_path',
    ];

    protected $appends = [
        'profile_photo_url',
        'display_name',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function specialization(): BelongsTo
    {
        return $this->belongsTo(Specialization::class);
    }

    public function timeSlots(): HasMany
    {
        return $this->hasMany(TimeSlot::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function schedule(): HasMany
    {
        return $this->hasMany(DoctorSchedule::class);
    }

    public function leaves(): HasMany
    {
        return $this->hasMany(DoctorLeave::class);
    }

    public function patients(): BelongsToMany
    {
        return $this->belongsToMany(Patient::class, 'doctor_patient')->withTimestamps();
    }

    public function primaryPatients(): HasMany
    {
        return $this->hasMany(Patient::class, 'primary_doctor_id');
    }

    public function secondaryPatients(): BelongsToMany
    {
        return $this->patients()->wherePivotNot('patient_id', function ($query) {
            $query->select('primary_doctor_id')->from('patients');
        });
    }

    /**
     * Get all medical records created by this doctor
     */
    public function medicalRecords(): HasMany
    {
        return $this->hasMany(MedicalRecord::class);
    }

    /**
     * Get all prescriptions created by this doctor
     */
    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    /**
     * Get all medical certificates issued by this doctor
     */
    public function medicalCertificates(): HasMany
    {
        return $this->hasMany(MedicalCertificate::class);
    }

    /**
     * Get all invoices created by this doctor
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'created_by');
    }

    /**
     * Get all consultations performed by this doctor
     */
    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class);
    }

    /**
     * Get all waiting room entries for this doctor
     */
    public function waitingRoomEntries(): HasMany
    {
        return $this->hasMany(WaitingRoom::class);
    }

    public function allPatients()
    {
        return $this->generalePatients->merge($this->OthersPatients);
    }

    /**
     * Get the doctor's profile photo URL
     */
    public function getProfilePhotoUrlAttribute(): ?string
    {
        if ($this->profile_photo_path) {
            return asset('storage/'.$this->profile_photo_path);
        }

        // Generate avatar from name
        $name = $this->display_name ?? 'Doctor';

        return 'https://ui-avatars.com/api/?name='.urlencode($name).'&color=7F9CF5&background=EBF4FF';
    }

    /**
     * Get the doctor's display name
     * Prioritizes first_name + last_name, fallbacks to full_name, then user.name
     */
    public function getDisplayNameAttribute(): string
    {
        // Priority 1: first_name + last_name
        if ($this->first_name || $this->last_name) {
            return trim(($this->first_name ?? '').' '.($this->last_name ?? ''));
        }

        // Priority 2: full_name
        if ($this->full_name) {
            return $this->full_name;
        }

        // Priority 3: user.name
        if ($this->user && $this->user->name) {
            return $this->user->name;
        }

        // Fallback
        return 'Médecin Inconnu';
    }

    /**
     * Get first name from various sources
     */
    public function getFirstNameAttribute($value): ?string
    {
        // If first_name is set, return it
        if ($value) {
            return $value;
        }

        // Try to extract from full_name
        if ($this->attributes['full_name'] ?? null) {
            $parts = explode(' ', $this->attributes['full_name']);

            return $parts[0] ?? null;
        }

        // Try to extract from user name
        if ($this->user && $this->user->name) {
            $parts = explode(' ', $this->user->name);

            return $parts[0] ?? null;
        }

        return null;
    }

    /**
     * Get last name from various sources
     */
    public function getLastNameAttribute($value): ?string
    {
        // If last_name is set, return it
        if ($value) {
            return $value;
        }

        // Try to extract from full_name
        if ($this->attributes['full_name'] ?? null) {
            $parts = explode(' ', $this->attributes['full_name']);
            array_shift($parts); // Remove first name

            return implode(' ', $parts) ?: null;
        }

        // Try to extract from user name
        if ($this->user && $this->user->name) {
            $parts = explode(' ', $this->user->name);
            array_shift($parts); // Remove first name

            return implode(' ', $parts) ?: null;
        }

        return null;
    }

    // ============================================================================
    // SCOPES - Spatie Query Builder Support
    // ============================================================================

    /**
     * Filter active doctors (not soft deleted and has valid user)
     */
    #[Scope]
    public function active(Builder $query): Builder
    {
        return $query->whereHas('user');
    }

    /**
     * Filter inactive doctors (soft deleted or no user)
     */
    #[Scope]
    public function inactive(Builder $query): Builder
    {
        return $query->whereDoesntHave('user')
            ->orWhereNotNull('deleted_at');
    }

    /**
     * Filter doctors by specialization
     */
    #[Scope]
    public function bySpecialization(Builder $query, int $specializationId): Builder
    {
        return $query->where('specialization_id', $specializationId);
    }

    /**
     * Search doctors by name, phone, or email
     */
    #[Scope]
    public function search(Builder $query, string $search): Builder
    {
        return $query->where(function ($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
                ->orWhere('last_name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhereHas('user', function ($q) use ($search) {
                    $q->where('email', 'like', "%{$search}%");
                });
        });
    }

    /**
     * Filter doctors with upcoming appointments
     */
    #[Scope]
    public function withUpcomingAppointments(Builder $query): Builder
    {
        return $query->whereHas('appointments', function ($q) {
            $q->where('appointment_date', '>=', now());
        });
    }

    /**
     * Filter doctors without upcoming appointments
     */
    #[Scope]
    public function withoutUpcomingAppointments(Builder $query): Builder
    {
        return $query->whereDoesntHave('appointments', function ($q) {
            $q->where('appointment_date', '>=', now());
        });
    }

    /**
     * Filter doctors with available time slots
     */
    #[Scope]
    public function withAvailableSlots(Builder $query): Builder
    {
        return $query->whereHas('timeSlots', function ($q) {
            $q->where('is_available', true)
                ->where('date', '>=', now()->format('Y-m-d'));
        });
    }

    /**
     * Filter doctors by consultation fee range
     */
    #[Scope]
    public function byFeeRange(Builder $query, float $min, ?float $max = null): Builder
    {
        $query->where('consultation_fee', '>=', $min);

        if ($max !== null) {
            $query->where('consultation_fee', '<=', $max);
        }

        return $query;
    }

    /**
     * Filter doctors created this month
     */
    #[Scope]
    public function thisMonth(Builder $query): Builder
    {
        return $query->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year);
    }

    /**
     * Filter doctors with license number
     */
    #[Scope]
    public function licensed(Builder $query): Builder
    {
        return $query->whereNotNull('license_number');
    }
}
