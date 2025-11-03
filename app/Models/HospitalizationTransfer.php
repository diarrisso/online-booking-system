<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HospitalizationTransfer extends Model
{
    use HasFactory;

    protected $fillable = [
        'hospitalization_id',
        'from_department_id',
        'to_department_id',
        'from_room_id',
        'to_room_id',
        'from_bed_id',
        'to_bed_id',
        'transfer_datetime',
        'reason',
        'authorized_by',
    ];

    protected $casts = [
        'transfer_datetime' => 'datetime',
    ];

    /**
     * Get the hospitalization for this transfer
     */
    public function hospitalization(): BelongsTo
    {
        return $this->belongsTo(Hospitalization::class);
    }

    /**
     * Get the source department
     */
    public function fromDepartment(): BelongsTo
    {
        return $this->belongsTo(HospitalDepartment::class, 'from_department_id');
    }

    /**
     * Get the destination department
     */
    public function toDepartment(): BelongsTo
    {
        return $this->belongsTo(HospitalDepartment::class, 'to_department_id');
    }

    /**
     * Get the source room
     */
    public function fromRoom(): BelongsTo
    {
        return $this->belongsTo(HospitalRoom::class, 'from_room_id');
    }

    /**
     * Get the destination room
     */
    public function toRoom(): BelongsTo
    {
        return $this->belongsTo(HospitalRoom::class, 'to_room_id');
    }

    /**
     * Get the source bed
     */
    public function fromBed(): BelongsTo
    {
        return $this->belongsTo(HospitalBed::class, 'from_bed_id');
    }

    /**
     * Get the destination bed
     */
    public function toBed(): BelongsTo
    {
        return $this->belongsTo(HospitalBed::class, 'to_bed_id');
    }

    /**
     * Get the user who authorized this transfer
     */
    public function authorizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'authorized_by');
    }

    /**
     * Scope: Today's transfers
     */
    public function scopeToday($query)
    {
        return $query->whereDate('transfer_datetime', now());
    }

    /**
     * Scope: Recent transfers
     */
    public function scopeRecent($query, int $days = 7)
    {
        return $query->where('transfer_datetime', '>=', now()->subDays($days));
    }

    /**
     * Check if this is a department change
     */
    public function isDepartmentChange(): bool
    {
        return $this->from_department_id !== $this->to_department_id;
    }

    /**
     * Check if this is just a room change within same department
     */
    public function isRoomChange(): bool
    {
        return $this->from_department_id === $this->to_department_id
            && $this->from_room_id !== $this->to_room_id;
    }

    /**
     * Check if this is just a bed change within same room
     */
    public function isBedChange(): bool
    {
        return $this->from_room_id === $this->to_room_id
            && $this->from_bed_id !== $this->to_bed_id;
    }

    /**
     * Get transfer type description
     */
    public function getTransferTypeAttribute(): string
    {
        if ($this->isDepartmentChange()) {
            return 'Transfert de service';
        }

        if ($this->isRoomChange()) {
            return 'Changement de chambre';
        }

        if ($this->isBedChange()) {
            return 'Changement de lit';
        }

        return 'Transfert';
    }

    /**
     * Get transfer summary
     */
    public function getSummaryAttribute(): string
    {
        $from = $this->fromRoom->full_name;
        $to = $this->toRoom->full_name;

        if ($this->from_bed_id && $this->to_bed_id) {
            $from .= " - Lit {$this->fromBed->bed_number}";
            $to .= " - Lit {$this->toBed->bed_number}";
        }

        return "De {$from} vers {$to}";
    }
}
