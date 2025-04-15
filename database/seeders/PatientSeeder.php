<?php

namespace Database\Seeders;

use App\Enums\Gender;
use App\Models\Patient;
use App\Models\User;
use App\Models\Insurance;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class PatientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('de_DE');

        $userIds = User::whereDoesntHave('patient')->pluck('id')->toArray();
        $primaryInsurance = Insurance::first();
        $gendre = Gender::values();


        if (!$primaryInsurance) {
            $this->command->error('NO InsuranceSeeder.');
            return;
        }


        for ($i = 0; $i < 10; $i++) {

            if (empty($userIds)) {
                break;
            }


            $randomUserIndex = array_rand($userIds);
            $userId = $userIds[$randomUserIndex];
            unset($userIds[$randomUserIndex]);

            Patient::create([
                'first_name' => $faker->firstName,
                'last_name' => $faker->lastName,
                'phone' => $faker->phoneNumber,
                'gender' => $faker->randomElement(Gender::values()),
                'address' => $faker->streetAddress,
                'comment' => $faker->optional()->sentence ?? 'No Comment',
                'city' => $faker->city,
                'state' => $faker->state,
                'country' => 'Deutschland',
                'postal_code' => $faker->postcode,
                'date_of_birth' => $faker->dateTimeBetween('-80 years', '-18 years')->format('Y-m-d'),
                'user_id' => $userId,
                'primary_insurance_id' => $primaryInsurance->id,
            ]);
        }
    }
}
