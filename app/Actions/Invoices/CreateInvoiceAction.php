<?php

namespace App\Actions\Invoices;

use App\DataTransferObjects\InvoiceData;
use App\Models\Invoice;
use App\Services\PdfGeneratorService;
use Illuminate\Support\Facades\DB;

/**
 * Create Invoice Action
 *
 * Encapsulates all logic for creating a new invoice
 * Single Responsibility: Invoice creation
 *
 * Usage in Controller:
 * ```php
 * public function store(StoreInvoiceRequest $request, CreateInvoiceAction $action)
 * {
 *     $invoiceData = InvoiceData::fromRequest($request);
 *     $invoice = $action->execute($invoiceData, auth()->id());
 *
 *     return redirect()->route('admin.invoices.show', $invoice);
 * }
 * ```
 */
class CreateInvoiceAction
{
    public function __construct(
        protected PdfGeneratorService $pdfService
    ) {}

    /**
     * Execute the action
     *
     * @param  InvoiceData  $data  The invoice data
     * @param  int  $createdBy  User ID creating the invoice
     *
     * @throws \Exception
     */
    public function execute(InvoiceData $data, int $createdBy): Invoice
    {
        return DB::transaction(function () use ($data, $createdBy) {
            // Create invoice
            $invoice = Invoice::create([
                ...$data->toArray(),
                'created_by' => $createdBy,
                'paid_amount' => 0,
            ]);

            // Generate PDF
            $this->pdfService->generateInvoicePdf($invoice);

            // Log activity
            activity()
                ->causedBy($createdBy)
                ->performedOn($invoice)
                ->log('Invoice created');

            return $invoice->fresh();
        });
    }

    /**
     * Execute with automatic PDF generation disabled
     * Useful for batch operations
     */
    public function executeWithoutPdf(InvoiceData $data, int $createdBy): Invoice
    {
        return DB::transaction(function () use ($data, $createdBy) {
            return Invoice::create([
                ...$data->toArray(),
                'created_by' => $createdBy,
                'paid_amount' => 0,
            ]);
        });
    }
}
