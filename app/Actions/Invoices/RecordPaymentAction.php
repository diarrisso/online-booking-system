<?php

namespace App\Actions\Invoices;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

/**
 * Record Payment Action
 *
 * Handles payment recording for invoices
 *
 * Usage:
 * ```php
 * public function recordPayment(Request $request, Invoice $invoice, RecordPaymentAction $action)
 * {
 *     $payment = $action->execute(
 *         invoice: $invoice,
 *         amount: $request->amount,
 *         method: $request->payment_method,
 *         processedBy: auth()->id()
 *     );
 *
 *     return back()->with('success', 'Payment recorded');
 * }
 * ```
 */
class RecordPaymentAction
{
    /**
     * Record a payment for an invoice
     *
     * @param  Invoice  $invoice  The invoice to record payment for
     * @param  float  $amount  Payment amount
     * @param  string  $method  Payment method (cash, card, etc.)
     * @param  int  $processedBy  User ID processing the payment
     * @param  array  $details  Additional payment details
     *
     * @throws \Exception
     */
    public function execute(
        Invoice $invoice,
        float $amount,
        string $method,
        int $processedBy,
        array $details = []
    ): Payment {
        // Validate amount
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Payment amount must be greater than zero');
        }

        if ($amount > $invoice->balance) {
            throw new \InvalidArgumentException('Payment amount exceeds invoice balance');
        }

        return DB::transaction(function () use ($invoice, $amount, $method, $processedBy, $details) {
            // Record payment
            $payment = $invoice->recordPayment($amount, $method, [
                ...$details,
                'processed_by' => $processedBy,
            ]);

            // Log activity
            activity()
                ->causedBy($processedBy)
                ->performedOn($invoice)
                ->withProperties([
                    'amount' => $amount,
                    'method' => $method,
                    'payment_id' => $payment->id,
                ])
                ->log('Payment recorded');

            // Send receipt email (optional)
            // Mail::to($invoice->patient->user->email)->send(new PaymentReceiptMail($payment));

            return $payment;
        });
    }
}
