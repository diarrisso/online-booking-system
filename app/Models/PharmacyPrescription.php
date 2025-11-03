<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PharmacyPrescription extends Model
{
    use HasFactory;

    protected $fillable = [
        'prescription_id',
        'pharmacy_id',
        'status',
        'sent_at',
        'dispensed_at',
        'rejection_reason',
        'dispensed_items',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'dispensed_at' => 'datetime',
        'dispensed_items' => 'array',
    ];

    /**
     * Get the prescription
     */
    public function prescription(): BelongsTo
    {
        return $this->belongsTo(Prescription::class);
    }

    /**
     * Get the pharmacy (external partner)
     */
    public function pharmacy(): BelongsTo
    {
        return $this->belongsTo(ExternalPartner::class, 'pharmacy_id');
    }

    /**
     * Scope: Sent prescriptions
     */
    public function scopeSent($query)
    {
        return $query->where('status', 'sent');
    }

    /**
     * Scope: Received by pharmacy
     */
    public function scopeReceived($query)
    {
        return $query->where('status', 'received');
    }

    /**
     * Scope: Dispensed prescriptions
     */
    public function scopeDispensed($query)
    {
        return $query->where('status', 'dispensed');
    }

    /**
     * Scope: Rejected prescriptions
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /**
     * Scope: Pending (sent or received, not dispensed)
     */
    public function scopePending($query)
    {
        return $query->whereIn('status', ['sent', 'received']);
    }

    /**
     * Scope: Recent
     */
    public function scopeRecent($query, int $days = 30)
    {
        return $query->where('sent_at', '>=', now()->subDays($days));
    }

    /**
     * Mark as received by pharmacy
     */
    public function markAsReceived(): bool
    {
        if ($this->status !== 'sent') {
            return false;
        }

        $this->status = 'received';

        return $this->save();
    }

    /**
     * Mark as dispensed
     */
    public function markAsDispensed(array $dispensedItems = []): bool
    {
        if (! in_array($this->status, ['sent', 'received'])) {
            return false;
        }

        $this->status = 'dispensed';
        $this->dispensed_at = now();
        $this->dispensed_items = $dispensedItems;

        return $this->save();
    }

    /**
     * Reject prescription
     */
    public function reject(string $reason): bool
    {
        if (! in_array($this->status, ['sent', 'received'])) {
            return false;
        }

        $this->status = 'rejected';
        $this->rejection_reason = $reason;

        return $this->save();
    }

    /**
     * Check if prescription was dispensed
     */
    public function isDispensed(): bool
    {
        return $this->status === 'dispensed';
    }

    /**
     * Check if prescription was rejected
     */
    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    /**
     * Get processing time in hours
     */
    public function getProcessingTimeAttribute(): ?float
    {
        if (! $this->dispensed_at) {
            return null;
        }

        return round($this->sent_at->diffInHours($this->dispensed_at), 2);
    }

    /**
     * Get status label in French
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'sent' => 'Envoyée',
            'received' => 'Reçue par la pharmacie',
            'dispensed' => 'Délivrée',
            'rejected' => 'Rejetée',
            default => ucfirst($this->status)
        };
    }

    /**
     * Get status color for UI
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'sent' => 'info',
            'received' => 'primary',
            'dispensed' => 'success',
            'rejected' => 'danger',
            default => 'secondary'
        };
    }

    /**
     * Get days since sent
     */
    public function getDaysSinceSentAttribute(): int
    {
        return now()->diffInDays($this->sent_at);
    }

    /**
     * Check if prescription is pending for too long (> 3 days)
     */
    public function isPendingTooLong(): bool
    {
        return in_array($this->status, ['sent', 'received'])
            && $this->days_since_sent > 3;
    }
}
