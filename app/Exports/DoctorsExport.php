<?php

namespace App\Exports;

use App\Models\Doctor;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class DoctorsExport implements FromCollection, ShouldAutoSize, WithColumnFormatting, WithHeadings, WithMapping
{
    public function collection()
    {
        return Doctor::with('user')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Prénom',
            'Nom',
            'Email',
            'Téléphone',
            'Spécialité',
            'Numéro de licence',
            'Tarif consultation',
            'Adresse',
            'Ville',
            'Code postal',
            'Pays',
            'Bio',
            'Créé le',
            'Modifié le',
        ];
    }

    public function map($doctor): array
    {
        return [
            $doctor->id,
            $doctor->first_name,
            $doctor->last_name,
            $doctor->user->email ?? $doctor->email,
            $doctor->phone,
            $doctor->specialty,
            $doctor->license_number,
            $doctor->consultation_fee,
            $doctor->address,
            $doctor->city,
            $doctor->postal_code,
            $doctor->country,
            $doctor->bio,
            $doctor->created_at->format('Y-m-d H:i:s'),
            $doctor->updated_at->format('Y-m-d H:i:s'),
        ];
    }

    public function columnFormats(): array
    {
        return [
            'H' => NumberFormat::FORMAT_NUMBER_00, // Tarif
            'N' => NumberFormat::FORMAT_DATE_DATETIME, // Créé le
            'O' => NumberFormat::FORMAT_DATE_DATETIME, // Modifié le
        ];
    }
}
