<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HospitalBed extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id',
        'bed_number',
        'bed_type',
        'status',
        'has_call_button',
        'has_bedside_monitor',
    ];

    protected $casts = [
        'has_call_button' => 'boolean',
        'has_bedside_monitor' => 'boolean',
    ];

    /**
     * Get the room this bed belongs to
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(HospitalRoom::class, 'room_id');
    }

    /**
     * Get current hospitalizations using this bed
     */
    public function hospitalizations(): HasMany
    {
        return $this->hasMany(Hospitalization::class, 'bed_id');
    }

    /**
     * Get current active hospitalization
     */
    public function currentHospitalization()
    {
        return $this->hospitalizations()
            ->whereIn('status', ['admitted', 'in_care'])
            ->first();
    }

    /**
     * Scope: Available beds
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    /**
     * Scope: Occupied beds
     */
    public function scopeOccupied($query)
    {
        return $query->where('status', 'occupied');
    }

    /**
     * Scope: Filter by bed type
     */
    public function scopeType($query, string $type)
    {
        return $query->where('bed_type', $type);
    }

    /**
     * Scope: Filter by status
     */
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Check if bed is available
     */
    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    /**
     * Check if bed is occupied
     */
    public function isOccupied(): bool
    {
        return $this->status === 'occupied';
    }

    /**
     * Occupy the bed
     */
    public function occupy(): bool
    {
        if ($this->status !== 'available') {
            return false;
        }

        $this->status = 'occupied';

        return $this->save();
    }

    /**
     * Free the bed
     */
    public function free(): bool
    {
        if ($this->status !== 'occupied') {
            return false;
        }

        $this->status = 'available';

        return $this->save();
    }

    /**
     * Reserve the bed
     */
    public function reserve(): bool
    {
        if ($this->status !== 'available') {
            return false;
        }

        $this->status = 'reserved';

        return $this->save();
    }

    /**
     * Block the bed (maintenance)
     */
    public function block(): bool
    {
        $this->status = 'blocked';

        return $this->save();
    }

    /**
     * Unblock the bed
     */
    public function unblock(): bool
    {
        if ($this->status !== 'blocked') {
            return false;
        }

        $this->status = 'available';

        return $this->save();
    }

    /**
     * Get full bed identifier (room + bed)
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->room->full_name} - Lit {$this->bed_number}";
    }

    /**
     * Get current patient name if occupied
     */
    public function getCurrentPatientName(): ?string
    {
        $hospitalization = $this->currentHospitalization();

        return $hospitalization ? $hospitalization->patient->full_name : null;
    }
}
