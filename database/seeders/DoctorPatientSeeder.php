<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Database\Seeder;
use Exception;

class DoctorPatientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     * @throws Exception
     */
    public function run(): void
    {
        $doctors = Doctor::all();
        $patients = Patient::all();

        $patientCount = $patients->count();
        $assignCount = min(10, $patientCount);

        foreach ($doctors as $doctor) {
            $randomPatients = $patients->random($assignCount)->pluck('id')->toArray();
            $doctor->patients()->syncWithoutDetaching($randomPatients);
        }
    }
}
