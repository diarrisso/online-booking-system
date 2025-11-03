<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SupplierOrder extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'external_partner_id',
        'order_number',
        'order_date',
        'expected_delivery_date',
        'actual_delivery_date',
        'status',
        'items',
        'total_amount',
        'notes',
        'delivery_tracking',
        'created_by',
    ];

    protected $casts = [
        'order_date' => 'date',
        'expected_delivery_date' => 'date',
        'actual_delivery_date' => 'date',
        'items' => 'array',
        'total_amount' => 'decimal:2',
    ];

    /**
     * Get the supplier (external partner) for this order
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(ExternalPartner::class, 'external_partner_id');
    }

    /**
     * Get the user who created this order
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Scope: Draft orders
     */
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Scope: Sent orders
     */
    public function scopeSent($query)
    {
        return $query->where('status', 'sent');
    }

    /**
     * Scope: Confirmed orders
     */
    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    /**
     * Scope: Received orders
     */
    public function scopeReceived($query)
    {
        return $query->where('status', 'received');
    }

    /**
     * Scope: Pending orders (sent or confirmed, not received)
     */
    public function scopePending($query)
    {
        return $query->whereIn('status', ['sent', 'confirmed']);
    }

    /**
     * Scope: Overdue orders
     */
    public function scopeOverdue($query)
    {
        return $query->whereIn('status', ['sent', 'confirmed'])
            ->where('expected_delivery_date', '<', now());
    }

    /**
     * Scope: Recent orders
     */
    public function scopeRecent($query, int $days = 30)
    {
        return $query->where('order_date', '>=', now()->subDays($days));
    }

    /**
     * Send order to supplier
     */
    public function send(): bool
    {
        if ($this->status !== 'draft') {
            return false;
        }

        $this->status = 'sent';

        return $this->save();
    }

    /**
     * Confirm order (supplier acknowledged)
     */
    public function confirm(?\Carbon\Carbon $expectedDeliveryDate = null): bool
    {
        if ($this->status !== 'sent') {
            return false;
        }

        $this->status = 'confirmed';

        if ($expectedDeliveryDate) {
            $this->expected_delivery_date = $expectedDeliveryDate;
        }

        return $this->save();
    }

    /**
     * Mark as partially received
     */
    public function markAsPartiallyReceived(): bool
    {
        if (! in_array($this->status, ['sent', 'confirmed'])) {
            return false;
        }

        $this->status = 'partially_received';

        return $this->save();
    }

    /**
     * Mark as fully received
     */
    public function markAsReceived(): bool
    {
        if (! in_array($this->status, ['sent', 'confirmed', 'partially_received'])) {
            return false;
        }

        $this->status = 'received';
        $this->actual_delivery_date = now();

        return $this->save();
    }

    /**
     * Cancel order
     */
    public function cancel(): bool
    {
        if (in_array($this->status, ['received', 'cancelled'])) {
            return false;
        }

        $this->status = 'cancelled';

        return $this->save();
    }

    /**
     * Check if order is overdue
     */
    public function isOverdue(): bool
    {
        if (! $this->expected_delivery_date) {
            return false;
        }

        return in_array($this->status, ['sent', 'confirmed'])
            && $this->expected_delivery_date < now();
    }

    /**
     * Get days until expected delivery
     */
    public function getDaysUntilDeliveryAttribute(): ?int
    {
        if (! $this->expected_delivery_date) {
            return null;
        }

        if ($this->status === 'received') {
            return null;
        }

        return now()->diffInDays($this->expected_delivery_date, false);
    }

    /**
     * Get delivery delay (days late/early)
     */
    public function getDeliveryDelayAttribute(): ?int
    {
        if (! $this->actual_delivery_date || ! $this->expected_delivery_date) {
            return null;
        }

        return $this->expected_delivery_date->diffInDays($this->actual_delivery_date, false);
    }

    /**
     * Get total items count
     */
    public function getTotalItemsAttribute(): int
    {
        if (! $this->items || ! is_array($this->items)) {
            return 0;
        }

        return array_sum(array_column($this->items, 'quantity'));
    }

    /**
     * Get unique items count
     */
    public function getUniqueItemsCountAttribute(): int
    {
        if (! $this->items || ! is_array($this->items)) {
            return 0;
        }

        return count($this->items);
    }

    /**
     * Get status label in French
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'Brouillon',
            'sent' => 'Envoyée',
            'confirmed' => 'Confirmée',
            'partially_received' => 'Partiellement reçue',
            'received' => 'Reçue',
            'cancelled' => 'Annulée',
            default => ucfirst($this->status)
        };
    }

    /**
     * Get status color for UI
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'secondary',
            'sent' => 'info',
            'confirmed' => 'primary',
            'partially_received' => 'warning',
            'received' => 'success',
            'cancelled' => 'danger',
            default => 'secondary'
        };
    }

    /**
     * Add item to order
     */
    public function addItem(string $name, int $quantity, float $unitPrice, ?string $reference = null): bool
    {
        $items = $this->items ?? [];

        $items[] = [
            'name' => $name,
            'reference' => $reference,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'total_price' => $quantity * $unitPrice,
        ];

        $this->items = $items;
        $this->total_amount = $this->calculateTotal();

        return $this->save();
    }

    /**
     * Remove item from order
     */
    public function removeItem(int $index): bool
    {
        $items = $this->items ?? [];

        if (! isset($items[$index])) {
            return false;
        }

        unset($items[$index]);
        $this->items = array_values($items); // Re-index array
        $this->total_amount = $this->calculateTotal();

        return $this->save();
    }

    /**
     * Calculate total amount from items
     */
    private function calculateTotal(): float
    {
        if (! $this->items || ! is_array($this->items)) {
            return 0;
        }

        return array_sum(array_column($this->items, 'total_price'));
    }
}
