<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DoctorSchedule extends Model
{
    protected $fillable = [
        'doctor_id',
        'use_clinic_hours',
        'slot_duration',
        'buffer_time',
        'is_active',
    ];

    protected $casts = [
        'use_clinic_hours' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Get the doctor that owns this schedule
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    /**
     * Get the working hours for this schedule
     */
    public function workingHours(): HasMany
    {
        return $this->hasMany(DoctorWorkingHour::class);
    }

    /**
     * Get active schedule for a doctor
     */
    public static function getActiveForDoctor(int $doctorId): ?self
    {
        return self::query()
            ->where('doctor_id', $doctorId)
            ->where('is_active', true)
            ->with('workingHours')
            ->first();
    }

    /**
     * Get the slot duration (doctor's or clinic's default)
     */
    public function getEffectiveSlotDuration(): int
    {
        return $this->slot_duration ?? ClinicSetting::getSetting('default_slot_duration', 30);
    }

    /**
     * Get the buffer time (doctor's or clinic's default)
     */
    public function getEffectiveBufferTime(): int
    {
        return $this->buffer_time ?? ClinicSetting::getSetting('buffer_time', 5);
    }

    /**
     * Check if this schedule uses clinic hours
     */
    public function usesClinicHours(): bool
    {
        return $this->use_clinic_hours;
    }
}
