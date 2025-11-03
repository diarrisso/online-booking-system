<?php

namespace App\Exports;

use App\Models\Consultation;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class ConsultationsExport implements FromCollection, ShouldAutoSize, WithColumnFormatting, WithHeadings, WithMapping
{
    public function collection()
    {
        return Consultation::with(['appointment', 'patient.user', 'doctor.user'])->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'ID Rendez-vous',
            'Patient',
            'Email Patient',
            'Médecin',
            'Email Médecin',
            'Date consultation',
            'Motif principal',
            'Diagnostic',
            'Plan de traitement',
            'Notes',
            'Statut',
            'Créé le',
            'Modifié le',
        ];
    }

    public function map($consultation): array
    {
        return [
            $consultation->id,
            $consultation->appointment_id,
            $consultation->patient->first_name.' '.$consultation->patient->last_name,
            $consultation->patient->user->email ?? '',
            $consultation->doctor->first_name.' '.$consultation->doctor->last_name,
            $consultation->doctor->user->email ?? '',
            $consultation->consultation_date?->format('Y-m-d H:i:s'),
            $consultation->chief_complaint,
            $consultation->diagnosis,
            $consultation->treatment_plan,
            $consultation->notes,
            $this->getStatusLabel($consultation->status),
            $consultation->created_at->format('Y-m-d H:i:s'),
            $consultation->updated_at->format('Y-m-d H:i:s'),
        ];
    }

    public function columnFormats(): array
    {
        return [
            'G' => NumberFormat::FORMAT_DATE_DATETIME, // Date consultation
            'M' => NumberFormat::FORMAT_DATE_DATETIME, // Créé le
            'N' => NumberFormat::FORMAT_DATE_DATETIME, // Modifié le
        ];
    }

    private function getStatusLabel(string $status): string
    {
        return match ($status) {
            'in_progress' => 'En cours',
            'completed' => 'Terminé',
            'cancelled' => 'Annulé',
            default => $status,
        };
    }
}
