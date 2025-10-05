<?php

namespace Database\Seeders;

use App\Models\Prescription;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\MedicalRecord;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PrescriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $medicalRecords = MedicalRecord::all();
        $patients = Patient::all();
        $doctors = Doctor::all();

        if ($patients->isEmpty() || $doctors->isEmpty()) {
            $this->command->warn('No patients or doctors found. Skipping Prescription seeding.');
            return;
        }

        // Create prescriptions for medical records
        if ($medicalRecords->isNotEmpty()) {
            $medicalRecords->random(min(30, $medicalRecords->count()))->each(function ($record) {
                Prescription::factory()->create([
                    'patient_id' => $record->patient_id,
                    'doctor_id' => $record->doctor_id,
                    'medical_record_id' => $record->id,
                ]);
            });
        }

        // Create some standalone prescriptions
        foreach ($patients->random(min(20, $patients->count())) as $patient) {
            Prescription::factory()->create([
                'patient_id' => $patient->id,
                'doctor_id' => $doctors->random()->id,
            ]);
        }

        $this->command->info('Prescriptions seeded successfully.');
    }
}
