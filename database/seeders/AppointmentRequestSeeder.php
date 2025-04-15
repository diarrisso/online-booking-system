<?php

namespace Database\Seeders;

use App\Enums\InsuranceType;
use App\Models\AppointmentRequest;
use App\Models\Doctor;
use App\Models\AppointmentType;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class AppointmentRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('de_DE');

        $doctorIds = Doctor::pluck('id')->toArray();
        $appointmentTypeIds = AppointmentType::pluck('id')->toArray();

        for ($i = 0; $i < 10; $i++) {
            $referenceNumber = 'APT-' . $faker->unique()->randomNumber(6);
            $appointmentDate = $faker->dateTimeBetween('tomorrow', '+30 days')->format('Y-m-d');
            $appointmentTime = $faker->dateTimeBetween('08:00', '17:00')->format('H:i');
            $formattedDate = $appointmentDate . ' ' . $appointmentTime;

            AppointmentRequest::create([
                'first_name' => $faker->firstName,
                'last_name' => $faker->lastName,
                'gender' => $faker->randomElement(['männlich', 'weiblich', 'divers']),
                'birth_date' => $faker->date('Y-m-d', '-18 years'),
                'email' => $faker->email,
                'phone' => $faker->phoneNumber,
                'message' => $faker->optional(0.7)->paragraph(3),
                'insurance_type' => $faker->randomElement(InsuranceType::values()),
                'appointment_type_id' => $faker->randomElement($appointmentTypeIds),
                'doctor_id' => $faker->randomElement($doctorIds),
                'appointment_date' => $appointmentDate,
                'appointment_time' => $appointmentTime,
                'formatted_date' => $formattedDate,
                'status' => $faker->randomElement(['pending', 'confirmed', 'cancelled']),
                'reference_number' => $referenceNumber,
            ]);
        }
    }
}
