<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            DoctorSeeder::class,
            InsuranceSeeder::class,
            PatientSeeder::class,
            PatientInsuranceSeeder::class,
            DoctorPatientSeeder::class,
            AppointmentTypeSeeder::class,
            TimeSlotSeeder::class,
            AppointmentSeeder::class,
            TreatmentSeeder::class,
            AppointmentRequestSeeder::class,
            InsuranceAppointmentTypeSeeder::class,
            FamilyPatientSeeder::class,
        ]);
    }
}
