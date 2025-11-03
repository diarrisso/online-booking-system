<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OperatingRoomSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'operating_room_id', 'patient_id', 'surgeon_id', 'anesthetist_id',
        'operation_type', 'procedure_description', 'scheduled_start', 'scheduled_end',
        'actual_start', 'actual_end', 'estimated_duration_minutes', 'actual_duration_minutes',
        'priority', 'status', 'pre_operative_notes', 'post_operative_notes',
        'team_members', 'complications', 'cost',
    ];

    protected $casts = [
        'scheduled_start' => 'datetime',
        'scheduled_end' => 'datetime',
        'actual_start' => 'datetime',
        'actual_end' => 'datetime',
        'estimated_duration_minutes' => 'integer',
        'actual_duration_minutes' => 'integer',
        'team_members' => 'array',
        'complications' => 'array',
        'cost' => 'decimal:2',
    ];

    public function operatingRoom(): BelongsTo
    {
        return $this->belongsTo(OperatingRoom::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function surgeon(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'surgeon_id');
    }

    public function anesthetist(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'anesthetist_id');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('scheduled_start', now());
    }

    public function scopeUpcoming($query)
    {
        return $query->where('scheduled_start', '>', now());
    }

    public function scopeEmergency($query)
    {
        return $query->where('priority', 'emergency');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function start(): bool
    {
        $this->status = 'in_progress';
        $this->actual_start = now();

        return $this->save();
    }

    public function complete(): bool
    {
        $this->status = 'completed';
        $this->actual_end = now();
        $this->actual_duration_minutes = $this->actual_start->diffInMinutes($this->actual_end);

        return $this->save();
    }
}
