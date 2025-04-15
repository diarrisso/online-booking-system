<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\AppointmentType;
use App\Models\Doctor;
use App\Models\Insurance;
use App\Models\TimeSlot;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Random\RandomException;

class AppointmentSeeder extends Seeder
{

    /**
     * @throws RandomException
     */
    public function run(): void
    {
        $faker = Faker::create('de_DE');

        $users = User::all();
        $doctors = Doctor::all();
        $insurances = Insurance::all();
        $types = AppointmentType::all();
        $timeSlots = TimeSlot::all();
        $user = $users->random();
        $isFirstVisit = !Appointment::where('user_id', $user->id)->exists();

        for ($i = 0; $i < 20; $i++) {
            $user = $users->random();
            $doctor = $doctors->random();
            $insurance = $insurances->random();
            $type = $types->random();
            $timeSlot = $timeSlots->random();

            Appointment::create([
                'user_id' => $user->id,
                'appointment_type_id' => $type->id,
                'insurance_id' => $insurance->id,
                'doctor_id' => $doctor->id,
                'time_slot_id' => $timeSlot->id,
                'appointment_date' => $timeSlot->date,
                'is_first_visit' => $isFirstVisit,
                'reason' => $faker->sentence(),
                'status' => $faker->randomElement([
                    'pending', 'confirmed', 'cancelled', 'completed'
                ]),
                'notes' => random_int(0, 1) ? $faker->sentence() : null,
            ]);
        }
    }
}
