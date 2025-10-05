<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryTransaction extends Model
{
    protected $fillable = [
        'inventory_item_id',
        'type',
        'quantity',
        'quantity_before',
        'quantity_after',
        'reason',
        'reference',
        'user_id',
        'unit_price',
        'total_amount',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function inventoryItem(): BelongsTo
    {
        return $this->belongsTo(MedicalInventoryItem::class, 'inventory_item_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Create a transaction and update inventory
    public static function createTransaction(
        int $inventoryItemId,
        string $type,
        int $quantity,
        ?string $reason = null,
        ?string $reference = null,
        ?float $unitPrice = null
    ): self {
        $item = MedicalInventoryItem::findOrFail($inventoryItemId);

        $quantityBefore = $item->quantity;

        // Calculate new quantity based on transaction type
        $quantityAfter = match($type) {
            'in', 'return' => $quantityBefore + $quantity,
            'out', 'expired' => $quantityBefore - $quantity,
            'adjustment' => $quantity, // Direct set
            default => $quantityBefore,
        };

        // Update item quantity
        $item->update(['quantity' => $quantityAfter]);

        // Calculate total amount
        $totalAmount = $unitPrice ? $unitPrice * abs($quantity) : null;

        // Create transaction record
        return self::create([
            'inventory_item_id' => $inventoryItemId,
            'type' => $type,
            'quantity' => $quantity,
            'quantity_before' => $quantityBefore,
            'quantity_after' => $quantityAfter,
            'reason' => $reason,
            'reference' => $reference,
            'user_id' => auth()->id(),
            'unit_price' => $unitPrice,
            'total_amount' => $totalAmount,
        ]);
    }

    // Scope: By type
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    // Scope: By date range
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }
}
