<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HospitalRoom extends Model
{
    use HasFactory;

    protected $fillable = [
        'department_id',
        'room_number',
        'room_type',
        'bed_capacity',
        'available_beds',
        'has_bathroom',
        'has_oxygen',
        'has_monitoring',
        'daily_rate',
        'status',
        'equipment',
    ];

    protected $casts = [
        'bed_capacity' => 'integer',
        'available_beds' => 'integer',
        'has_bathroom' => 'boolean',
        'has_oxygen' => 'boolean',
        'has_monitoring' => 'boolean',
        'daily_rate' => 'decimal:2',
    ];

    /**
     * Get the department this room belongs to
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(HospitalDepartment::class, 'department_id');
    }

    /**
     * Get the beds in this room
     */
    public function beds(): HasMany
    {
        return $this->hasMany(HospitalBed::class, 'room_id');
    }

    /**
     * Get current hospitalizations in this room
     */
    public function hospitalizations(): HasMany
    {
        return $this->hasMany(Hospitalization::class, 'room_id');
    }

    /**
     * Get the current active hospitalization in this room
     */
    public function currentHospitalization(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Hospitalization::class, 'room_id')
            ->whereIn('status', ['admitted', 'in_care'])
            ->latest('admission_datetime');
    }

    /**
     * Get the inventory items for this room
     */
    public function inventory(): HasMany
    {
        return $this->hasMany(RoomInventory::class, 'room_id');
    }

    /**
     * Get the cleaning logs for this room
     */
    public function cleaningLogs(): HasMany
    {
        return $this->hasMany(RoomCleaningLog::class, 'room_id');
    }

    /**
     * Scope: Available rooms
     */
    #[Scope]
    protected function available(Builder $query): void
    {
        $query->where('status', 'available')
            ->where('available_beds', '>', 0);
    }

    /**
     * Scope: Occupied rooms
     */
    #[Scope]
    protected function occupied(Builder $query): void
    {
        $query->where('status', 'occupied');
    }

    /**
     * Scope: Filter by room type
     */
    #[Scope]
    protected function type(Builder $query, string $type): void
    {
        $query->where('room_type', $type);
    }

    /**
     * Scope: Filter by status
     */
    #[Scope]
    protected function status(Builder $query, string $status): void
    {
        $query->where('status', $status);
    }

    /**
     * Scope: Rooms requiring cleaning
     */
    #[Scope]
    protected function requiresCleaning(Builder $query): void
    {
        $query->where('status', 'cleaning');
    }

    /**
     * Scope: VIP rooms
     */
    #[Scope]
    protected function vip(Builder $query): void
    {
        $query->where('room_type', 'vip');
    }

    /**
     * Check if room is fully occupied
     */
    public function isFullyOccupied(): bool
    {
        return $this->available_beds == 0;
    }

    /**
     * Check if room has available beds
     */
    public function hasAvailableBeds(): bool
    {
        return $this->available_beds > 0 && $this->status === 'available';
    }

    /**
     * Occupy a bed
     */
    public function occupyBed(): bool
    {
        if ($this->available_beds <= 0) {
            return false;
        }

        $this->available_beds--;

        if ($this->available_beds == 0) {
            $this->status = 'occupied';
        }

        return $this->save();
    }

    /**
     * Free a bed
     */
    public function freeBed(): bool
    {
        if ($this->available_beds >= $this->bed_capacity) {
            return false;
        }

        $this->available_beds++;

        if ($this->available_beds > 0 && $this->status === 'occupied') {
            $this->status = 'available';
        }

        return $this->save();
    }

    /**
     * Mark room for cleaning
     */
    public function markForCleaning(): bool
    {
        $this->status = 'cleaning';

        return $this->save();
    }

    /**
     * Mark room as available after cleaning
     */
    public function markAsAvailable(): bool
    {
        $this->status = 'available';

        return $this->save();
    }

    /**
     * Get occupancy rate percentage
     */
    public function getOccupancyRateAttribute(): float
    {
        if ($this->bed_capacity == 0) {
            return 0;
        }

        $occupied = $this->bed_capacity - $this->available_beds;

        return round(($occupied / $this->bed_capacity) * 100, 2);
    }

    /**
     * Get full room identifier (department + room number)
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->department->code}-{$this->room_number}";
    }

    /**
     * Get last cleaning date
     */
    public function getLastCleaningDate(): ?\Carbon\Carbon
    {
        $lastLog = $this->cleaningLogs()
            ->where('checklist_completed', true)
            ->latest('end_datetime')
            ->first();

        return $lastLog ? $lastLog->end_datetime : null;
    }

    /**
     * Check if room needs cleaning (no cleaning in last 24 hours)
     */
    public function needsCleaning(): bool
    {
        $lastCleaning = $this->getLastCleaningDate();

        if (! $lastCleaning) {
            return true;
        }

        return $lastCleaning->addHours(24) < now();
    }
}
