<?php

namespace Database\Seeders;

use App\Models\MedicalCertificate;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\MedicalRecord;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MedicalCertificateSeeder extends Seeder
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
            $this->command->warn('No patients or doctors found. Skipping MedicalCertificate seeding.');
            return;
        }

        // Create certificates linked to medical records
        if ($medicalRecords->isNotEmpty()) {
            $medicalRecords->random(min(20, $medicalRecords->count()))->each(function ($record) {
                MedicalCertificate::factory()->create([
                    'patient_id' => $record->patient_id,
                    'doctor_id' => $record->doctor_id,
                    'medical_record_id' => $record->id,
                ]);
            });
        }

        // Create some standalone certificates
        foreach ($patients->random(min(15, $patients->count())) as $patient) {
            MedicalCertificate::factory()->create([
                'patient_id' => $patient->id,
                'doctor_id' => $doctors->random()->id,
            ]);
        }

        $this->command->info('Medical certificates seeded successfully.');
    }
}
