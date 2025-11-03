<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class PartnerApiToken extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'external_partner_id',
        'name',
        'token',
        'scopes',
        'ip_whitelist',
        'last_used_at',
        'expires_at',
        'is_active',
    ];

    protected $casts = [
        'last_used_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    protected $hidden = [
        'token',
    ];

    /**
     * Get the external partner for this token
     */
    public function externalPartner(): BelongsTo
    {
        return $this->belongsTo(ExternalPartner::class);
    }

    /**
     * Get the API logs for this token
     */
    public function apiLogs(): HasMany
    {
        return $this->hasMany(PartnerApiLog::class);
    }

    /**
     * Scope: Active tokens
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            });
    }

    /**
     * Scope: Expired tokens
     */
    public function scopeExpired($query)
    {
        return $query->whereNotNull('expires_at')
            ->where('expires_at', '<=', now());
    }

    /**
     * Scope: Recently used (within last 24 hours)
     */
    public function scopeRecentlyUsed($query)
    {
        return $query->whereNotNull('last_used_at')
            ->where('last_used_at', '>=', now()->subDay());
    }

    /**
     * Generate a new API token
     */
    public static function generateToken(): string
    {
        return hash('sha256', Str::random(60));
    }

    /**
     * Create a new API token for a partner
     */
    public static function createForPartner(ExternalPartner $partner, string $name, array $scopes = [], ?string $ipWhitelist = null, ?\Carbon\Carbon $expiresAt = null): self
    {
        return self::create([
            'external_partner_id' => $partner->id,
            'name' => $name,
            'token' => self::generateToken(),
            'scopes' => implode(',', $scopes),
            'ip_whitelist' => $ipWhitelist,
            'expires_at' => $expiresAt,
            'is_active' => true,
        ]);
    }

    /**
     * Check if token is valid
     */
    public function isValid(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if ($this->expires_at && $this->expires_at < now()) {
            return false;
        }

        return true;
    }

    /**
     * Check if token has expired
     */
    public function hasExpired(): bool
    {
        if (! $this->expires_at) {
            return false;
        }

        return $this->expires_at < now();
    }

    /**
     * Check if IP is allowed
     */
    public function isIpAllowed(string $ip): bool
    {
        if (! $this->ip_whitelist) {
            return true; // No whitelist = all IPs allowed
        }

        $allowedIps = array_map('trim', explode(',', $this->ip_whitelist));

        return in_array($ip, $allowedIps);
    }

    /**
     * Check if token has scope
     */
    public function hasScope(string $scope): bool
    {
        if (! $this->scopes) {
            return false;
        }

        $scopes = array_map('trim', explode(',', $this->scopes));

        return in_array($scope, $scopes) || in_array('*', $scopes);
    }

    /**
     * Update last used timestamp
     */
    public function markAsUsed(): bool
    {
        $this->last_used_at = now();

        return $this->save();
    }

    /**
     * Revoke token
     */
    public function revoke(): bool
    {
        $this->is_active = false;

        return $this->save();
    }

    /**
     * Reactivate token
     */
    public function reactivate(): bool
    {
        if ($this->hasExpired()) {
            return false;
        }

        $this->is_active = true;

        return $this->save();
    }

    /**
     * Extend expiration date
     */
    public function extend(\Carbon\Carbon $newExpiresAt): bool
    {
        $this->expires_at = $newExpiresAt;

        return $this->save();
    }

    /**
     * Get scopes as array
     */
    public function getScopesArrayAttribute(): array
    {
        if (! $this->scopes) {
            return [];
        }

        return array_map('trim', explode(',', $this->scopes));
    }

    /**
     * Get allowed IPs as array
     */
    public function getAllowedIpsArrayAttribute(): array
    {
        if (! $this->ip_whitelist) {
            return [];
        }

        return array_map('trim', explode(',', $this->ip_whitelist));
    }

    /**
     * Get masked token for display (first 8 chars + ***)
     */
    public function getMaskedTokenAttribute(): string
    {
        return substr($this->token, 0, 8).'***';
    }

    /**
     * Get days until expiration
     */
    public function getDaysUntilExpirationAttribute(): ?int
    {
        if (! $this->expires_at) {
            return null;
        }

        return now()->diffInDays($this->expires_at, false);
    }

    /**
     * Check if token expires soon (within 7 days)
     */
    public function expiresSoon(): bool
    {
        $days = $this->days_until_expiration;

        return $days !== null && $days >= 0 && $days <= 7;
    }
}
