<?php

namespace App\Imports;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Carbon\Carbon;

class AppointmentsImport extends BaseImport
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

        // Create appointment
        Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'appointment_date' => Carbon::parse($row['date_rendez_vous']),
            'start_time' => $row['heure_debut'] ?? '09:00',
            'end_time' => $row['heure_fin'] ?? '09:30',
            'status' => $this->parseAppointmentStatus($row['statut'] ?? 'scheduled'),
            'reason' => $row['motif'] ?? '',
            'notes' => $row['notes'] ?? null,
            'type' => $row['type'] ?? 'consultation',
        ]);
    }

    public function rules(): array
    {
        return [
            'email_patient' => 'required|email',
            'email_medecin' => 'required|email',
            'date_rendez_vous' => 'required|date',
            'heure_debut' => 'nullable|date_format:H:i',
            'heure_fin' => 'nullable|date_format:H:i',
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'email_patient.required' => "L'email du patient est obligatoire",
            'email_medecin.required' => 'L\'email du médecin est obligatoire',
            'date_rendez_vous.required' => 'La date du rendez-vous est obligatoire',
        ];
    }

    protected function parseAppointmentStatus(string $status): string
    {
        $statusMap = [
            'scheduled' => ['scheduled', 'planifié', 'planifie'],
            'confirmed' => ['confirmed', 'confirmé', 'confirme'],
            'completed' => ['completed', 'terminé', 'termine'],
            'cancelled' => ['cancelled', 'annulé', 'annule'],
            'no_show' => ['no_show', 'absent'],
        ];

        return $this->parseStatus($status, $statusMap);
    }
}
