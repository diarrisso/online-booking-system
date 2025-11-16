<?php

namespace App\Actions\Prescriptions;

use App\DataTransferObjects\PrescriptionData;
use App\Models\Prescription;
use App\Services\PdfGeneratorService;
use Illuminate\Support\Facades\DB;

/**
 * Create Prescription Action
 *
 * Handles all logic for creating a new prescription
 *
 * Usage:
 * ```php
 * public function store(StorePrescriptionRequest $request, CreatePrescriptionAction $action)
 * {
 *     $prescriptionData = PrescriptionData::fromRequest($request);
 *     $prescription = $action->execute($prescriptionData, auth()->id());
 *
 *     return redirect()->route('admin.prescriptions.show', $prescription);
 * }
 * ```
 */
class CreatePrescriptionAction
{
    public function __construct(
        protected PdfGeneratorService $pdfService
    ) {}

    /**
     * Execute the action
     *
     * @param  PrescriptionData  $data  The prescription data
     * @param  int  $createdBy  User ID creating the prescription
     * @param  string  $locale  PDF generation locale (fr, de, en)
     *
     * @throws \Exception
     */
    public function execute(
        PrescriptionData $data,
        int $createdBy,
        string $locale = 'fr'
    ): Prescription {
        // Validate narcotic prescriptions
        if ($data->hasNarcotics() && ! $data->requiresIdVerification) {
            throw new \InvalidArgumentException('Narcotic prescriptions require ID verification');
        }

        return DB::transaction(function () use ($data, $createdBy, $locale) {
            // Create prescription
            $prescription = Prescription::create([
                ...$data->toArray(),
                'created_by' => $createdBy,
                'status' => 'active',
            ]);

            // Generate PDF
            $this->pdfService->generatePrescriptionPdf($prescription, $locale);

            // Log activity
            activity()
                ->causedBy($createdBy)
                ->performedOn($prescription)
                ->withProperties([
                    'medication_count' => $data->getMedicationCount(),
                    'is_narcotic' => $data->hasNarcotics(),
                ])
                ->log('Prescription created');

            // Send notification to patient (optional)
            // $prescription->patient->notify(new PrescriptionReadyNotification($prescription));

            return $prescription->fresh();
        });
    }

    /**
     * Renew an existing prescription
     */
    public function renew(
        Prescription $originalPrescription,
        int $createdBy,
        string $locale = 'fr'
    ): Prescription {
        if (! $originalPrescription->is_renewable) {
            throw new \InvalidArgumentException('This prescription is not renewable');
        }

        return DB::transaction(function () use ($originalPrescription, $createdBy, $locale) {
            // Replicate prescription
            $newPrescription = $originalPrescription->replicate();
            $newPrescription->prescription_number = null; // Auto-generated
            $newPrescription->prescription_date = now();
            $newPrescription->valid_until = now()->addMonths(3);
            $newPrescription->prescription_type = 'renewal';
            $newPrescription->renewal_count = ($originalPrescription->renewal_count ?? 0) + 1;
            $newPrescription->status = 'active';
            $newPrescription->dispensed_at = null;
            $newPrescription->dispensed_by = null;
            $newPrescription->created_by = $createdBy;
            $newPrescription->save();

            // Generate PDF
            $this->pdfService->generatePrescriptionPdf($newPrescription, $locale);

            return $newPrescription;
        });
    }
}
