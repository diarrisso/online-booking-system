<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HospitalBuilding extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'description',
        'floors_count',
        'building_type',
        'is_active',
    ];

    protected $casts = [
        'floors_count' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Get the departments in this building
     */
    public function departments(): HasMany
    {
        return $this->hasMany(HospitalDepartment::class, 'building_id');
    }

    /**
     * Scope: Active buildings only
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Filter by building type
     */
    public function scopeType($query, string $type)
    {
        return $query->where('building_type', $type);
    }

    /**
     * Get total bed capacity for this building
     */
    public function getTotalBedsAttribute(): int
    {
        return $this->departments()->sum('total_beds');
    }

    /**
     * Get available beds count
     */
    public function getAvailableBedsCount(): int
    {
        return HospitalRoom::whereHas('department', function ($query) {
            $query->where('building_id', $this->id);
        })->sum('available_beds');
    }

    /**
     * Get occupied beds count
     */
    public function getOccupiedBedsCount(): int
    {
        return $this->getTotalBedsAttribute() - $this->getAvailableBedsCount();
    }

    /**
     * Get occupancy rate percentage
     */
    public function getOccupancyRateAttribute(): float
    {
        $total = $this->getTotalBedsAttribute();

        if ($total == 0) {
            return 0;
        }

        return round(($this->getOccupiedBedsCount() / $total) * 100, 2);
    }
}
