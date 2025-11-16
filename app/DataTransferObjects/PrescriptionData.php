<?php

namespace App\DataTransferObjects;

use Illuminate\Http\Request;

/**
 * Prescription Data Transfer Object
 *
 * Standardizes prescription data between request validation and model creation
 *
 * Usage:
 * ```php
 * $prescriptionData = PrescriptionData::fromRequest($request);
 * $prescription = Prescription::create($prescriptionData->toArray());
 * ```
 */
readonly class PrescriptionData
{
    public function __construct(
        public int $patientId,
        public int $doctorId,
        public ?int $medicalRecordId,
        public ?int $appointmentId,
        public \DateTime $prescriptionDate,
        public \DateTime $validUntil,
        public array $medications,
        public ?string $generalInstructions,
        public ?string $warnings,
        public bool $isRenewable,
        public string $prescriptionType,
        public bool $requiresIdVerification,
        public bool $isNarcotic,
        public ?array $controlledSubstanceDetails,
    ) {}

    /**
     * Create DTO from validated request data
     */
    public static function fromRequest(Request $request): self
    {
        $validated = $request->validated();

        return new self(
            patientId: $validated['patient_id'],
            doctorId: $validated['doctor_id'],
            medicalRecordId: $validated['medical_record_id'] ?? null,
            appointmentId: $validated['appointment_id'] ?? null,
            prescriptionDate: new \DateTime($validated['prescription_date'] ?? 'now'),
            validUntil: new \DateTime($validated['valid_until'] ?? '+3 months'),
            medications: $validated['medications'] ?? [],
            generalInstructions: $validated['general_instructions'] ?? null,
            warnings: $validated['warnings'] ?? null,
            isRenewable: $validated['is_renewable'] ?? true,
            prescriptionType: $validated['prescription_type'] ?? 'initial',
            requiresIdVerification: $validated['requires_id_verification'] ?? false,
            isNarcotic: $validated['is_narcotic'] ?? false,
            controlledSubstanceDetails: $validated['controlled_substance_details'] ?? null,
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
            'medical_record_id' => $this->medicalRecordId,
            'appointment_id' => $this->appointmentId,
            'prescription_date' => $this->prescriptionDate->format('Y-m-d'),
            'valid_until' => $this->validUntil->format('Y-m-d'),
            'medications' => $this->medications,
            'general_instructions' => $this->generalInstructions,
            'warnings' => $this->warnings,
            'is_renewable' => $this->isRenewable,
            'prescription_type' => $this->prescriptionType,
            'requires_id_verification' => $this->requiresIdVerification,
            'is_narcotic' => $this->isNarcotic,
            'controlled_substance_details' => $this->controlledSubstanceDetails,
        ];
    }

    /**
     * Check if prescription contains narcotics
     */
    public function hasNarcotics(): bool
    {
        return $this->isNarcotic;
    }

    /**
     * Get medication count
     */
    public function getMedicationCount(): int
    {
        return count($this->medications);
    }
}
