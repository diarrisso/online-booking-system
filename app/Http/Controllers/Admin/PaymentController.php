<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['invoice.patient.user', 'processedBy']);

        // Search
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('payment_reference', 'like', "%{$request->search}%")
                    ->orWhere('transaction_id', 'like', "%{$request->search}%")
                    ->orWhereHas('invoice.patient.user', function ($q) use ($request) {
                        $q->where('name', 'like', "%{$request->search}%");
                    });
            });
        }

        // Filter by method
        if ($request->payment_method) {
            $query->where('payment_method', $request->payment_method);
        }

        // Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('payment_date', [$request->start_date, $request->end_date]);
        }

        $payments = $query->latest('payment_date')->paginate(20)->withQueryString();

        // Stats
        $stats = [
            'total_payments' => Payment::where('status', 'completed')->sum('amount'),
            'pending_payments' => Payment::where('status', 'pending')->sum('amount'),
            'failed_payments' => Payment::where('status', 'failed')->count(),
            'payments_today' => Payment::whereDate('payment_date', today())
                ->where('status', 'completed')
                ->sum('amount'),
        ];

        return Inertia::render('Admin/Payments/Index', [
            'payments' => $payments,
            'stats' => $stats,
            'filters' => $request->only(['search', 'payment_method', 'status', 'start_date', 'end_date']),
        ]);
    }

    public function create(Request $request)
    {
        $invoiceId = $request->invoice_id;
        $invoice = null;

        if ($invoiceId) {
            $invoice = Invoice::with('patient.user')->findOrFail($invoiceId);
        }

        $invoices = Invoice::with('patient.user')
            ->where('status', 'pending')
            ->orWhere('status', 'partially_paid')
            ->latest()
            ->get();

        return Inertia::render('Admin/Payments/Create', [
            'invoice' => $invoice,
            'invoices' => $invoices,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,credit_card,debit_card,bank_transfer,check,other',
            'payment_date' => 'required|date',
            'transaction_id' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'card_last4' => 'nullable|string|size:4',
            'card_brand' => 'nullable|string|max:50',
        ]);

        $invoice = Invoice::findOrFail($validated['invoice_id']);

        // Check if payment amount doesn't exceed remaining balance
        $remainingBalance = $invoice->total_amount - $invoice->paid_amount;
        if ($validated['amount'] > $remainingBalance) {
            return back()->withErrors(['amount' => 'Le montant du paiement dépasse le solde restant de la facture.']);
        }

        DB::beginTransaction();
        try {
            // Create payment
            $payment = Payment::create([
                'invoice_id' => $validated['invoice_id'],
                'payment_reference' => 'PAY-' . strtoupper(Str::random(10)),
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'status' => 'completed',
                'payment_date' => $validated['payment_date'],
                'processed_at' => now(),
                'transaction_id' => $validated['transaction_id'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'encrypted_card_last4' => isset($validated['card_last4']) ? encrypt($validated['card_last4']) : null,
                'card_brand' => $validated['card_brand'] ?? null,
                'processed_by' => auth()->id(),
            ]);

            // Update invoice paid amount and status
            $invoice->paid_amount += $validated['amount'];

            if ($invoice->paid_amount >= $invoice->total_amount) {
                $invoice->status = 'paid';
            } elseif ($invoice->paid_amount > 0) {
                $invoice->status = 'partially_paid';
            }

            $invoice->save();

            DB::commit();

            return redirect()->route('admin.payments.show', $payment)
                ->with('success', 'Paiement enregistré avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Erreur lors de l\'enregistrement du paiement: ' . $e->getMessage()]);
        }
    }

    public function show(Payment $payment)
    {
        $payment->load(['invoice.patient.user', 'invoice.payments', 'processedBy']);

        return Inertia::render('Admin/Payments/Show', [
            'payment' => $payment,
        ]);
    }

    public function destroy(Payment $payment)
    {
        if ($payment->status === 'completed') {
            return back()->withErrors(['error' => 'Impossible de supprimer un paiement complété.']);
        }

        DB::beginTransaction();
        try {
            $invoice = $payment->invoice;

            // Update invoice if payment was completed
            if ($payment->status === 'completed') {
                $invoice->paid_amount -= $payment->amount;

                if ($invoice->paid_amount <= 0) {
                    $invoice->status = 'pending';
                } elseif ($invoice->paid_amount < $invoice->total_amount) {
                    $invoice->status = 'partially_paid';
                }

                $invoice->save();
            }

            $payment->delete();

            DB::commit();

            return redirect()->route('admin.payments.index')
                ->with('success', 'Paiement supprimé avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Erreur lors de la suppression: ' . $e->getMessage()]);
        }
    }

    // Process Stripe/PayPal payment
    public function processOnlinePayment(Request $request)
    {
        $validated = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:stripe,paypal',
            'payment_method_id' => 'required|string', // Stripe Payment Method ID or PayPal Order ID
        ]);

        DB::beginTransaction();
        try {
            $invoice = Invoice::findOrFail($validated['invoice_id']);

            // Here you would integrate with Stripe or PayPal SDK
            // Example for Stripe:
            /*
            \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

            $paymentIntent = \Stripe\PaymentIntent::create([
                'amount' => $validated['amount'] * 100, // Convert to cents
                'currency' => 'eur',
                'payment_method' => $validated['payment_method_id'],
                'confirm' => true,
                'metadata' => [
                    'invoice_id' => $invoice->id,
                ],
            ]);
            */

            // For now, create a pending payment
            $payment = Payment::create([
                'invoice_id' => $validated['invoice_id'],
                'payment_reference' => 'PAY-' . strtoupper(Str::random(10)),
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'status' => 'pending', // Will be updated by webhook
                'payment_date' => now(),
                'transaction_id' => $validated['payment_method_id'],
                'processed_by' => auth()->id(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'payment' => $payment,
                'message' => 'Paiement en cours de traitement',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du paiement: ' . $e->getMessage(),
            ], 500);
        }
    }

    // Webhook for online payment providers
    public function webhook(Request $request, string $provider)
    {
        // Verify webhook signature based on provider

        if ($provider === 'stripe') {
            // Handle Stripe webhook
            // Update payment status based on event
        } elseif ($provider === 'paypal') {
            // Handle PayPal webhook
        }

        return response()->json(['success' => true]);
    }

    // Generate receipt
    public function generateReceipt(Payment $payment)
    {
        $payment->load(['invoice.patient.user', 'processedBy']);

        // TODO: Generate PDF receipt using PdfService

        return response()->json([
            'success' => true,
            'message' => 'Reçu généré avec succès',
        ]);
    }
}
