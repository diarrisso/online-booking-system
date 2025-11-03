<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctorPricingOverride extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_id', 'service_pricing_id', 'custom_price', 'custom_vat_rate',
        'reason', 'valid_from', 'valid_until', 'is_active',
    ];

    protected $casts = [
        'custom_price' => 'decimal:2',
        'custom_vat_rate' => 'decimal:2',
        'valid_from' => 'date',
        'valid_until' => 'date',
        'is_active' => 'boolean',
    ];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function servicePricing(): BelongsTo
    {
        return $this->belongsTo(ServicePricing::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->where(function ($q) {
            $q->whereNull('valid_until')->orWhere('valid_until', '>=', now());
        });
    }

    public function calculatePriceWithVat(): float
    {
        $vatRate = $this->custom_vat_rate ?? $this->servicePricing->vat_rate;

        return round($this->custom_price * (1 + $vatRate / 100), 2);
    }
}
