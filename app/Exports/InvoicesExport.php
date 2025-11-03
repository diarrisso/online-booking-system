<?php

namespace App\Exports;

use App\Models\Invoice;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class InvoicesExport implements FromCollection, ShouldAutoSize, WithColumnFormatting, WithHeadings, WithMapping
{
    public function collection()
    {
        return Invoice::with(['patient.user'])->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Numéro facture',
            'Patient',
            'Email Patient',
            'Date facture',
            'Date échéance',
            'Sous-total',
            'Montant TVA',
            'Montant total',
            'Montant payé',
            'Solde restant',
            'Statut',
            'Méthode paiement',
            'Notes',
            'Créé le',
            'Modifié le',
        ];
    }

    public function map($invoice): array
    {
        return [
            $invoice->id,
            $invoice->invoice_number,
            $invoice->patient->first_name.' '.$invoice->patient->last_name,
            $invoice->patient->user->email ?? '',
            $invoice->invoice_date?->format('Y-m-d'),
            $invoice->due_date?->format('Y-m-d'),
            $invoice->subtotal,
            $invoice->tax_amount,
            $invoice->total_amount,
            $invoice->amount_paid,
            $invoice->total_amount - $invoice->amount_paid,
            $this->getStatusLabel($invoice->status),
            $invoice->payment_method,
            $invoice->notes,
            $invoice->created_at->format('Y-m-d H:i:s'),
            $invoice->updated_at->format('Y-m-d H:i:s'),
        ];
    }

    public function columnFormats(): array
    {
        return [
            'E' => NumberFormat::FORMAT_DATE_DDMMYYYY, // Date facture
            'F' => NumberFormat::FORMAT_DATE_DDMMYYYY, // Date échéance
            'G' => NumberFormat::FORMAT_NUMBER_00, // Sous-total
            'H' => NumberFormat::FORMAT_NUMBER_00, // TVA
            'I' => NumberFormat::FORMAT_NUMBER_00, // Total
            'J' => NumberFormat::FORMAT_NUMBER_00, // Payé
            'K' => NumberFormat::FORMAT_NUMBER_00, // Solde
            'O' => NumberFormat::FORMAT_DATE_DATETIME, // Créé le
            'P' => NumberFormat::FORMAT_DATE_DATETIME, // Modifié le
        ];
    }

    private function getStatusLabel(string $status): string
    {
        return match ($status) {
            'pending' => 'En attente',
            'paid' => 'Payé',
            'partially_paid' => 'Partiellement payé',
            'overdue' => 'En retard',
            'cancelled' => 'Annulé',
            default => $status,
        };
    }
}
