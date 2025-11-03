<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoomCleaningLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id',
        'staff_id',
        'cleaning_type',
        'start_datetime',
        'end_datetime',
        'duration_minutes',
        'checklist_completed',
        'checklist_items',
        'notes',
        'quality_check',
        'checked_by',
    ];

    protected $casts = [
        'start_datetime' => 'datetime',
        'end_datetime' => 'datetime',
        'duration_minutes' => 'integer',
        'checklist_completed' => 'boolean',
        'checklist_items' => 'array',
    ];

    /**
     * Get the room for this cleaning log
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(HospitalRoom::class, 'room_id');
    }

    /**
     * Get the staff member who performed the cleaning
     */
    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'staff_id');
    }

    /**
     * Get the staff member who checked the quality
     */
    public function checker(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'checked_by');
    }

    /**
     * Scope: Today's cleaning logs
     */
    public function scopeToday($query)
    {
        return $query->whereDate('start_datetime', now());
    }

    /**
     * Scope: This week's cleaning logs
     */
    public function scopeThisWeek($query)
    {
        return $query->whereBetween('start_datetime', [
            now()->startOfWeek(),
            now()->endOfWeek(),
        ]);
    }

    /**
     * Scope: Filter by cleaning type
     */
    public function scopeType($query, string $type)
    {
        return $query->where('cleaning_type', $type);
    }

    /**
     * Scope: Routine cleaning
     */
    public function scopeRoutine($query)
    {
        return $query->where('cleaning_type', 'routine');
    }

    /**
     * Scope: Deep cleaning
     */
    public function scopeDeepClean($query)
    {
        return $query->where('cleaning_type', 'deep_clean');
    }

    /**
     * Scope: Discharge cleaning
     */
    public function scopeDischarge($query)
    {
        return $query->where('cleaning_type', 'discharge');
    }

    /**
     * Scope: Completed cleanings
     */
    public function scopeCompleted($query)
    {
        return $query->where('checklist_completed', true);
    }

    /**
     * Scope: Pending quality check
     */
    public function scopePendingQualityCheck($query)
    {
        return $query->where('checklist_completed', true)
            ->where('quality_check', 'pending');
    }

    /**
     * Scope: Failed quality checks
     */
    public function scopeFailedQualityCheck($query)
    {
        return $query->where('quality_check', 'failed');
    }

    /**
     * Start cleaning session
     */
    public function start(): bool
    {
        $this->start_datetime = now();

        return $this->save();
    }

    /**
     * Complete cleaning session
     */
    public function complete(?array $checklistItems = null): bool
    {
        $this->end_datetime = now();
        $this->duration_minutes = $this->calculateDuration();
        $this->checklist_completed = true;

        if ($checklistItems) {
            $this->checklist_items = $checklistItems;
        }

        $this->quality_check = 'pending';

        return $this->save();
    }

    /**
     * Calculate duration in minutes
     */
    public function calculateDuration(): int
    {
        if (! $this->start_datetime || ! $this->end_datetime) {
            return 0;
        }

        return $this->start_datetime->diffInMinutes($this->end_datetime);
    }

    /**
     * Approve quality check
     */
    public function approveQuality(Staff $checker): bool
    {
        $this->quality_check = 'passed';
        $this->checked_by = $checker->id;

        return $this->save();
    }

    /**
     * Fail quality check
     */
    public function failQuality(Staff $checker, string $notes): bool
    {
        $this->quality_check = 'failed';
        $this->checked_by = $checker->id;
        $this->notes = $notes;

        return $this->save();
    }

    /**
     * Check if cleaning is in progress
     */
    public function isInProgress(): bool
    {
        return $this->start_datetime !== null && $this->end_datetime === null;
    }

    /**
     * Check if cleaning is completed
     */
    public function isCompleted(): bool
    {
        return $this->checklist_completed && $this->end_datetime !== null;
    }

    /**
     * Check if quality check passed
     */
    public function passedQualityCheck(): bool
    {
        return $this->quality_check === 'passed';
    }

    /**
     * Get cleaning type label in French
     */
    public function getCleaningTypeLabelAttribute(): string
    {
        return match ($this->cleaning_type) {
            'routine' => 'Nettoyage de routine',
            'deep_clean' => 'Nettoyage complet',
            'discharge' => 'Après sortie patient',
            'isolation' => 'Nettoyage isolement',
            'maintenance' => 'Maintenance',
            default => ucfirst($this->cleaning_type)
        };
    }

    /**
     * Get quality check status label
     */
    public function getQualityCheckLabelAttribute(): string
    {
        return match ($this->quality_check) {
            'passed' => 'Validé',
            'failed' => 'Non conforme',
            'pending' => 'En attente',
            default => 'Non vérifié'
        };
    }

    /**
     * Get quality check color for UI
     */
    public function getQualityCheckColorAttribute(): string
    {
        return match ($this->quality_check) {
            'passed' => 'success',
            'failed' => 'danger',
            'pending' => 'warning',
            default => 'secondary'
        };
    }

    /**
     * Get formatted duration
     */
    public function getFormattedDurationAttribute(): string
    {
        if (! $this->duration_minutes) {
            return '0 min';
        }

        $hours = floor($this->duration_minutes / 60);
        $minutes = $this->duration_minutes % 60;

        if ($hours > 0) {
            return "{$hours}h {$minutes}min";
        }

        return "{$minutes}min";
    }

    /**
     * Get checklist completion percentage
     */
    public function getChecklistCompletionPercentageAttribute(): int
    {
        if (! $this->checklist_items || ! is_array($this->checklist_items)) {
            return 0;
        }

        $total = count($this->checklist_items);
        $completed = count(array_filter($this->checklist_items, fn ($item) => $item['completed'] ?? false));

        if ($total == 0) {
            return 0;
        }

        return round(($completed / $total) * 100);
    }
}
