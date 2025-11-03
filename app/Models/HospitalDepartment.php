<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HospitalDepartment extends Model
{
    use HasFactory;

    protected $fillable = [
        'building_id',
        'name',
        'code',
        'specialty',
        'floor_number',
        'total_beds',
        'head_doctor_id',
        'head_nurse_id',
        'is_active',
    ];

    protected $casts = [
        'floor_number' => 'integer',
        'total_beds' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Get the building this department belongs to
     */
    public function building(): BelongsTo
    {
        return $this->belongsTo(HospitalBuilding::class, 'building_id');
    }

    /**
     * Get the head doctor for this department
     */
    public function headDoctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'head_doctor_id');
    }

    /**
     * Get the head nurse for this department
     */
    public function headNurse(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'head_nurse_id');
    }

    /**
     * Get the rooms in this department
     */
    public function rooms(): HasMany
    {
        return $this->hasMany(HospitalRoom::class, 'department_id');
    }

    /**
     * Get the hospitalizations in this department
     */
    public function hospitalizations(): HasMany
    {
        return $this->hasMany(Hospitalization::class, 'department_id');
    }

    /**
     * Scope: Active departments only
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Filter by specialty
     */
    public function scopeSpecialty($query, string $specialty)
    {
        return $query->where('specialty', $specialty);
    }

    /**
     * Scope: Filter by floor
     */
    public function scopeFloor($query, int $floor)
    {
        return $query->where('floor_number', $floor);
    }

    /**
     * Get available beds count
     */
    public function getAvailableBedsCount(): int
    {
        return $this->rooms()->sum('available_beds');
    }

    /**
     * Get occupied beds count
     */
    public function getOccupiedBedsCount(): int
    {
        return $this->total_beds - $this->getAvailableBedsCount();
    }

    /**
     * Get current hospitalizations count
     */
    public function getCurrentHospitalizationsCount(): int
    {
        return $this->hospitalizations()
            ->whereIn('status', ['admitted', 'in_care'])
            ->count();
    }

    /**
     * Get occupancy rate percentage
     */
    public function getOccupancyRateAttribute(): float
    {
        if ($this->total_beds == 0) {
            return 0;
        }

        return round(($this->getOccupiedBedsCount() / $this->total_beds) * 100, 2);
    }

    /**
     * Check if department is at capacity
     */
    public function isAtCapacity(): bool
    {
        return $this->getAvailableBedsCount() == 0;
    }

    /**
     * Get available rooms (with at least one free bed)
     */
    public function getAvailableRooms()
    {
        return $this->rooms()
            ->where('status', 'available')
            ->where('available_beds', '>', 0)
            ->get();
    }
}
