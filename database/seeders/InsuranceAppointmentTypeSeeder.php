<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use App\Models\Insurance;
use App\Models\AppointmentType;
use App\Enums\InsuranceType;
class InsuranceAppointmentTypeSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('de_DE');

        $gesetzlich = Insurance::firstOrCreate(
            ['types' => InsuranceType::STATUTORY->value],
            ['name' => 'Gesetzliche Krankenversicherung (GKV)']
        );

        $privat = Insurance::firstOrCreate(
            ['types' => InsuranceType::PRIVATE->value],
            ['name' => 'Private Krankenversicherung (PKV)']
        );

        $appointmentTypes = AppointmentType::all();
        if ($appointmentTypes->isEmpty()) {
            $this->command->warn('Empty appointmentTypes');
            return;
        }

        foreach ([$gesetzlich, $privat] as $insurance) {
            foreach ($appointmentTypes as $type) {

                if ($insurance->appointmentTypes()->where('appointment_type_id', $type->id)->exists()) {
                    continue;
                }
                $isCovered = $faker->boolean(80);
                $coverage = $isCovered ? $faker->randomElement([50, 80, 100]) : 0;
                $cost = $isCovered ? 0 : $faker->randomFloat(2, 20, 150);

                $insurance->appointmentTypes()->attach($type->id, [
                    'is_covered' => $isCovered,
                    'coverage_percentage' => $coverage,
                    'patient_cost' => $cost,
                    'notes' => $faker->optional()->sentence(),
                ]);
            }
        }
    }
}
