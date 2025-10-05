<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Appointment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InvoiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $appointments = Appointment::all();

        if ($appointments->isEmpty()) {
            $this->command->warn('No appointments found. Skipping Invoice seeding.');
            return;
        }

        // Create invoices for random appointments
        $appointments->random(min(50, $appointments->count()))->each(function ($appointment) {
            Invoice::factory()->create([
                'patient_id' => $appointment->patient_id,
                'appointment_id' => $appointment->id,
            ]);
        });

        $this->command->info('Invoices seeded successfully.');
    }
}
