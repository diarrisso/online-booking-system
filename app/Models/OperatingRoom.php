<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OperatingRoom extends Model
{
    use HasFactory;

    protected $fillable = [
        'department_id',
        'room_number',
        'name',
        'room_type',
        'table_capacity',
        'has_anesthesia_machine',
        'has_monitoring_system',
        'has_ventilator',
        'has_defibrillator',
        'has_xray',
        'is_sterile',
        'status',
        'equipment',
        'hourly_rate',
    ];

    protected $casts = [
        'table_capacity' => 'integer',
        'has_anesthesia_machine' => 'boolean',
        'has_monitoring_system' => 'boolean',
        'has_ventilator' => 'boolean',
        'has_defibrillator' => 'boolean',
        'has_xray' => 'boolean',
        'is_sterile' => 'boolean',
        'hourly_rate' => 'decimal:2',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(HospitalDepartment::class, 'department_id');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(OperatingRoomSchedule::class);
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    public function scopeType($query, string $type)
    {
        return $query->where('room_type', $type);
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available' && $this->is_sterile;
    }

    public function getTodaySchedules()
    {
        return $this->schedules()->whereDate('scheduled_start', now())->get();
    }

    public function getRoomTypeLabelAttribute(): string
    {
        return match ($this->room_type) {
            'general_surgery' => 'Chirurgie générale',
            'cardiac_surgery' => 'Chirurgie cardiaque',
            'orthopedic' => 'Orthopédie',
            'neurosurgery' => 'Neurochirurgie',
            'gynecology' => 'Gynécologie',
            'ophthalmology' => 'Ophtalmologie',
            'emergency_surgery' => 'Chirurgie d\'urgence',
            'other' => 'Autre',
            default => ucfirst($this->room_type)
        };
    }
}
