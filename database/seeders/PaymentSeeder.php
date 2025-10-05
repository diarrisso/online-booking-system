<?php

namespace Database\Seeders;

use App\Models\Payment;
use App\Models\Invoice;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $invoices = Invoice::all();

        if ($invoices->isEmpty()) {
            $this->command->warn('No invoices found. Skipping Payment seeding.');
            return;
        }

        // Create payments for random invoices
        foreach ($invoices->random(min(40, $invoices->count())) as $invoice) {
            Payment::factory()->create([
                'patient_id' => $invoice->patient_id,
                'invoice_id' => $invoice->id,
            ]);
        }

        $this->command->info('Payments seeded successfully.');
    }
}
