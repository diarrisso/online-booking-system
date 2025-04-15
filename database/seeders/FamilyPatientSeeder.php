<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Patient;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use App\Enums\Gender;
use Random\RandomException;

class FamilyPatientSeeder extends Seeder
{
    /**
     * @throws RandomException
     */
    public function run(): void
    {
        $faker = Faker::create('de_DE');

        $relationByGender = [
            'Maennlich' => ['Sohn', 'Vater', 'Ehemann'],
            'Weiblich' => ['Tochter', 'Mutter', 'Ehefrau']
        ];

        $users = User::all();

        if ($users->isEmpty()) {
            $this->command->warn('No Seeder available.');
            return;
        }

        foreach ($users as $user) {
            $nbMembers = random_int(1, 4);

            for ($i = 0; $i < $nbMembers; $i++) {
                $genderValue = $faker->randomElement(['Weiblich', 'Maennlich']);
                $relation = $faker->randomElement($relationByGender[$genderValue]);

                Patient::create([
                    'user_id' => $user->id,
                    'relation' => $relation,
                    'first_name' => $faker->firstName($genderValue),
                    'last_name' => $faker->lastName,
                    'gender' => $genderValue === 'Weiblich' ? Gender::MALE->value : Gender::FEMALE->value,
                    'phone' => $faker->phoneNumber,
                    'address' => $faker->streetAddress,
                    'comment' => $faker->optional()->sentence(),
                    'city' => $faker->city,
                    'state' => $faker->state,
                    'country' => $faker->country,
                    'postal_code' => $faker->postcode,
                    'date_of_birth' => $faker->dateTimeBetween('-70 years', '-5 years')->format('Y-m-d'),
                    'primary_insurance_id' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $this->command->info('Created');
    }
}
