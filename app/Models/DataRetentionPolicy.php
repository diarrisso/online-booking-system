<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataRetentionPolicy extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'data_type',
        'custom_data_type',
        'name',
        'description',
        'retention_period_months',
        'legal_basis',
        'legal_reference',
        'expiry_action',
        'applies_to_minors',
        'applies_to_deceased',
        'deceased_retention_extension_months',
        'exceptions',
        'legal_hold_override',
        'auto_delete_enabled',
        'auto_anonymize_enabled',
        'warning_days_before_expiry',
        'notify_patient',
        'notify_admin',
        'archive_location',
        'archive_format',
        'items_affected_count',
        'last_enforcement_at',
        'items_deleted_count',
        'items_anonymized_count',
        'items_archived_count',
        'gdpr_compliant',
        'gdpr_notes',
        'requires_dpo_approval',
        'approved_by',
        'approved_at',
        'is_active',
        'effective_from',
        'effective_until',
        'created_by',
    ];

    protected $casts = [
        'retention_period_months' => 'integer',
        'deceased_retention_extension_months' => 'integer',
        'applies_to_minors' => 'boolean',
        'applies_to_deceased' => 'boolean',
        'legal_hold_override' => 'boolean',
        'auto_delete_enabled' => 'boolean',
        'auto_anonymize_enabled' => 'boolean',
        'notify_patient' => 'boolean',
        'notify_admin' => 'boolean',
        'items_affected_count' => 'integer',
        'items_deleted_count' => 'integer',
        'items_anonymized_count' => 'integer',
        'items_archived_count' => 'integer',
        'gdpr_compliant' => 'boolean',
        'requires_dpo_approval' => 'boolean',
        'is_active' => 'boolean',
        'last_enforcement_at' => 'datetime',
        'approved_at' => 'datetime',
        'effective_from' => 'date',
        'effective_until' => 'date',
    ];

    // Relations
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('effective_from')
                    ->orWhere('effective_from', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('effective_until')
                    ->orWhere('effective_until', '>=', now());
            });
    }

    public function scopeForDataType($query, string $dataType)
    {
        return $query->where('data_type', $dataType)
            ->where('is_active', true);
    }

    public function scopePendingApproval($query)
    {
        return $query->where('requires_dpo_approval', true)
            ->whereNull('approved_by');
    }

    // Helpers
    public function getRetentionPeriodYearsAttribute(): float
    {
        return round($this->retention_period_months / 12, 1);
    }

    public function isEffective(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $now = now();

        if ($this->effective_from && $this->effective_from > $now) {
            return false;
        }

        if ($this->effective_until && $this->effective_until < $now) {
            return false;
        }

        return true;
    }

    public function needsApproval(): bool
    {
        return $this->requires_dpo_approval && !$this->approved_by;
    }

    public function approve(int $userId): void
    {
        $this->update([
            'approved_by' => $userId,
            'approved_at' => now(),
        ]);
    }

    public function incrementEnforcementStats(string $action, int $count = 1): void
    {
        $field = match ($action) {
            'delete' => 'items_deleted_count',
            'anonymize' => 'items_anonymized_count',
            'archive' => 'items_archived_count',
            default => null,
        };

        if ($field) {
            $this->increment($field, $count);
            $this->update(['last_enforcement_at' => now()]);
        }
    }

    public function getExpiryDateForItem(\Carbon\Carbon $itemDate): \Carbon\Carbon
    {
        return $itemDate->copy()->addMonths($this->retention_period_months);
    }

    public function shouldDeleteItem(\Carbon\Carbon $itemDate): bool
    {
        if (!$this->isEffective()) {
            return false;
        }

        $expiryDate = $this->getExpiryDateForItem($itemDate);

        return $expiryDate->isPast() && $this->expiry_action === 'delete' && $this->auto_delete_enabled;
    }

    public function shouldAnonymizeItem(\Carbon\Carbon $itemDate): bool
    {
        if (!$this->isEffective()) {
            return false;
        }

        $expiryDate = $this->getExpiryDateForItem($itemDate);

        return $expiryDate->isPast() && $this->expiry_action === 'anonymize' && $this->auto_anonymize_enabled;
    }
}
