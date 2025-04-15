<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;


class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('de_DE');
        $users = User::inRandomOrder()->take(10)->get();

        for ($i = 0; $i < 10; $i++) {
            foreach ($users as $user) {
                Doctor::create([
                    'user_id' => $user->id,
                    'full_name' => $faker->name,
                    'specialty' => $faker->randomElement(['Allgemeinmedizin', 'Pädiatrie', 'Kardiologie', 'Orthopädie']),
                    'email' => $faker->unique()->safeEmail,
                    'phone' => $faker->phoneNumber,
                    'address' => $faker->address,
                    'city' => $faker->city,
                    'state' => $faker->state,
                    'country' => $faker->country,
                    'postal_code' => $faker->postcode,
                ]);
            }
        }

    }
}
