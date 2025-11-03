<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Invoice;
use Carbon\Carbon;

class InvoiceAutoGenerationService
{
    /**
     * Generate invoice automatically from appointment
     */
    public function generateFromAppointment(Appointment $appointment): Invoice
    {
        // Load necessary relationships
        $appointment->load(['appointmentType.servicePricings', 'patient', 'doctor', 'insurance']);

        // Calculate pricing from appointment type
        $pricing = $appointment->appointmentType->calculateTotalPrice($appointment->doctor_id);

        // Calculate insurance coverage if applicable
        $insuranceCoverage = 0;
        $patientResponsibility = $pricing['total'];

        if ($appointment->insurance_id && $appointment->insurance) {
            foreach ($pricing['services'] as $service) {
                if ($service->insurance_reimbursement_rate) {
                    $serviceTotal = $service->base_price * ($service->pivot->quantity ?? 1);
                    $serviceTotalWithVat = $serviceTotal * (1 + $service->vat_rate / 100);
                    $insuranceCoverage += $serviceTotalWithVat * ($service->insurance_reimbursement_rate / 100);
                }
            }
            $patientResponsibility = $pricing['total'] - $insuranceCoverage;
        }

        // Generate unique invoice number
        $invoiceNumber = $this->generateInvoiceNumber();

        // Create invoice
        $invoice = Invoice::create([
            'invoice_number' => $invoiceNumber,
            'patient_id' => $appointment->patient_id,
            'appointment_id' => $appointment->id,
            'doctor_id' => $appointment->doctor_id,
            'insurance_id' => $appointment->insurance_id,
            'subtotal' => $pricing['subtotal'],
            'tax_rate' => $this->calculateAverageTaxRate($pricing['services']),
            'tax_amount' => $pricing['vat_amount'],
            'discount' => 0,
            'discount_amount' => 0,
            'total' => $pricing['total'],
            'insurance_coverage' => round($insuranceCoverage, 2),
            'patient_responsibility' => round($patientResponsibility, 2),
            'currency' => 'EUR',
            'payment_status' => 'unpaid',
            'paid_amount' => 0,
            'balance' => $pricing['total'],
            'issue_date' => Carbon::today(),
            'due_date' => Carbon::today()->addDays(30),
            'payment_terms_days' => 30,
            'notes' => $this->generateInvoiceNotes($appointment),
            'created_by' => auth()->id(),
            'metadata' => [
                'appointment_type' => $appointment->appointmentType->name,
                'services' => $pricing['services']->map(function ($service) {
                    return [
                        'service_code' => $service->service_code,
                        'service_name' => $service->service_name,
                        'quantity' => $service->pivot->quantity ?? 1,
                        'unit_price' => $service->base_price,
                        'vat_rate' => $service->vat_rate,
                        'total' => $service->base_price * ($service->pivot->quantity ?? 1) * (1 + $service->vat_rate / 100),
                    ];
                })->toArray(),
            ],
        ]);

        return $invoice;
    }

    /**
     * Generate unique invoice number
     */
    private function generateInvoiceNumber(): string
    {
        $year = date('Y');
        $month = date('m');

        // Count invoices this month
        $count = Invoice::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->count() + 1;

        return sprintf('INV-%s%s-%04d', $year, $month, $count);
    }

    /**
     * Calculate average tax rate from services
     */
    private function calculateAverageTaxRate($services): float
    {
        if ($services->isEmpty()) {
            return 0;
        }

        $totalAmount = 0;
        $totalTax = 0;

        foreach ($services as $service) {
            $quantity = $service->pivot->quantity ?? 1;
            $amount = $service->base_price * $quantity;
            $tax = $amount * ($service->vat_rate / 100);

            $totalAmount += $amount;
            $totalTax += $tax;
        }

        if ($totalAmount == 0) {
            return 0;
        }

        return round(($totalTax / $totalAmount) * 100, 2);
    }

    /**
     * Generate invoice notes
     */
    private function generateInvoiceNotes(Appointment $appointment): string
    {
        $notes = 'Facture générée automatiquement pour le rendez-vous du '.
            Carbon::parse($appointment->appointment_date)->format('d/m/Y à H:i')."\n";

        $notes .= 'Type de rendez-vous: '.$appointment->appointmentType->name."\n";

        if ($appointment->reason) {
            $notes .= 'Motif: '.$appointment->reason;
        }

        return $notes;
    }

    /**
     * Update invoice when appointment is completed
     */
    public function markInvoiceAsReadyForPayment(Invoice $invoice): Invoice
    {
        $invoice->update([
            'payment_status' => 'pending',
            'notes' => ($invoice->notes ?? '')."\n\nConsultation terminée le ".now()->format('d/m/Y à H:i'),
        ]);

        return $invoice;
    }

    /**
     * Check if appointment has invoice
     */
    public function hasInvoice(Appointment $appointment): bool
    {
        return Invoice::where('appointment_id', $appointment->id)->exists();
    }

    /**
     * Get or create invoice for appointment
     */
    public function getOrCreateInvoice(Appointment $appointment): Invoice
    {
        $invoice = Invoice::where('appointment_id', $appointment->id)->first();

        if (! $invoice) {
            $invoice = $this->generateFromAppointment($appointment);
        }

        return $invoice;
    }
}
