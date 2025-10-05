<?php

namespace Database\Seeders;

use App\Models\PatientConsent;
use App\Models\Patient;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PatientConsentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $patients = Patient::all();

        if ($patients->isEmpty()) {
            $this->command->warn('No patients found. Skipping PatientConsent seeding.');
            return;
        }

        // Create consent records for each patient
        foreach ($patients as $patient) {
            PatientConsent::factory()->count(rand(1, 3))->create([
                'patient_id' => $patient->id,
            ]);
        }

        $this->command->info('Patient consents seeded successfully.');
    }
}
