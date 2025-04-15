<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class AppointmentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('de_DE');

        $appointmentTypes = [
            ['name' => 'Allgemeine Sprechstunde', 'duration' => $faker->numberBetween(15, 30)],
            ['name' => 'Nachsorgetermin', 'duration' => $faker->numberBetween(10, 20)],
            ['name' => 'Leichte Notfälle', 'duration' => $faker->numberBetween(5, 15)],
            ['name' => 'Impftermin', 'duration' => $faker->numberBetween(5, 15)],
            ['name' => 'Vorsorgeuntersuchung', 'duration' => $faker->numberBetween(25, 45)],
            ['name' => 'Kinderarzttermin', 'duration' => $faker->numberBetween(15, 30)],
            ['name' => 'Ernährungsberatung', 'duration' => $faker->numberBetween(20, 40)],
            ['name' => 'Schwangerschaftsuntersuchung', 'duration' => $faker->numberBetween(20, 40)],
            ['name' => 'COVID-19 Testung', 'duration' => $faker->numberBetween(10, 20)],
            ['name' => 'Routineuntersuchung', 'duration' => $faker->numberBetween(20, 45)],
        ];

        foreach ($appointmentTypes as $type) {
            DB::table('appointment_types')->insert([
                'name' => $type['name'],
                'duration' => $type['duration'],
                'description' => $faker->sentence($faker->numberBetween(5, 15)),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        for ($i = 0; $i < 5; $i++) {
            DB::table('appointment_types')->insert([
                'name' => $faker->unique()->words($faker->numberBetween(2, 4), true),
                'duration' => $faker->numberBetween(10, 60),
                'description' => $faker->paragraph($faker->numberBetween(1, 3)),
            ]);
        }
    }
}
