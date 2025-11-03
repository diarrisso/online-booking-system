<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PricingHistory extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'pricing_history';

    protected $fillable = [
        'service_pricing_id', 'old_price', 'new_price', 'old_vat_rate',
        'new_vat_rate', 'changed_by', 'change_reason', 'changed_at',
    ];

    protected $casts = [
        'old_price' => 'decimal:2',
        'new_price' => 'decimal:2',
        'old_vat_rate' => 'decimal:2',
        'new_vat_rate' => 'decimal:2',
        'changed_at' => 'datetime',
    ];

    public function servicePricing(): BelongsTo
    {
        return $this->belongsTo(ServicePricing::class);
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    public function getPriceChangePercentageAttribute(): float
    {
        if ($this->old_price == 0) {
            return 0;
        }

        return round((($this->new_price - $this->old_price) / $this->old_price) * 100, 2);
    }
}
