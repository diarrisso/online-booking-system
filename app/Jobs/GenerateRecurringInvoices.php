<?php

namespace App\Jobs;

use App\Models\RecurringInvoice;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenerateRecurringInvoices implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct()
    {
        //
    }

    public function handle(): void
    {
        Log::info('Starting recurring invoices generation job');

        $recurringInvoices = RecurringInvoice::where('status', 'active')
            ->where('next_generation_date', '<=', now())
            ->get();

        $generatedCount = 0;
        $failedCount = 0;

        foreach ($recurringInvoices as $recurring) {
            try {
                $invoice = $recurring->generateInvoice();

                if ($invoice) {
                    $generatedCount++;
                    Log::info("Generated invoice {$invoice->invoice_number} from recurring invoice {$recurring->recurring_number}");
                }
            } catch (\Exception $e) {
                $failedCount++;
                Log::error("Failed to generate invoice from recurring invoice {$recurring->recurring_number}: {$e->getMessage()}");
            }
        }

        Log::info("Recurring invoices generation completed. Generated: {$generatedCount}, Failed: {$failedCount}");
    }
}
