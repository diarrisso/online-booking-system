<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServicePricing extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'service_pricing';

    protected $fillable = [
        'service_code',
        'service_name',
        'description',
        'service_category',
        'base_price',
        'vat_rate',
        'price_with_vat',
        'currency',
        'duration_minutes',
        'requires_room',
        'requires_anesthesia',
        'included_items',
        'additional_costs',
        'insurance_reimbursement_rate',
        'goe_code',
        'ebm_code',
        'is_active',
        'valid_from',
        'valid_until',
        'notes',
    ];

    protected $casts = [
        'base_price' => 'decimal:2',
        'vat_rate' => 'decimal:2',
        'price_with_vat' => 'decimal:2',
        'duration_minutes' => 'integer',
        'requires_room' => 'boolean',
        'requires_anesthesia' => 'boolean',
        'included_items' => 'array',
        'additional_costs' => 'array',
        'insurance_reimbursement_rate' => 'decimal:2',
        'is_active' => 'boolean',
        'valid_from' => 'date',
        'valid_until' => 'date',
    ];

    /**
     * Boot method to auto-calculate price with VAT
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            if ($model->isDirty('base_price') || $model->isDirty('vat_rate')) {
                $model->price_with_vat = $model->calculatePriceWithVat();
            }
        });
    }

    /**
     * Get appointment types using this pricing
     */
    public function appointmentTypes(): BelongsToMany
    {
        return $this->belongsToMany(AppointmentType::class, 'appointment_type_pricing')
            ->withPivot('is_default', 'quantity')
            ->withTimestamps();
    }

    /**
     * Get doctor pricing overrides
     */
    public function doctorOverrides(): HasMany
    {
        return $this->hasMany(DoctorPricingOverride::class);
    }

    /**
     * Get pricing history
     */
    public function pricingHistory(): HasMany
    {
        return $this->hasMany(PricingHistory::class);
    }

    /**
     * Scope: Active services
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('valid_until')
                    ->orWhere('valid_until', '>=', now());
            });
    }

    /**
     * Scope: Filter by category
     */
    public function scopeCategory($query, string $category)
    {
        return $query->where('service_category', $category);
    }

    /**
     * Scope: Consultations only
     */
    public function scopeConsultations($query)
    {
        return $query->where('service_category', 'consultation');
    }

    /**
     * Scope: Surgeries only
     */
    public function scopeSurgeries($query)
    {
        return $query->where('service_category', 'surgery');
    }

    /**
     * Scope: Valid on a specific date
     */
    public function scopeValidOn($query, \Carbon\Carbon $date)
    {
        return $query->where(function ($q) use ($date) {
            $q->whereNull('valid_from')
                ->orWhere('valid_from', '<=', $date);
        })->where(function ($q) use ($date) {
            $q->whereNull('valid_until')
                ->orWhere('valid_until', '>=', $date);
        });
    }

    /**
     * Calculate price with VAT
     */
    public function calculatePriceWithVat(): float
    {
        return round($this->base_price * (1 + $this->vat_rate / 100), 2);
    }

    /**
     * Get price for a specific doctor (with override if exists)
     */
    public function getPriceForDoctor(Doctor $doctor): float
    {
        $override = $this->doctorOverrides()
            ->where('doctor_id', $doctor->id)
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('valid_until')
                    ->orWhere('valid_until', '>=', now());
            })
            ->first();

        if ($override) {
            return $override->custom_price;
        }

        return $this->base_price;
    }

    /**
     * Get total price with VAT for a specific doctor
     */
    public function getTotalPriceForDoctor(Doctor $doctor): float
    {
        $basePrice = $this->getPriceForDoctor($doctor);
        $vatRate = $this->getVatRateForDoctor($doctor);

        return round($basePrice * (1 + $vatRate / 100), 2);
    }

    /**
     * Get VAT rate for a specific doctor
     */
    public function getVatRateForDoctor(Doctor $doctor): float
    {
        $override = $this->doctorOverrides()
            ->where('doctor_id', $doctor->id)
            ->where('is_active', true)
            ->first();

        if ($override && $override->custom_vat_rate) {
            return $override->custom_vat_rate;
        }

        return $this->vat_rate;
    }

    /**
     * Update price and log history
     */
    public function updatePrice(float $newPrice, User $user, ?string $reason = null): bool
    {
        $oldPrice = $this->base_price;
        $oldVatRate = $this->vat_rate;

        // Create history record
        PricingHistory::create([
            'service_pricing_id' => $this->id,
            'old_price' => $oldPrice,
            'new_price' => $newPrice,
            'old_vat_rate' => $oldVatRate,
            'new_vat_rate' => $this->vat_rate,
            'changed_by' => $user->id,
            'change_reason' => $reason,
            'changed_at' => now(),
        ]);

        $this->base_price = $newPrice;

        return $this->save();
    }

    /**
     * Check if service is currently valid
     */
    public function isValid(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        $now = now();

        if ($this->valid_from && $this->valid_from > $now) {
            return false;
        }

        if ($this->valid_until && $this->valid_until < $now) {
            return false;
        }

        return true;
    }

    /**
     * Get category label in French
     */
    public function getCategoryLabelAttribute(): string
    {
        return match ($this->service_category) {
            'consultation' => 'Consultation',
            'procedure' => 'Procédure/Acte',
            'surgery' => 'Chirurgie',
            'delivery' => 'Accouchement',
            'emergency' => 'Urgence',
            'hospitalization' => 'Hospitalisation',
            'imaging' => 'Imagerie',
            'laboratory' => 'Laboratoire',
            'other' => 'Autre',
            default => ucfirst($this->service_category)
        };
    }

    /**
     * Get formatted price
     */
    public function getFormattedPriceAttribute(): string
    {
        return number_format($this->base_price, 2, ',', ' ').' '.$this->currency;
    }

    /**
     * Get formatted price with VAT
     */
    public function getFormattedPriceWithVatAttribute(): string
    {
        return number_format($this->price_with_vat, 2, ',', ' ').' '.$this->currency;
    }

    /**
     * Get VAT amount
     */
    public function getVatAmountAttribute(): float
    {
        return round($this->price_with_vat - $this->base_price, 2);
    }

    /**
     * Get estimated duration in hours
     */
    public function getDurationHoursAttribute(): ?float
    {
        if (! $this->duration_minutes) {
            return null;
        }

        return round($this->duration_minutes / 60, 2);
    }

    /**
     * Check if service requires special room
     */
    public function requiresSpecialRoom(): bool
    {
        return $this->requires_room || $this->requires_anesthesia;
    }

    /**
     * Get insurance reimbursement amount
     */
    public function getInsuranceReimbursementAmount(): ?float
    {
        if (! $this->insurance_reimbursement_rate) {
            return null;
        }

        return round($this->price_with_vat * ($this->insurance_reimbursement_rate / 100), 2);
    }

    /**
     * Get patient out-of-pocket amount
     */
    public function getPatientOutOfPocketAmount(): float
    {
        $reimbursement = $this->getInsuranceReimbursementAmount();

        if ($reimbursement) {
            return round($this->price_with_vat - $reimbursement, 2);
        }

        return $this->price_with_vat;
    }
}
