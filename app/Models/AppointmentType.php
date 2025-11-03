<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppointmentType extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'duration',
        'description',
    ];

    /**
     * Get service pricings for this appointment type
     */
    public function servicePricings(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(ServicePricing::class, 'appointment_type_service_pricing')
            ->withPivot('is_default', 'quantity')
            ->withTimestamps();
    }

    /**
     * Get default service pricing
     */
    public function getDefaultPricing(): ?ServicePricing
    {
        return $this->servicePricings()
            ->wherePivot('is_default', true)
            ->first();
    }

    /**
     * Calculate total price for this appointment type
     */
    public function calculateTotalPrice(?int $doctorId = null): array
    {
        $services = $this->servicePricings()->get();
        $subtotal = 0;
        $vatAmount = 0;

        foreach ($services as $service) {
            $quantity = $service->pivot->quantity ?? 1;
            $price = $service->base_price * $quantity;
            $vat = ($price * $service->vat_rate) / 100;

            $subtotal += $price;
            $vatAmount += $vat;
        }

        return [
            'subtotal' => round($subtotal, 2),
            'vat_amount' => round($vatAmount, 2),
            'total' => round($subtotal + $vatAmount, 2),
            'services' => $services,
        ];
    }

    public function appointments(): HasMany|AppointmentType
    {
        return $this->hasMany(Appointment::class);
    }

    public function insurances(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Insurance::class.'insurance_appointment_type')->withPivot('is_covered', 'coverage_percentage', 'patient_cost', 'notes')
            ->withTimestamps();
    }

    public function isCoveredBy(Insurance $insurance)
    {
        $pivot = $this->insurances()
            ->where('insurance_id', $insurance->id)
            ->first()?->pivot;

        return $pivot && (bool) $pivot->is_covered;
    }

    public function getPatientCost(Insurance $insurance)
    {
        $pivot = $this->insurances()
            ->where('insurance_id', $insurance->id)
            ->first()?->pivot;

        return $pivot ? $pivot->patient_cost : null;
    }
}
