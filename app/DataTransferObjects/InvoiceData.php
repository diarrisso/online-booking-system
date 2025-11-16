<?php

namespace App\DataTransferObjects;

use Illuminate\Http\Request;

/**
 * Invoice Data Transfer Object
 *
 * Standardizes invoice data between request validation and model creation
 * Provides type safety and immutability
 *
 * Usage:
 * ```php
 * $invoiceData = InvoiceData::fromRequest($request);
 * $invoice = Invoice::create($invoiceData->toArray());
 * ```
 */
readonly class InvoiceData
{
    public function __construct(
        public int $patientId,
        public ?int $doctorId,
        public ?int $appointmentId,
        public float $subtotal,
        public float $taxRate,
        public float $discount,
        public ?string $discountCode,
        public \DateTime $issueDate,
        public \DateTime $dueDate,
        public ?int $insuranceId,
        public ?float $insuranceCoverage,
        public ?string $currency,
        public ?int $paymentTermsDays,
        public ?string $notes,
        public ?array $metadata,
    ) {}

    /**
     * Create DTO from validated request data
     */
    public static function fromRequest(Request $request): self
    {
        $validated = $request->validated();

        return new self(
            patientId: $validated['patient_id'],
            doctorId: $validated['doctor_id'] ?? null,
            appointmentId: $validated['appointment_id'] ?? null,
            subtotal: $validated['subtotal'],
            taxRate: $validated['tax_rate'] ?? config('invoices.default_tax_rate', 0),
            discount: $validated['discount'] ?? 0,
            discountCode: $validated['discount_code'] ?? null,
            issueDate: new \DateTime($validated['issue_date'] ?? 'now'),
            dueDate: new \DateTime($validated['due_date'] ?? '+30 days'),
            insuranceId: $validated['insurance_id'] ?? null,
            insuranceCoverage: $validated['insurance_coverage'] ?? null,
            currency: $validated['currency'] ?? config('invoices.default_currency', 'EUR'),
            paymentTermsDays: $validated['payment_terms_days'] ?? 30,
            notes: $validated['notes'] ?? null,
            metadata: $validated['metadata'] ?? null,
        );
    }

    /**
     * Convert DTO to array for model creation
     */
    public function toArray(): array
    {
        return [
            'patient_id' => $this->patientId,
            'doctor_id' => $this->doctorId,
            'appointment_id' => $this->appointmentId,
            'subtotal' => $this->subtotal,
            'tax_rate' => $this->taxRate,
            'discount' => $this->discount,
            'discount_code' => $this->discountCode,
            'issue_date' => $this->issueDate->format('Y-m-d'),
            'due_date' => $this->dueDate->format('Y-m-d'),
            'insurance_id' => $this->insuranceId,
            'insurance_coverage' => $this->insuranceCoverage,
            'currency' => $this->currency,
            'payment_terms_days' => $this->paymentTermsDays,
            'notes' => $this->notes,
            'metadata' => $this->metadata,
        ];
    }

    /**
     * Create DTO with default values for testing
     */
    public static function fake(array $overrides = []): self
    {
        return new self(
            patientId: $overrides['patientId'] ?? 1,
            doctorId: $overrides['doctorId'] ?? 1,
            appointmentId: $overrides['appointmentId'] ?? null,
            subtotal: $overrides['subtotal'] ?? 100.00,
            taxRate: $overrides['taxRate'] ?? 19.0,
            discount: $overrides['discount'] ?? 0.0,
            discountCode: $overrides['discountCode'] ?? null,
            issueDate: $overrides['issueDate'] ?? new \DateTime,
            dueDate: $overrides['dueDate'] ?? new \DateTime('+30 days'),
            insuranceId: $overrides['insuranceId'] ?? null,
            insuranceCoverage: $overrides['insuranceCoverage'] ?? null,
            currency: $overrides['currency'] ?? 'EUR',
            paymentTermsDays: $overrides['paymentTermsDays'] ?? 30,
            notes: $overrides['notes'] ?? null,
            metadata: $overrides['metadata'] ?? null,
        );
    }
}
