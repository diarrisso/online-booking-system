<?php

namespace App\Imports;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Prescription;
use Carbon\Carbon;

class PrescriptionsImport extends BaseImport
{
    protected function processRow(array $row): void
    {
        // Find patient by email
        $patient = Patient::whereHas('user', function ($q) use ($row) {
            $q->where('email', $row['email_patient']);
        })->first();

        if (! $patient) {
            throw new \Exception("Patient not found: {$row['email_patient']}");
        }

        // Find doctor by email
        $doctor = Doctor::whereHas('user', function ($q) use ($row) {
            $q->where('email', $row['email_medecin']);
        })->first();

        if (! $doctor) {
            throw new \Exception("Doctor not found: {$row['email_medecin']}");
        }

        // Parse medications (expecting JSON or simple string)
        $medications = [];
        if (isset($row['medicaments'])) {
            try {
                $medications = json_decode($row['medicaments'], true) ?? [];
            } catch (\Exception $e) {
                $medications = [
                    [
                        'name' => $row['medicaments'],
                        'dosage' => $row['posologie'] ?? '',
                        'frequency' => $row['frequence'] ?? '',
                        'duration' => $row['duree'] ?? '',
                    ],
                ];
            }
        }

        // Create prescription
        Prescription::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'prescription_date' => isset($row['date_prescription'])
                ? Carbon::parse($row['date_prescription'])
                : now(),
            'valid_until' => isset($row['valide_jusqu_au'])
                ? Carbon::parse($row['valide_jusqu_au'])
                : now()->addMonths(3),
            'medications' => $medications,
            'instructions' => $row['instructions'] ?? '',
            'notes' => $row['notes'] ?? null,
            'status' => $this->parsePrescriptionStatus($row['statut'] ?? 'active'),
        ]);
    }

    public function rules(): array
    {
        return [
            'email_patient' => 'required|email',
            'email_medecin' => 'required|email',
            'medicaments' => 'required',
            'date_prescription' => 'nullable|date',
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'email_patient.required' => "L'email du patient est obligatoire",
            'email_medecin.required' => 'L\'email du médecin est obligatoire',
            'medicaments.required' => 'Les médicaments sont obligatoires',
        ];
    }

    protected function parsePrescriptionStatus(string $status): string
    {
        $statusMap = [
            'active' => ['active', 'actif'],
            'completed' => ['completed', 'terminé', 'termine'],
            'cancelled' => ['cancelled', 'annulé', 'annule'],
            'expired' => ['expired', 'expiré', 'expire'],
        ];

        return $this->parseStatus($status, $statusMap);
    }
}
