<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeliveryRoom extends Model
{
    use HasFactory;

    protected $fillable = [
        'department_id', 'room_number', 'name', 'room_type',
        'has_fetal_monitor', 'has_epidural_equipment', 'has_emergency_equipment',
        'has_neonatal_resuscitation', 'has_bathtub', 'status', 'equipment', 'base_rate',
    ];

    protected $casts = [
        'has_fetal_monitor' => 'boolean',
        'has_epidural_equipment' => 'boolean',
        'has_emergency_equipment' => 'boolean',
        'has_neonatal_resuscitation' => 'boolean',
        'has_bathtub' => 'boolean',
        'base_rate' => 'decimal:2',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(HospitalDepartment::class, 'department_id');
    }

    public function deliveries(): HasMany
    {
        return $this->hasMany(Delivery::class);
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    public function getRoomTypeLabelAttribute(): string
    {
        return match ($this->room_type) {
            'natural_birth' => 'Accouchement naturel',
            'cesarean' => 'Césarienne',
            'high_risk' => 'Grossesse à risque',
            'water_birth' => 'Accouchement aquatique',
            default => ucfirst($this->room_type)
        };
    }
}
