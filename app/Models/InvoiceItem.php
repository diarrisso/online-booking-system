<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvoiceItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'service_code',
        'description',
        'quantity',
        'unit_price',
        'tax_rate',
        'tax_amount',
        'total',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    /**
     * Boot method to auto-calculate amounts
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($item) {
            $item->calculateAmounts();
        });
    }

    /**
     * Get the invoice this item belongs to
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    /**
     * Calculate tax amount and total
     */
    public function calculateAmounts(): void
    {
        $subtotal = $this->unit_price * $this->quantity;
        $this->tax_amount = round($subtotal * ($this->tax_rate / 100), 2);
        $this->total = round($subtotal + $this->tax_amount, 2);
    }

    /**
     * Get subtotal (without tax)
     */
    public function getSubtotalAttribute(): float
    {
        return round($this->unit_price * $this->quantity, 2);
    }

    /**
     * Get service pricing if exists
     */
    public function getServicePricing(): ?ServicePricing
    {
        if (! $this->service_code) {
            return null;
        }

        return ServicePricing::where('service_code', $this->service_code)->first();
    }
}
