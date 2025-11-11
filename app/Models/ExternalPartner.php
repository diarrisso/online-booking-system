<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class ExternalPartner extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'type',
        'company_name',
        'siret',
        'contact_name',
        'contact_email',
        'contact_phone',
        'email',
        'password',
        'address',
        'city',
        'postal_code',
        'country',
        'website',
        'status',
        'allowed_endpoints',
        'metadata',
        'last_login_at',
        'last_login_ip',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'allowed_endpoints' => 'array',
        'metadata' => 'array',
        'last_login_at' => 'datetime',
    ];

    /**
     * Get the API tokens for this partner
     */
    public function apiTokens(): HasMany
    {
        return $this->hasMany(PartnerApiToken::class);
    }

    /**
     * Get the laboratory results submitted by this partner
     */
    public function laboratoryResults(): HasMany
    {
        return $this->hasMany(LaboratoryResult::class);
    }

    /**
     * Get the supplier orders for this partner
     */
    public function supplierOrders(): HasMany
    {
        return $this->hasMany(SupplierOrder::class);
    }

    /**
     * Get the API logs for this partner
     */
    public function apiLogs(): HasMany
    {
        return $this->hasMany(PartnerApiLog::class);
    }

    /**
     * Get the pharmacy prescriptions for this partner
     */
    public function pharmacyPrescriptions(): HasMany
    {
        return $this->hasMany(PharmacyPrescription::class, 'pharmacy_id');
    }

    /**
     * Scope: Active partners only
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope: Filter by type
     */
    public function scopeType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope: Laboratories
     */
    public function scopeLaboratories($query)
    {
        return $query->where('type', 'laboratory');
    }

    /**
     * Scope: Pharmacies
     */
    public function scopePharmacies($query)
    {
        return $query->where('type', 'pharmacy');
    }

    /**
     * Scope: Suppliers
     */
    public function scopeSuppliers($query)
    {
        return $query->where('type', 'supplier');
    }

    /**
     * Scope: Imaging centers
     */
    public function scopeImagingCenters($query)
    {
        return $query->where('type', 'imaging_center');
    }

    /**
     * Check if partner is active
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if partner is suspended
     */
    public function isSuspended(): bool
    {
        return $this->status === 'suspended';
    }

    /**
     * Activate partner
     */
    public function activate(): bool
    {
        $this->status = 'active';

        return $this->save();
    }

    /**
     * Suspend partner
     */
    public function suspend(): bool
    {
        $this->status = 'suspended';

        return $this->save();
    }

    /**
     * Deactivate partner
     */
    public function deactivate(): bool
    {
        $this->status = 'inactive';

        return $this->save();
    }

    /**
     * Check if partner has access to endpoint
     */
    public function canAccessEndpoint(string $endpoint): bool
    {
        if (! $this->isActive()) {
            return false;
        }

        if (empty($this->allowed_endpoints)) {
            return false;
        }

        return in_array($endpoint, $this->allowed_endpoints);
    }

    /**
     * Get active API tokens
     */
    public function getActiveTokens()
    {
        return $this->apiTokens()
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->get();
    }

    /**
     * Get type label in French
     */
    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'laboratory' => 'Laboratoire',
            'pharmacy' => 'Pharmacie',
            'supplier' => 'Fournisseur',
            'imaging_center' => 'Centre d\'imagerie',
            'other' => 'Autre',
            default => ucfirst($this->type)
        };
    }

    /**
     * Get status label in French
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'active' => 'Actif',
            'inactive' => 'Inactif',
            'suspended' => 'Suspendu',
            default => ucfirst($this->status)
        };
    }

    /**
     * Get status color for UI
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'active' => 'success',
            'inactive' => 'secondary',
            'suspended' => 'danger',
            default => 'secondary'
        };
    }

    /**
     * Get full address
     */
    public function getFullAddressAttribute(): string
    {
        $parts = array_filter([
            $this->address,
            $this->postal_code,
            $this->city,
            $this->country,
        ]);

        return implode(', ', $parts);
    }
}
