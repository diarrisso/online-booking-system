<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationSettings extends Model
{
    use HasFactory;

    protected $fillable = [
        'facility_type',
        'facility_name',
        'country_code',
        'currency',
        'timezone',
        'language',
        'enabled_languages',
        'default_vat_rate',
        'vat_rates',
        'enable_hospitalizations',
        'enable_operating_rooms',
        'enable_delivery_rooms',
        'enable_emergency_rooms',
        'enable_german_insurance',
        'enable_inventory',
        'auto_invoice_generation',
        'require_payment_before_consultation',
        'appointment_duration_default',
        'max_appointments_per_day',
        'business_hours',
        'metadata',
    ];

    protected $casts = [
        'enabled_languages' => 'array',
        'default_vat_rate' => 'decimal:2',
        'vat_rates' => 'array',
        'enable_hospitalizations' => 'boolean',
        'enable_operating_rooms' => 'boolean',
        'enable_delivery_rooms' => 'boolean',
        'enable_emergency_rooms' => 'boolean',
        'enable_german_insurance' => 'boolean',
        'enable_inventory' => 'boolean',
        'auto_invoice_generation' => 'boolean',
        'require_payment_before_consultation' => 'boolean',
        'appointment_duration_default' => 'integer',
        'max_appointments_per_day' => 'integer',
        'business_hours' => 'array',
        'metadata' => 'array',
    ];

    /**
     * Get the singleton instance
     */
    public static function current(): ?self
    {
        return self::first();
    }

    /**
     * Create or update settings (singleton pattern)
     */
    public static function updateSettings(array $data): self
    {
        $settings = self::first();

        if ($settings) {
            $settings->update($data);
        } else {
            $settings = self::create($data);
        }

        return $settings;
    }

    /**
     * Check if facility is a clinic
     */
    public function isClinic(): bool
    {
        return $this->facility_type === 'clinic';
    }

    /**
     * Check if facility is a private practice (cabinet)
     */
    public function isPrivatePractice(): bool
    {
        return $this->facility_type === 'private_practice';
    }

    /**
     * Check if hospitalizations are enabled
     */
    public function hospitalizationsEnabled(): bool
    {
        return $this->enable_hospitalizations && $this->isClinic();
    }

    /**
     * Check if operating rooms are enabled
     */
    public function operatingRoomsEnabled(): bool
    {
        return $this->enable_operating_rooms && $this->isClinic();
    }

    /**
     * Check if delivery rooms are enabled
     */
    public function deliveryRoomsEnabled(): bool
    {
        return $this->enable_delivery_rooms && $this->isClinic();
    }

    /**
     * Check if emergency rooms are enabled
     */
    public function emergencyRoomsEnabled(): bool
    {
        return $this->enable_emergency_rooms && $this->isClinic();
    }

    /**
     * Get VAT rate for a specific category
     */
    public function getVatRate(string $category = 'default'): float
    {
        if ($this->vat_rates && isset($this->vat_rates[$category])) {
            return $this->vat_rates[$category];
        }

        return $this->default_vat_rate;
    }

    /**
     * Calculate price with VAT
     */
    public function calculatePriceWithVat(float $basePrice, ?string $category = null): float
    {
        $vatRate = $category ? $this->getVatRate($category) : $this->default_vat_rate;

        return round($basePrice * (1 + $vatRate / 100), 2);
    }

    /**
     * Get facility type label
     */
    public function getFacilityTypeLabelAttribute(): string
    {
        return match ($this->facility_type) {
            'clinic' => 'Clinique',
            'private_practice' => 'Cabinet médical',
            default => ucfirst($this->facility_type)
        };
    }

    /**
     * Get country name from code
     */
    public function getCountryNameAttribute(): string
    {
        $countries = [
            'DE' => 'Allemagne',
            'FR' => 'France',
            'GN' => 'Guinée',
            'BE' => 'Belgique',
            'CH' => 'Suisse',
            'LU' => 'Luxembourg',
        ];

        return $countries[$this->country_code] ?? $this->country_code;
    }

    /**
     * Check if a language is enabled
     */
    public function isLanguageEnabled(string $language): bool
    {
        return in_array($language, $this->enabled_languages);
    }

    /**
     * Get business hours for a specific day
     */
    public function getBusinessHours(string $day): ?array
    {
        return $this->business_hours[$day] ?? null;
    }

    /**
     * Check if facility is open on a specific day
     */
    public function isOpenOn(string $day): bool
    {
        $hours = $this->getBusinessHours($day);

        return $hours && ($hours['is_open'] ?? false);
    }
}
