<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccountingExportController extends Controller
{
    public function exportInvoices(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'format' => 'required|in:csv,excel',
            'status' => 'nullable|in:pending,paid,partially_paid,cancelled',
        ]);

        $query = Invoice::with(['patient.user', 'payments'])
            ->whereBetween('invoice_date', [$validated['start_date'], $validated['end_date']]);

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $invoices = $query->get();

        $filename = 'factures_' . $validated['start_date'] . '_' . $validated['end_date'] . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($invoices) {
            $file = fopen('php://output', 'w');

            // Headers CSV
            fputcsv($file, [
                'Numéro Facture',
                'Date',
                'Patient',
                'Montant Total',
                'Montant Payé',
                'Montant Restant',
                'Statut',
                'Date Échéance',
                'Créé le',
            ]);

            // Data
            foreach ($invoices as $invoice) {
                fputcsv($file, [
                    $invoice->invoice_number,
                    $invoice->invoice_date->format('Y-m-d'),
                    $invoice->patient->user->name,
                    $invoice->total_amount,
                    $invoice->paid_amount,
                    $invoice->total_amount - $invoice->paid_amount,
                    $invoice->status,
                    $invoice->due_date?->format('Y-m-d'),
                    $invoice->created_at->format('Y-m-d H:i'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPayments(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'format' => 'required|in:csv,excel',
            'payment_method' => 'nullable|in:cash,credit_card,debit_card,bank_transfer,check,other',
            'status' => 'nullable|in:pending,completed,failed',
        ]);

        $query = Payment::with(['invoice.patient.user', 'processedBy'])
            ->whereBetween('payment_date', [$validated['start_date'], $validated['end_date']]);

        if ($request->payment_method) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $payments = $query->get();

        $filename = 'paiements_' . $validated['start_date'] . '_' . $validated['end_date'] . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($payments) {
            $file = fopen('php://output', 'w');

            // Headers CSV
            fputcsv($file, [
                'Référence Paiement',
                'Date Paiement',
                'Patient',
                'Facture',
                'Montant',
                'Méthode',
                'Statut',
                'Transaction ID',
                'Traité par',
                'Créé le',
            ]);

            // Data
            foreach ($payments as $payment) {
                fputcsv($file, [
                    $payment->payment_reference,
                    $payment->payment_date->format('Y-m-d'),
                    $payment->invoice->patient->user->name,
                    $payment->invoice->invoice_number,
                    $payment->amount,
                    $payment->payment_method,
                    $payment->status,
                    $payment->transaction_id ?? '',
                    $payment->processedBy->name ?? '',
                    $payment->created_at->format('Y-m-d H:i'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function journalEntries(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        // Get all invoices and payments
        $invoices = Invoice::with(['patient.user'])
            ->whereBetween('invoice_date', [$validated['start_date'], $validated['end_date']])
            ->get();

        $payments = Payment::with(['invoice.patient.user'])
            ->whereBetween('payment_date', [$validated['start_date'], $validated['end_date']])
            ->where('status', 'completed')
            ->get();

        $filename = 'journal_comptable_' . $validated['start_date'] . '_' . $validated['end_date'] . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($invoices, $payments) {
            $file = fopen('php://output', 'w');

            // Headers
            fputcsv($file, [
                'Date',
                'Type',
                'Référence',
                'Description',
                'Compte Débit',
                'Compte Crédit',
                'Montant',
                'Patient/Client',
            ]);

            // Invoices (revenus)
            foreach ($invoices as $invoice) {
                fputcsv($file, [
                    $invoice->invoice_date->format('Y-m-d'),
                    'Facture',
                    $invoice->invoice_number,
                    'Consultation médicale',
                    '411000', // Clients
                    '706000', // Prestations de services
                    $invoice->total_amount,
                    $invoice->patient->user->name,
                ]);
            }

            // Payments (encaissements)
            foreach ($payments as $payment) {
                $accountDebit = match ($payment->payment_method) {
                    'cash' => '530000', // Caisse
                    'credit_card', 'debit_card' => '512000', // Banque
                    'bank_transfer' => '512000', // Banque
                    'check' => '511000', // Chèques à encaisser
                    default => '512000',
                };

                fputcsv($file, [
                    $payment->payment_date->format('Y-m-d'),
                    'Paiement',
                    $payment->payment_reference,
                    'Encaissement - ' . $payment->payment_method,
                    $accountDebit, // Cash/Bank
                    '411000', // Clients
                    $payment->amount,
                    $payment->invoice->patient->user->name,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function reconciliation(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $stats = [
            // Invoices stats
            'invoices_total' => Invoice::whereBetween('invoice_date', [$validated['start_date'], $validated['end_date']])->sum('total_amount'),
            'invoices_paid' => Invoice::whereBetween('invoice_date', [$validated['start_date'], $validated['end_date']])->where('status', 'paid')->sum('total_amount'),
            'invoices_pending' => Invoice::whereBetween('invoice_date', [$validated['start_date'], $validated['end_date']])->where('status', 'pending')->sum('total_amount'),
            'invoices_partially_paid' => Invoice::whereBetween('invoice_date', [$validated['start_date'], $validated['end_date']])->where('status', 'partially_paid')->sum('total_amount'),

            // Payments stats
            'payments_total' => Payment::whereBetween('payment_date', [$validated['start_date'], $validated['end_date']])->where('status', 'completed')->sum('amount'),
            'payments_cash' => Payment::whereBetween('payment_date', [$validated['start_date'], $validated['end_date']])->where('status', 'completed')->where('payment_method', 'cash')->sum('amount'),
            'payments_card' => Payment::whereBetween('payment_date', [$validated['start_date'], $validated['end_date']])->where('status', 'completed')->whereIn('payment_method', ['credit_card', 'debit_card'])->sum('amount'),
            'payments_bank_transfer' => Payment::whereBetween('payment_date', [$validated['start_date'], $validated['end_date']])->where('status', 'completed')->where('payment_method', 'bank_transfer')->sum('amount'),
            'payments_check' => Payment::whereBetween('payment_date', [$validated['start_date'], $validated['end_date']])->where('status', 'completed')->where('payment_method', 'check')->sum('amount'),

            // Daily breakdown
            'daily_breakdown' => Payment::selectRaw('DATE(payment_date) as date, payment_method, SUM(amount) as total')
                ->whereBetween('payment_date', [$validated['start_date'], $validated['end_date']])
                ->where('status', 'completed')
                ->groupBy('date', 'payment_method')
                ->orderBy('date')
                ->get(),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats,
        ]);
    }
}
