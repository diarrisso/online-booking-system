<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'company_name',
        'email',
        'phone',
        'address',
        'city',
        'postal_code',
        'country',
        'tax_id',
        'notes',
        'status',
    ];

    public function inventoryItems(): HasMany
    {
        return $this->hasMany(MedicalInventoryItem::class);
    }

    // Scope: Active suppliers
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // Get full address
    public function getFullAddressAttribute(): string
    {
        return implode(', ', array_filter([
            $this->address,
            $this->postal_code,
            $this->city,
            $this->country,
        ]));
    }
}
