<?php

namespace App\Imports;

use App\Models\Appointment;
use App\Models\Consultation;
use Carbon\Carbon;

class ConsultationsImport extends BaseImport
{
    protected function processRow(array $row): void
    {
        // Find appointment by reference or skip
        if (! isset($row['appointment_id'])) {
            throw new \Exception('Missing appointment_id');
        }

        $appointment = Appointment::find($row['appointment_id']);

        if (! $appointment) {
            throw new \Exception("Appointment not found: {$row['appointment_id']}");
        }

        // Create consultation
        Consultation::create([
            'appointment_id' => $appointment->id,
            'patient_id' => $appointment->patient_id,
            'doctor_id' => $appointment->doctor_id,
            'consultation_date' => isset($row['date_consultation'])
                ? Carbon::parse($row['date_consultation'])
                : now(),
            'chief_complaint' => $row['motif_principal'] ?? '',
            'diagnosis' => $row['diagnostic'] ?? '',
            'treatment_plan' => $row['plan_traitement'] ?? '',
            'notes' => $row['notes'] ?? null,
            'status' => $this->parseConsultationStatus($row['statut'] ?? 'completed'),
        ]);
    }

    public function rules(): array
    {
        return [
            'appointment_id' => 'required|integer',
            'diagnostic' => 'nullable|string',
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'appointment_id.required' => "L'ID du rendez-vous est obligatoire",
        ];
    }

    protected function parseConsultationStatus(string $status): string
    {
        $statusMap = [
            'in_progress' => ['in_progress', 'en_cours'],
            'completed' => ['completed', 'terminé', 'termine'],
            'cancelled' => ['cancelled', 'annulé', 'annule'],
        ];

        return $this->parseStatus($status, $statusMap);
    }
}
