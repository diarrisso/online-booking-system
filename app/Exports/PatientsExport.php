<?php

namespace App\Exports;

use App\Models\Patient;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class PatientsExport implements FromCollection, ShouldAutoSize, WithColumnFormatting, WithHeadings, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Patient::with('user')->get();
    }

    /**
     * Define column headings
     */
    public function headings(): array
    {
        return [
            'ID',
            'Prénom',
            'Nom',
            'Email',
            'Téléphone',
            'Date de naissance',
            'Genre',
            'Adresse',
            'Ville',
            'Code postal',
            'Pays',
            'Groupe sanguin',
            'Allergies',
            'Créé le',
            'Modifié le',
        ];
    }

    /**
     * Map each patient to export format
     */
    public function map($patient): array
    {
        return [
            $patient->id,
            $patient->first_name,
            $patient->last_name,
            $patient->user->email ?? '',
            $patient->phone,
            $patient->date_of_birth,
            $this->getGenderLabel($patient->gender),
            $patient->address,
            $patient->city,
            $patient->postal_code,
            $patient->country,
            $patient->blood_type,
            $patient->allergies,
            $patient->created_at->format('Y-m-d H:i:s'),
            $patient->updated_at->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * Column formatting
     */
    public function columnFormats(): array
    {
        return [
            'F' => NumberFormat::FORMAT_DATE_DDMMYYYY, // Date de naissance
            'N' => NumberFormat::FORMAT_DATE_DATETIME, // Créé le
            'O' => NumberFormat::FORMAT_DATE_DATETIME, // Modifié le
        ];
    }

    private function getGenderLabel(string $gender): string
    {
        return match ($gender) {
            'male' => 'Masculin',
            'female' => 'Féminin',
            'other' => 'Autre',
            default => $gender,
        };
    }
}
