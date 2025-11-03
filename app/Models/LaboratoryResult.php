<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class LaboratoryResult extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id',
        'external_partner_id',
        'prescription_id',
        'reference_number',
        'test_type',
        'test_name',
        'test_date',
        'result_date',
        'status',
        'results',
        'interpretation',
        'comments',
        'pdf_path',
        'is_critical',
        'is_read',
        'read_at',
        'read_by',
    ];

    protected $casts = [
        'test_date' => 'date',
        'result_date' => 'date',
        'results' => 'array',
        'is_critical' => 'boolean',
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    /**
     * Get the patient for this result
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Get the external partner (laboratory) that submitted this result
     */
    public function externalPartner(): BelongsTo
    {
        return $this->belongsTo(ExternalPartner::class);
    }

    /**
     * Get the prescription that requested this test
     */
    public function prescription(): BelongsTo
    {
        return $this->belongsTo(Prescription::class);
    }

    /**
     * Get the user who read this result
     */
    public function reader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'read_by');
    }

    /**
     * Scope: Unread results
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Scope: Critical results
     */
    public function scopeCritical($query)
    {
        return $query->where('is_critical', true);
    }

    /**
     * Scope: Completed results
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope: Pending results
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope: Filter by test type
     */
    public function scopeTestType($query, string $type)
    {
        return $query->where('test_type', $type);
    }

    /**
     * Scope: Recent results
     */
    public function scopeRecent($query, int $days = 30)
    {
        return $query->where('result_date', '>=', now()->subDays($days));
    }

    /**
     * Scope: Results for a specific patient
     */
    public function scopeForPatient($query, int $patientId)
    {
        return $query->where('patient_id', $patientId);
    }

    /**
     * Mark result as read
     */
    public function markAsRead(User $user): bool
    {
        $this->is_read = true;
        $this->read_at = now();
        $this->read_by = $user->id;

        return $this->save();
    }

    /**
     * Check if result has PDF attachment
     */
    public function hasPdf(): bool
    {
        return ! empty($this->pdf_path);
    }

    /**
     * Get PDF URL
     */
    public function getPdfUrl(): ?string
    {
        if (! $this->hasPdf()) {
            return null;
        }

        return \Storage::disk('private')->url($this->pdf_path);
    }

    /**
     * Check if result is completed
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Check if result is pending
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if result is cancelled
     */
    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    /**
     * Get specific test result value
     */
    public function getTestValue(string $parameter): mixed
    {
        if (! $this->results || ! is_array($this->results)) {
            return null;
        }

        $result = collect($this->results)->firstWhere('parameter', $parameter);

        return $result['value'] ?? null;
    }

    /**
     * Check if specific parameter is abnormal
     */
    public function isParameterAbnormal(string $parameter): bool
    {
        if (! $this->results || ! is_array($this->results)) {
            return false;
        }

        $result = collect($this->results)->firstWhere('parameter', $parameter);

        return $result['is_abnormal'] ?? false;
    }

    /**
     * Get all abnormal results
     */
    public function getAbnormalResults(): array
    {
        if (! $this->results || ! is_array($this->results)) {
            return [];
        }

        return array_filter($this->results, fn ($result) => $result['is_abnormal'] ?? false);
    }

    /**
     * Get count of abnormal parameters
     */
    public function getAbnormalCountAttribute(): int
    {
        return count($this->getAbnormalResults());
    }

    /**
     * Get status label in French
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'En attente',
            'partial' => 'Partiel',
            'completed' => 'Complet',
            'cancelled' => 'Annulé',
            default => ucfirst($this->status)
        };
    }

    /**
     * Get status color for UI
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'warning',
            'partial' => 'info',
            'completed' => 'success',
            'cancelled' => 'danger',
            default => 'secondary'
        };
    }

    /**
     * Get formatted results for display
     */
    public function getFormattedResultsAttribute(): array
    {
        if (! $this->results || ! is_array($this->results)) {
            return [];
        }

        return array_map(function ($result) {
            return [
                'parameter' => $result['parameter'] ?? '',
                'value' => $result['value'] ?? '',
                'unit' => $result['unit'] ?? '',
                'reference_range' => $result['reference_range'] ?? '',
                'is_abnormal' => $result['is_abnormal'] ?? false,
                'status' => ($result['is_abnormal'] ?? false) ? 'Anormal' : 'Normal',
            ];
        }, $this->results);
    }

    /**
     * Get days since result
     */
    public function getDaysSinceResultAttribute(): int
    {
        return now()->diffInDays($this->result_date);
    }
}
