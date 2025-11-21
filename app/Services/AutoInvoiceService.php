<?php

namespace App\Services;

use App\Models\ApplicationSettings;
use App\Models\Appointment;
use App\Models\Delivery;
use App\Models\EmergencyAdmission;
use App\Models\Hospitalization;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\OperatingRoomSchedule;
use App\Models\PricingDiscount;
use App\Models\ServicePricing;
use Illuminate\Support\Facades\DB;

class AutoInvoiceService
{
    private ApplicationSettings $settings;

    public function __construct()
    {
        $this->settings = ApplicationSettings::first() ?? new ApplicationSettings;
    }

    /**
     * Generate invoice from appointment automatically
     */
    public function generateFromAppointment(Appointment $appointment, ?string $discountCode = null): ?Invoice
    {
        // Check if auto invoice generation is enabled
        if (! $this->settings->auto_invoice_generation) {
            return null;
        }

        return DB::transaction(function () use ($appointment, $discountCode) {
            // Get pricing from appointment type
            $pricing = $this->getPricingForAppointment($appointment);

            if (! $pricing) {
                throw new \Exception('No pricing configured for this appointment type');
            }

            // Get base price (with doctor override if exists)
            $basePrice = $pricing->getPriceForDoctor($appointment->doctor);
            $vatRate = $pricing->getVatRateForDoctor($appointment->doctor);

            // Create invoice
            $invoice = Invoice::create([
                'patient_id' => $appointment->patient_id,
                'doctor_id' => $appointment->doctor_id,
                'appointment_id' => $appointment->id,
                'invoice_number' => $this->generateInvoiceNumber(),
                'issue_date' => now(),
                'due_date' => now()->addDays($this->settings->payment_terms_days ?? 30),
                'currency' => $this->settings->currency,
                'payment_terms_days' => $this->settings->payment_terms_days ?? 30,
                'subtotal' => $basePrice,
                'tax_rate' => $vatRate,
                'tax_amount' => round($basePrice * ($vatRate / 100), 2),
                'total' => round($basePrice * (1 + $vatRate / 100), 2),
                'payment_status' => $this->settings->require_payment_before_consultation ? 'pending' : 'paid',
                'paid_amount' => $this->settings->require_payment_before_consultation ? 0 : round($basePrice * (1 + $vatRate / 100), 2),
                'notes' => "Consultation du {$appointment->appointment_date->format('d/m/Y')} avec Dr. {$appointment->doctor->full_name}",
            ]);

            // Create invoice item
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'description' => $pricing->service_name,
                'service_code' => $pricing->service_code,
                'quantity' => 1,
                'unit_price' => $basePrice,
                'tax_rate' => $vatRate,
                'tax_amount' => round($basePrice * ($vatRate / 100), 2),
                'total' => round($basePrice * (1 + $vatRate / 100), 2),
            ]);

            // Apply discount if provided
            if ($discountCode) {
                $this->applyDiscount($invoice, $discountCode);
            }

            // Link to appointment
            $appointment->update(['invoice_id' => $invoice->id]);

            return $invoice->fresh();
        });
    }

    /**
     * Generate invoice from hospitalization
     */
    public function generateFromHospitalization(Hospitalization $hospitalization): Invoice
    {
        return DB::transaction(function () use ($hospitalization) {
            // Get room daily rate
            $dailyRate = $hospitalization->room->daily_rate ?? 0;
            $days = $hospitalization->calculateLengthOfStay();
            $subtotal = $dailyRate * $days;

            $vatRate = $this->settings->getVatRate('hospitalization');

            $invoice = Invoice::create([
                'patient_id' => $hospitalization->patient_id,
                'doctor_id' => $hospitalization->admitting_doctor_id,
                'invoice_number' => $this->generateInvoiceNumber(),
                'issue_date' => now(),
                'due_date' => now()->addDays(30),
                'currency' => $this->settings->currency,
                'subtotal' => $subtotal,
                'tax_rate' => $vatRate,
                'tax_amount' => round($subtotal * ($vatRate / 100), 2),
                'total' => round($subtotal * (1 + $vatRate / 100), 2),
                'payment_status' => 'pending',
                'paid_amount' => 0,
                'notes' => "Hospitalisation du {$hospitalization->admission_datetime->format('d/m/Y')} au {$hospitalization->discharge_datetime->format('d/m/Y')}",
            ]);

            // Add hospitalization item
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'description' => "Hospitalisation - Chambre {$hospitalization->room->full_name}",
                'service_code' => 'HOSP-ROOM',
                'quantity' => $days,
                'unit_price' => $dailyRate,
                'tax_rate' => $vatRate,
                'tax_amount' => round($subtotal * ($vatRate / 100), 2),
                'total' => round($subtotal * (1 + $vatRate / 100), 2),
            ]);

            $hospitalization->update(['invoice_id' => $invoice->id]);

            return $invoice->fresh();
        });
    }

    /**
     * Generate invoice from surgery
     */
    public function generateFromSurgery(OperatingRoomSchedule $surgery): Invoice
    {
        return DB::transaction(function () use ($surgery) {
            // Find surgery pricing
            $pricing = ServicePricing::where('service_category', 'surgery')
                ->where('service_name', 'LIKE', '%'.$surgery->operation_type.'%')
                ->active()
                ->first();

            if (! $pricing) {
                // Fallback to generic surgery pricing
                $pricing = ServicePricing::where('service_category', 'surgery')
                    ->active()
                    ->first();
            }

            $basePrice = $pricing ? $pricing->getPriceForDoctor($surgery->surgeon) : $surgery->cost;
            $vatRate = $pricing ? $pricing->getVatRateForDoctor($surgery->surgeon) : $this->settings->default_vat_rate;

            // Add room cost if applicable
            $roomCost = 0;
            if ($surgery->operatingRoom->hourly_rate) {
                $hours = ceil($surgery->actual_duration_minutes / 60);
                $roomCost = $surgery->operatingRoom->hourly_rate * $hours;
            }

            $subtotal = $basePrice + $roomCost;

            $invoice = Invoice::create([
                'patient_id' => $surgery->patient_id,
                'invoice_number' => $this->generateInvoiceNumber(),
                'issue_date' => now(),
                'due_date' => now()->addDays(30),
                'currency' => $this->settings->currency,
                'subtotal' => $subtotal,
                'tax_rate' => $vatRate,
                'tax_amount' => round($subtotal * ($vatRate / 100), 2),
                'total' => round($subtotal * (1 + $vatRate / 100), 2),
                'payment_status' => 'pending',
                'notes' => "Intervention chirurgicale - {$surgery->operation_type}",
            ]);

            // Surgery item
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'description' => $surgery->operation_type,
                'service_code' => $pricing?->service_code ?? 'SURG-CUSTOM',
                'quantity' => 1,
                'unit_price' => $basePrice,
                'tax_rate' => $vatRate,
                'tax_amount' => round($basePrice * ($vatRate / 100), 2),
                'total' => round($basePrice * (1 + $vatRate / 100), 2),
            ]);

            // Room item if applicable
            if ($roomCost > 0) {
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'description' => "Salle d'opération - {$surgery->operatingRoom->name}",
                    'service_code' => 'OR-ROOM',
                    'quantity' => ceil($surgery->actual_duration_minutes / 60),
                    'unit_price' => $surgery->operatingRoom->hourly_rate,
                    'tax_rate' => $vatRate,
                    'tax_amount' => round($roomCost * ($vatRate / 100), 2),
                    'total' => round($roomCost * (1 + $vatRate / 100), 2),
                ]);
            }

            return $invoice->fresh();
        });
    }

    /**
     * Generate invoice from delivery
     */
    public function generateFromDelivery(Delivery $delivery): Invoice
    {
        return DB::transaction(function () use ($delivery) {
            // Find delivery pricing based on type
            $serviceCode = match ($delivery->delivery_type) {
                'cesarean', 'emergency_cesarean' => 'DEL-002',
                default => 'DEL-001'
            };

            $pricing = ServicePricing::where('service_code', $serviceCode)
                ->orWhere('service_category', 'delivery')
                ->active()
                ->first();

            $basePrice = $pricing ? $pricing->getPriceForDoctor($delivery->doctor) : $delivery->deliveryRoom->base_rate;
            $vatRate = $pricing ? $pricing->vat_rate : $this->settings->default_vat_rate;

            // Extra charges for epidural
            $extraCharges = 0;
            if ($delivery->had_epidural) {
                $extraCharges += 200; // Example epidural cost
            }

            // Extra for twins/triplets
            if ($delivery->pregnancy_type !== 'single') {
                $extraCharges += 500;
            }

            $subtotal = $basePrice + $extraCharges;

            $invoice = Invoice::create([
                'patient_id' => $delivery->patient_id,
                'invoice_number' => $this->generateInvoiceNumber(),
                'issue_date' => now(),
                'due_date' => now()->addDays(30),
                'currency' => $this->settings->currency,
                'subtotal' => $subtotal,
                'tax_rate' => $vatRate,
                'tax_amount' => round($subtotal * ($vatRate / 100), 2),
                'total' => round($subtotal * (1 + $vatRate / 100), 2),
                'payment_status' => 'pending',
                'notes' => 'Accouchement - '.ucfirst($delivery->delivery_type),
            ]);

            // Main delivery item
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'description' => $pricing?->service_name ?? 'Accouchement',
                'service_code' => $pricing?->service_code ?? 'DEL-001',
                'quantity' => 1,
                'unit_price' => $basePrice,
                'tax_rate' => $vatRate,
                'tax_amount' => round($basePrice * ($vatRate / 100), 2),
                'total' => round($basePrice * (1 + $vatRate / 100), 2),
            ]);

            $delivery->update(['total_cost' => $invoice->total_amount]);

            return $invoice->fresh();
        });
    }

    /**
     * Generate invoice from emergency admission
     */
    public function generateFromEmergency(EmergencyAdmission $emergency): Invoice
    {
        return DB::transaction(function () use ($emergency) {
            $pricing = ServicePricing::where('service_category', 'emergency')
                ->active()
                ->first();

            // Priority affects pricing
            $multiplier = match ($emergency->triage_level) {
                'immediate' => 2.0,
                'very_urgent' => 1.5,
                'urgent' => 1.2,
                default => 1.0
            };

            $basePrice = $pricing ? $pricing->base_price * $multiplier : 100;
            $vatRate = $pricing?->vat_rate ?? $this->settings->default_vat_rate;

            $invoice = Invoice::create([
                'patient_id' => $emergency->patient_id,
                'invoice_number' => $this->generateInvoiceNumber(),
                'issue_date' => now(),
                'due_date' => now()->addDays(30),
                'currency' => $this->settings->currency,
                'subtotal' => $basePrice,
                'tax_rate' => $vatRate,
                'tax_amount' => round($basePrice * ($vatRate / 100), 2),
                'total' => round($basePrice * (1 + $vatRate / 100), 2),
                'payment_status' => 'pending',
                'notes' => "Urgence - Niveau {$emergency->triage_level}",
            ]);

            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'description' => $pricing?->service_name ?? 'Consultation urgence',
                'service_code' => $pricing?->service_code ?? 'CONS-URG',
                'quantity' => 1,
                'unit_price' => $basePrice,
                'tax_rate' => $vatRate,
                'tax_amount' => round($basePrice * ($vatRate / 100), 2),
                'total' => round($basePrice * (1 + $vatRate / 100), 2),
            ]);

            $emergency->update(['total_cost' => $invoice->total_amount]);

            return $invoice->fresh();
        });
    }

    /**
     * Get pricing for appointment
     */
    private function getPricingForAppointment(Appointment $appointment): ?ServicePricing
    {
        // Try to get pricing from appointment type
        if ($appointment->appointmentType) {
            $pricing = $appointment->appointmentType->servicePricings()
                ->wherePivot('is_default', true)
                ->active()
                ->first();

            if ($pricing) {
                return $pricing;
            }
        }

        // Fallback to general consultation
        return ServicePricing::where('service_category', 'consultation')
            ->active()
            ->first();
    }

    /**
     * Apply discount to invoice
     */
    private function applyDiscount(Invoice $invoice, string $discountCode): void
    {
        $discount = PricingDiscount::where('discount_code', $discountCode)
            ->available()
            ->first();

        if (! $discount) {
            return;
        }

        if (! $discount->canUse($invoice->total_amount)) {
            return;
        }

        $discountAmount = $discount->calculateDiscount($invoice->subtotal);

        $newSubtotal = $invoice->subtotal - $discountAmount;
        $newTaxAmount = round($newSubtotal * ($invoice->tax_rate / 100), 2);
        $newTotal = $newSubtotal + $newTaxAmount;

        $invoice->update([
            'discount_code' => $discountCode,
            'discount_amount' => $discountAmount,
            'subtotal' => $newSubtotal,
            'tax_amount' => $newTaxAmount,
            'total' => $newTotal,
        ]);

        $discount->use();
    }

    /**
     * Generate unique invoice number
     */
    private function generateInvoiceNumber(): string
    {
        $year = now()->year;
        $lastInvoice = Invoice::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        $number = $lastInvoice ? ((int) substr($lastInvoice->invoice_number, -5)) + 1 : 1;

        return sprintf('INV-%s-%05d', $year, $number);
    }

    /**
     * Recalculate invoice totals
     */
    public function recalculateInvoice(Invoice $invoice): Invoice
    {
        $items = $invoice->items;

        $subtotal = $items->sum('unit_price') * $items->sum('quantity');
        $taxAmount = $items->sum('tax_amount');
        $total = $items->sum('total');

        $invoice->update([
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'total' => $total,
        ]);

        return $invoice->fresh();
    }
}
