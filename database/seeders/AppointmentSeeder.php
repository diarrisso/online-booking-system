<?php

namespace Database\Seeders;

use App\Enums\Gender;
use App\Models\Appointment;
use App\Models\AppointmentType;
use App\Models\Insurance;
use App\Models\Patient;
use App\Models\TimeSlot;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AppointmentSeeder extends Seeder
{

    /**
     */
    public function run(): void
    {
        $faker = Faker::create('de_DE');
        $users = User::all();
        $insurances = Insurance::all();
        $types = AppointmentType::all();
        $timeSlots = TimeSlot::where('is_available', true)->get();

        for ($i = 0; $i < 20; $i++) {
            try {
                $user = $users->random();
                $patient = Patient::where('user_id', $user->id)->first();
                if (!$patient) {
                    $patient = Patient::create([
                        'user_id' => $user->id,
                        'first_name' => $faker->firstName(),
                        'last_name' => $faker->lastName(),
                        'email' => $user->email,
                        'phone' => $faker->phoneNumber(),
                        'gender' => $faker->randomElement(Gender::values()),
                        'date_of_birth' => $faker->dateTimeBetween('-80 years', '-18 years'),
                        'comment' => $faker->optional()->sentence(),
                        'primary_insurance_id' => $insurances->random()->id,
                        'relation' => 'self'
                    ]);
                }

                $insurance = $insurances->random();
                $type = $types->random();

                if ($timeSlots->isEmpty()) {
                    throw new \RuntimeException('No available time slots');
                }

                $timeSlot = $timeSlots->random();
                $isFirstVisit = !Appointment::where('patient_id', $patient->id)->exists();

                DB::transaction(function () use ($user, $patient, $insurance, $type, $timeSlot, $isFirstVisit, $faker, &$timeSlots) {
                    Appointment::create([
                        'user_id' => $user->id,
                        'patient_id' => $patient->id,
                        'appointment_type_id' => $type->id,
                        'insurance_id' => $insurance->id,
                        'time_slot_id' => $timeSlot->id,
                        'appointment_date' => $timeSlot->date,
                        'is_first_visit' => $isFirstVisit,
                        'reason' => $faker->sentence(),
                        'status' => $faker->randomElement([
                            'pending', 'confirmed', 'cancelled', 'completed'
                        ]),
                        'notes' => random_int(0, 1) ? $faker->sentence() : null,
                    ]);

                    $timeSlot->update(['is_available' => false]);
                    $timeSlots = $timeSlots->filter(fn($slot) => $slot->id !== $timeSlot->id);
                });
            } catch (\Exception $e) {
                $this->command->error("Error creating appointment #{$i}: " . $e->getMessage());
                break;
            } catch (\Throwable $e) {

                $this->command->error("Error creating appointment #{$i}: " . $e->getMessage());
            }
        }
    }
}
