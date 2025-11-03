<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PricingDiscount extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'discount_code', 'discount_name', 'description', 'discount_type',
        'discount_value', 'minimum_amount', 'max_uses', 'uses_count',
        'valid_from', 'valid_until', 'applicable_services', 'applicable_categories', 'is_active',
    ];

    protected $casts = [
        'discount_value' => 'decimal:2',
        'minimum_amount' => 'decimal:2',
        'max_uses' => 'integer',
        'uses_count' => 'integer',
        'valid_from' => 'date',
        'valid_until' => 'date',
        'applicable_services' => 'array',
        'applicable_categories' => 'array',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->where('valid_from', '<=', now())->where('valid_until', '>=', now());
    }

    public function scopeAvailable($query)
    {
        return $query->active()->where(function ($q) {
            $q->whereNull('max_uses')->orWhereRaw('uses_count < max_uses');
        });
    }

    public function calculateDiscount(float $amount): float
    {
        return match ($this->discount_type) {
            'percentage' => round($amount * ($this->discount_value / 100), 2),
            'fixed_amount' => min($this->discount_value, $amount),
            default => 0
        };
    }

    public function canUse(float $amount): bool
    {
        if (! $this->is_active) {
            return false;
        }
        if ($this->minimum_amount && $amount < $this->minimum_amount) {
            return false;
        }
        if ($this->max_uses && $this->uses_count >= $this->max_uses) {
            return false;
        }

        return true;
    }

    public function use(): bool
    {
        $this->uses_count++;

        return $this->save();
    }
}
