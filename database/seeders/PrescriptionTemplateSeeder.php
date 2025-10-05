<?php

namespace Database\Seeders;

use App\Models\PrescriptionTemplate;
use App\Models\Doctor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PrescriptionTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $doctors = Doctor::all();

        if ($doctors->isEmpty()) {
            $this->command->warn('No doctors found. Skipping PrescriptionTemplate seeding.');
            return;
        }

        // Create 2-5 templates per doctor
        foreach ($doctors as $doctor) {
            PrescriptionTemplate::factory()->count(rand(2, 5))->create([
                'doctor_id' => $doctor->id,
            ]);
        }

        $this->command->info('Prescription templates seeded successfully.');
    }
}
