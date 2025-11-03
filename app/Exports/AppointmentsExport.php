<?php

namespace App\Exports;

use App\Models\Appointment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AppointmentsExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    public function collection(): \Illuminate\Database\Eloquent\Collection|\Illuminate\Support\Collection
    {
        return Appointment::with(['patient', 'doctor', 'appointmentType'])->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Référence',
            'Patient',
            'Médecin',
            'Type',
            'Date',
            'Heure',
            'Statut',
            'Motif',
            'Première visite',
            'Notes',
            'Créé le',
        ];
    }

    public function map($appointment): array
    {
        return [
            $appointment->id,
            $appointment->appointment_reference_number,
            $appointment->patient ? "{$appointment->patient->first_name} {$appointment->patient->last_name}" : '',
            $appointment->doctor ? "Dr. {$appointment->doctor->first_name} {$appointment->doctor->last_name}" : '',
            $appointment->appointmentType->name ?? '',
            $appointment->appointment_date,
            $appointment->appointment_time,
            $this->getStatusLabel($appointment->status),
            $appointment->reason,
            $appointment->is_first_visit ? 'Oui' : 'Non',
            $appointment->notes,
            $appointment->created_at->format('Y-m-d H:i:s'),
        ];
    }

    private function getStatusLabel(string $status): string
    {
        return match ($status) {
            'pending' => 'En attente',
            'confirmed' => 'Confirmé',
            'checked_in' => 'Arrivé',
            'in_consultation' => 'En consultation',
            'completed' => 'Terminé',
            'cancelled' => 'Annulé',
            default => $status,
        };
    }
}
