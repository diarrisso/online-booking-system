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

    public function timeSlots(): hasMany
    {
        return $this->hasMany(TimeSlot::class);
    }

    public function appointments(): hasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function schedule(): hasMany
    {
        return $this->hasMany(DoctorSchedule::class);
    }

    public function leaves(): hasMany
    {
        return $this->hasMany(DoctorLeave::class);
    }

    public function patients(): BelongsToMany
    {
        return $this->belongsToMany(Patient::class, 'doctor_patient')->withTimestamps();
    }

    public function primaryPatients(): hasMany
    {
        return $this->hasMany(Patient::class, 'primary_doctor_id');
    }

    public function secondaryPatients(): belongsToMany
    {
        return $this->patients()->wherePivotNot('patient_id', function ($query) {
            $query->select('primary_doctor_id')->from('patients');
        });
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

    /**
     * Scope: Active doctors (not soft deleted)
     * Note: Currently returns all doctors since there's no is_active column
     */
    #[Scope]
    protected function active(Builder $query): void
    {
        // For now, just return all doctors that aren't soft deleted
        // When an is_active column is added to the doctors table, update this to:
        // $query->where('is_active', true);
    }
}
