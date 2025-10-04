<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientConsent extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id',
        'consent_type',
        'custom_type',
        'title',
        'description',
        'full_text',
        'status',
        'granted_at',
        'denied_at',
        'revoked_at',
        'expires_at',
        'is_permanent',
        'authorized_users',
        'authorized_roles',
        'authorized_organizations',
        'limitations',
        'excluded_data_types',
        'signature_method',
        'signature_path',
        'ip_address',
        'user_agent',
        'witness_id',
        'witness_signature_path',
        'witnessed_at',
        'revocation_reason',
        'revoked_by',
        'gdpr_compliant',
        'gdpr_notes',
        'patient_informed',
        'patient_informed_at',
        'document_version',
        'previous_consent_id',
        'requires_renewal',
        'renewal_months',
        'renewal_reminder_sent_at',
        'created_by',
    ];

    protected $casts = [
        'granted_at' => 'datetime',
        'denied_at' => 'datetime',
        'revoked_at' => 'datetime',
        'expires_at' => 'datetime',
        'witnessed_at' => 'datetime',
        'patient_informed_at' => 'datetime',
        'renewal_reminder_sent_at' => 'datetime',
        'is_permanent' => 'boolean',
        'gdpr_compliant' => 'boolean',
        'patient_informed' => 'boolean',
        'requires_renewal' => 'boolean',
        'authorized_users' => 'array',
        'authorized_roles' => 'array',
        'authorized_organizations' => 'array',
        'excluded_data_types' => 'array',
    ];

    // Relations
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function witness(): BelongsTo
    {
        return $this->belongsTo(User::class, 'witness_id');
    }

    public function revokedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'revoked_by');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function previousConsent(): BelongsTo
    {
        return $this->belongsTo(PatientConsent::class, 'previous_consent_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'granted')
            ->where(function ($q) {
                $q->where('is_permanent', true)
                    ->orWhere('expires_at', '>', now())
                    ->orWhereNull('expires_at');
            });
    }

    public function scopeExpired($query)
    {
        return $query->where('expires_at', '<=', now())
            ->where('is_permanent', false);
    }

    public function scopePendingRenewal($query)
    {
        return $query->where('requires_renewal', true)
            ->where('status', 'granted')
            ->where('expires_at', '<=', now()->addDays(30));
    }

    // Helpers
    public function isActive(): bool
    {
        return $this->status === 'granted'
            && ($this->is_permanent || !$this->expires_at || $this->expires_at > now());
    }

    public function isExpired(): bool
    {
        return !$this->is_permanent
            && $this->expires_at
            && $this->expires_at <= now();
    }

    public function grant(): void
    {
        $this->update([
            'status' => 'granted',
            'granted_at' => now(),
            'denied_at' => null,
            'revoked_at' => null,
        ]);
    }

    public function deny(): void
    {
        $this->update([
            'status' => 'denied',
            'denied_at' => now(),
            'granted_at' => null,
        ]);
    }

    public function revoke(string $reason, ?int $revokedById = null): void
    {
        $this->update([
            'status' => 'revoked',
            'revoked_at' => now(),
            'revocation_reason' => $reason,
            'revoked_by' => $revokedById,
        ]);
    }

    public function userHasAccess(int $userId): bool
    {
        if (!$this->isActive()) {
            return false;
        }

        // Check if user is specifically authorized
        if ($this->authorized_users && in_array($userId, $this->authorized_users)) {
            return true;
        }

        // Check if user's role is authorized
        $user = User::find($userId);
        if ($user && $this->authorized_roles && in_array($user->role, $this->authorized_roles)) {
            return true;
        }

        return false;
    }
}
