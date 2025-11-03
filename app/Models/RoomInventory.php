<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoomInventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id',
        'item_name',
        'category',
        'quantity',
        'condition',
        'last_checked',
        'next_check_date',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'last_checked' => 'date',
        'next_check_date' => 'date',
    ];

    /**
     * Get the room for this inventory item
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(HospitalRoom::class, 'room_id');
    }

    /**
     * Scope: Filter by category
     */
    public function scopeCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope: Bedding items
     */
    public function scopeBedding($query)
    {
        return $query->where('category', 'bedding');
    }

    /**
     * Scope: Medical equipment
     */
    public function scopeMedicalEquipment($query)
    {
        return $query->where('category', 'medical_equipment');
    }

    /**
     * Scope: Items in good or new condition
     */
    public function scopeGoodCondition($query)
    {
        return $query->whereIn('condition', ['new', 'good']);
    }

    /**
     * Scope: Items needing replacement
     */
    public function scopeNeedsReplacement($query)
    {
        return $query->whereIn('condition', ['poor', 'broken']);
    }

    /**
     * Scope: Items due for check
     */
    public function scopeDueForCheck($query)
    {
        return $query->where('next_check_date', '<=', now());
    }

    /**
     * Check if item needs inspection
     */
    public function needsCheck(): bool
    {
        if (! $this->next_check_date) {
            return false;
        }

        return $this->next_check_date <= now();
    }

    /**
     * Check if item needs replacement
     */
    public function needsReplacement(): bool
    {
        return in_array($this->condition, ['poor', 'broken']);
    }

    /**
     * Update condition after check
     */
    public function updateCondition(string $condition, ?string $notes = null): bool
    {
        $this->condition = $condition;
        $this->last_checked = now();
        $this->next_check_date = now()->addMonths(3); // Schedule next check in 3 months

        if ($notes) {
            $this->notes = $notes;
        }

        return $this->save();
    }

    /**
     * Update quantity
     */
    public function updateQuantity(int $quantity): bool
    {
        $this->quantity = $quantity;

        return $this->save();
    }

    /**
     * Add to quantity
     */
    public function addQuantity(int $amount): bool
    {
        $this->quantity += $amount;

        return $this->save();
    }

    /**
     * Remove from quantity
     */
    public function removeQuantity(int $amount): bool
    {
        if ($this->quantity < $amount) {
            return false;
        }

        $this->quantity -= $amount;

        return $this->save();
    }

    /**
     * Get category label in French
     */
    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'bedding' => 'Literie',
            'furniture' => 'Mobilier',
            'medical_equipment' => 'Équipement médical',
            'hygiene' => 'Hygiène',
            'electronics' => 'Électronique',
            'other' => 'Autre',
            default => ucfirst($this->category)
        };
    }

    /**
     * Get condition label in French
     */
    public function getConditionLabelAttribute(): string
    {
        return match ($this->condition) {
            'new' => 'Neuf',
            'good' => 'Bon état',
            'fair' => 'État moyen',
            'poor' => 'Mauvais état',
            'broken' => 'Cassé',
            default => ucfirst($this->condition)
        };
    }

    /**
     * Get condition color for UI
     */
    public function getConditionColorAttribute(): string
    {
        return match ($this->condition) {
            'new' => 'success',
            'good' => 'success',
            'fair' => 'warning',
            'poor' => 'danger',
            'broken' => 'danger',
            default => 'secondary'
        };
    }
}
