<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MedicalInventoryItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'reference_code',
        'category',
        'description',
        'quantity',
        'minimum_stock',
        'unit',
        'unit_price',
        'expiration_date',
        'supplier_id',
        'storage_location',
        'batch_number',
        'status',
    ];

    protected $casts = [
        'expiration_date' => 'date',
        'unit_price' => 'decimal:2',
    ];

    protected static function booted()
    {
        static::saving(function ($item) {
            // Auto-update status based on quantity and expiration
            if ($item->quantity <= 0) {
                $item->status = 'discontinued';
            } elseif ($item->quantity <= $item->minimum_stock) {
                $item->status = 'low_stock';
            } elseif ($item->expiration_date && $item->expiration_date->isPast()) {
                $item->status = 'expired';
            } else {
                $item->status = 'active';
            }
        });
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(InventoryTransaction::class, 'inventory_item_id');
    }

    // Check if item is low on stock
    public function isLowStock(): bool
    {
        return $this->quantity <= $this->minimum_stock;
    }

    // Check if item is expired
    public function isExpired(): bool
    {
        return $this->expiration_date && $this->expiration_date->isPast();
    }

    // Get total value
    public function getTotalValueAttribute(): float
    {
        return $this->quantity * $this->unit_price;
    }

    // Scope: Low stock items
    public function scopeLowStock($query)
    {
        return $query->whereRaw('quantity <= minimum_stock');
    }

    // Scope: Expiring soon (within 30 days)
    public function scopeExpiringSoon($query, int $days = 30)
    {
        return $query->whereNotNull('expiration_date')
            ->where('expiration_date', '<=', now()->addDays($days))
            ->where('expiration_date', '>', now());
    }

    // Scope: Expired items
    public function scopeExpired($query)
    {
        return $query->whereNotNull('expiration_date')
            ->where('expiration_date', '<', now());
    }
}
