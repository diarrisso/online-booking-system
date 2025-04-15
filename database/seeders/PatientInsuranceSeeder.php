<?php

namespace Database\Seeders;

use App\Models\Insurance;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Random\RandomException;

class PatientInsuranceSeeder extends Seeder
{

    /**
     * @throws RandomException
     */
    public function run(): void
    {
        $patients = Patient::all();
        $insurances = Insurance::all();

        foreach ($patients as $patient) {
            $selectedInsurances = $insurances->random(random_int(1, 2));

            $isPrimarySet = false;

            foreach ($selectedInsurances as $insurance) {
                $startDate = Carbon::today()->subMonths(random_int(1, 12));
                $endDate = random_int(0, 1) ? $startDate->copy()->addMonths(random_int(6, 12)) : null;

                $patient->insurances()->attach($insurance->id, [
                    'policy_number' => strtoupper(Str::random(10)),
                    'start_date' => $startDate->toDateString(),
                    'end_date' => $endDate?->toDateString(),
                    'is_primary' => !$isPrimarySet,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $isPrimarySet = true;
            }
        }
    }

}
