<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmergencyRoom extends Model
{
    use HasFactory;

    protected $fillable = [
        'department_id', 'room_number', 'name', 'room_type', 'bed_capacity',
        'has_trauma_equipment', 'has_ventilator', 'has_defibrillator', 'has_crash_cart',
        'status', 'equipment',
    ];

    protected $casts = [
        'bed_capacity' => 'integer',
        'has_trauma_equipment' => 'boolean',
        'has_ventilator' => 'boolean',
        'has_defibrillator' => 'boolean',
        'has_crash_cart' => 'boolean',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(HospitalDepartment::class, 'department_id');
    }

    public function admissions(): HasMany
    {
        return $this->hasMany(EmergencyAdmission::class);
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    public function getCurrentAdmissionsCount(): int
    {
        return $this->admissions()->whereIn('status', ['waiting', 'triage', 'in_treatment'])->count();
    }
}
