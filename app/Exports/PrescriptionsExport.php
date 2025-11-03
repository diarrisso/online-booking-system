<?php

namespace App\Exports;

use App\Models\Prescription;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class PrescriptionsExport implements FromCollection, ShouldAutoSize, WithColumnFormatting, WithHeadings, WithMapping
{
    public function collection()
    {
        return Prescription::with(['patient.user', 'doctor.user'])->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Patient',
            'Email Patient',
            'Médecin',
            'Email Médecin',
            'Date prescription',
            'Valide jusqu\'au',
            'Médicaments (JSON)',
            'Instructions',
            'Notes',
            'Statut',
            'Créé le',
            'Modifié le',
        ];
    }

    public function map($prescription): array
    {
        return [
            $prescription->id,
            $prescription->patient->first_name.' '.$prescription->patient->last_name,
            $prescription->patient->user->email ?? '',
            $prescription->doctor->first_name.' '.$prescription->doctor->last_name,
            $prescription->doctor->user->email ?? '',
            $prescription->prescription_date?->format('Y-m-d'),
            $prescription->valid_until?->format('Y-m-d'),
            json_encode($prescription->medications),
            $prescription->instructions,
            $prescription->notes,
            $this->getStatusLabel($prescription->status),
            $prescription->created_at->format('Y-m-d H:i:s'),
            $prescription->updated_at->format('Y-m-d H:i:s'),
        ];
    }

    public function columnFormats(): array
    {
        return [
            'F' => NumberFormat::FORMAT_DATE_DDMMYYYY, // Date prescription
            'G' => NumberFormat::FORMAT_DATE_DDMMYYYY, // Valide jusqu'au
            'L' => NumberFormat::FORMAT_DATE_DATETIME, // Créé le
            'M' => NumberFormat::FORMAT_DATE_DATETIME, // Modifié le
        ];
    }

    private function getStatusLabel(string $status): string
    {
        return match ($status) {
            'active' => 'Actif',
            'completed' => 'Terminé',
            'cancelled' => 'Annulé',
            'expired' => 'Expiré',
            default => $status,
        };
    }
}
