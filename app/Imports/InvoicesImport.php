<?php

namespace App\Imports;

use App\Models\Invoice;
use App\Models\Patient;
use Carbon\Carbon;

class InvoicesImport extends BaseImport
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

        // Generate unique invoice number if not provided
        $invoiceNumber = $row['numero_facture'] ?? 'INV-'.now()->format('Ymd').'-'.rand(1000, 9999);

        // Check if invoice already exists
        $existingInvoice = Invoice::where('invoice_number', $invoiceNumber)->first();
        if ($existingInvoice) {
            throw new \Exception("Invoice already exists: {$invoiceNumber}");
        }

        // Create invoice
        Invoice::create([
            'patient_id' => $patient->id,
            'invoice_number' => $invoiceNumber,
            'invoice_date' => isset($row['date_facture'])
                ? Carbon::parse($row['date_facture'])
                : now(),
            'due_date' => isset($row['date_echeance'])
                ? Carbon::parse($row['date_echeance'])
                : now()->addDays(30),
            'subtotal' => $row['sous_total'] ?? 0,
            'tax_amount' => $row['montant_tva'] ?? 0,
            'total_amount' => $row['montant_total'] ?? 0,
            'amount_paid' => $row['montant_paye'] ?? 0,
            'status' => $this->parseInvoiceStatus($row['statut'] ?? 'pending'),
            'notes' => $row['notes'] ?? null,
            'payment_method' => $row['methode_paiement'] ?? null,
        ]);
    }

    public function rules(): array
    {
        return [
            'email_patient' => 'required|email',
            'montant_total' => 'required|numeric|min:0',
            'date_facture' => 'nullable|date',
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'email_patient.required' => "L'email du patient est obligatoire",
            'montant_total.required' => 'Le montant total est obligatoire',
            'montant_total.numeric' => 'Le montant total doit être un nombre',
        ];
    }

    protected function parseInvoiceStatus(string $status): string
    {
        $statusMap = [
            'pending' => ['pending', 'en_attente', 'attente'],
            'paid' => ['paid', 'payé', 'paye', 'payée'],
            'partially_paid' => ['partially_paid', 'partiellement_payé', 'partiel'],
            'overdue' => ['overdue', 'en_retard', 'retard'],
            'cancelled' => ['cancelled', 'annulé', 'annule'],
        ];

        return $this->parseStatus($status, $statusMap);
    }
}
