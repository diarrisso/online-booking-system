<?php

namespace Database\Seeders;

use App\Models\PatientDocument;
use App\Models\Patient;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PatientDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $patients = Patient::all();

        if ($patients->isEmpty()) {
            $this->command->warn('No patients found. Skipping PatientDocument seeding.');
            return;
        }

        // Create 1-3 documents per patient
        foreach ($patients->random(min(30, $patients->count())) as $patient) {
            PatientDocument::factory()->count(rand(1, 3))->create([
                'patient_id' => $patient->id,
            ]);
        }

        $this->command->info('Patient documents seeded successfully.');
    }
}
