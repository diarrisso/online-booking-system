<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationSettings extends Model
{
    use HasFactory;

    protected $fillable = [
        // Basic facility info
        'facility_type',
        'facility_name',
        'country_code',
        'currency',
        'timezone',
        'language',
        'enabled_languages',
        'default_vat_rate',
        'vat_rates',

        // Feature flags
        'enable_hospitalizations',
        'enable_operating_rooms',
        'enable_delivery_rooms',
        'enable_emergency_rooms',
        'enable_german_insurance',
        'enable_inventory',
        'auto_invoice_generation',
        'require_payment_before_consultation',

        // Appointment settings
        'appointment_duration_default',
        'max_appointments_per_day',
        'payment_terms_days',
        'business_hours',

        // Notifications & Communication
        'sms_reminders_enabled',
        'sms_reminder_hours_before',
        'email_reminders_enabled',
        'email_reminder_hours_before',
        'whatsapp_notifications_enabled',
        'default_email_signature',
        'sms_provider',
        'notification_templates',

        // Online Booking
        'allow_online_booking',
        'min_booking_notice_hours',
        'max_booking_advance_days',
        'cancellation_notice_hours',
        'overbooking_limit',
        'buffer_between_appointments',
        'require_phone_verification',
        'allow_guest_booking',
        'booking_form_fields',

        // Documents
        'logo_url',
        'prescription_header_text',
        'prescription_footer_text',
        'invoice_header_text',
        'invoice_footer_text',
        'certificate_header_text',
        'default_print_copies',
        'paper_size',
        'letterhead_settings',

        // Automation
        'auto_send_appointment_confirmation',
        'auto_send_appointment_reminder',
        'auto_create_patient_record',
        'auto_archive_old_records',
        'auto_archive_after_days',
        'require_consent_before_appointment',
        'auto_generate_invoice_number',
        'invoice_number_prefix',
        'invoice_number_format',

        // Financial
        'late_payment_fee_percent',
        'payment_reminder_days',
        'accepted_payment_methods',
        'default_discount_percent',
        'bank_account_iban',
        'bank_account_bic',
        'bank_account_name',

        // Security
        'session_timeout_minutes',
        'require_2fa_for_staff',
        'data_retention_years',
        'audit_log_enabled',
        'gdpr_consent_required',

        'metadata',
    ];

    protected $casts = [
        // Arrays/JSON
        'enabled_languages' => 'array',
        'vat_rates' => 'array',
        'business_hours' => 'array',
        'notification_templates' => 'array',
        'booking_form_fields' => 'array',
        'letterhead_settings' => 'array',
        'accepted_payment_methods' => 'array',
        'metadata' => 'array',

        // Decimals
        'default_vat_rate' => 'decimal:2',
        'late_payment_fee_percent' => 'decimal:2',
        'default_discount_percent' => 'decimal:2',

        // Integers
        'appointment_duration_default' => 'integer',
        'max_appointments_per_day' => 'integer',
        'payment_terms_days' => 'integer',
        'sms_reminder_hours_before' => 'integer',
        'email_reminder_hours_before' => 'integer',
        'min_booking_notice_hours' => 'integer',
        'max_booking_advance_days' => 'integer',
        'cancellation_notice_hours' => 'integer',
        'overbooking_limit' => 'integer',
        'buffer_between_appointments' => 'integer',
        'default_print_copies' => 'integer',
        'auto_archive_after_days' => 'integer',
        'payment_reminder_days' => 'integer',
        'session_timeout_minutes' => 'integer',
        'data_retention_years' => 'integer',

        // Booleans
        'enable_hospitalizations' => 'boolean',
        'enable_operating_rooms' => 'boolean',
        'enable_delivery_rooms' => 'boolean',
        'enable_emergency_rooms' => 'boolean',
        'enable_german_insurance' => 'boolean',
        'enable_inventory' => 'boolean',
        'auto_invoice_generation' => 'boolean',
        'require_payment_before_consultation' => 'boolean',
        'sms_reminders_enabled' => 'boolean',
        'email_reminders_enabled' => 'boolean',
        'whatsapp_notifications_enabled' => 'boolean',
        'allow_online_booking' => 'boolean',
        'require_phone_verification' => 'boolean',
        'allow_guest_booking' => 'boolean',
        'auto_send_appointment_confirmation' => 'boolean',
        'auto_send_appointment_reminder' => 'boolean',
        'auto_create_patient_record' => 'boolean',
        'auto_archive_old_records' => 'boolean',
        'require_consent_before_appointment' => 'boolean',
        'auto_generate_invoice_number' => 'boolean',
        'require_2fa_for_staff' => 'boolean',
        'audit_log_enabled' => 'boolean',
        'gdpr_consent_required' => 'boolean',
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
