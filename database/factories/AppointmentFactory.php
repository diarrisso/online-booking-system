<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\AppointmentType;
use App\Models\Doctor;
use App\Models\Insurance;
use App\Models\Patient;
use App\Models\TimeSlot;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Appointment>
 */
class AppointmentFactory extends Factory
{
    protected $model = Appointment::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'patient_id' => Patient::factory(),
            'doctor_id' => Doctor::factory(),
            'appointment_type_id' => AppointmentType::factory(),
            'insurance_id' => Insurance::factory(),
            'time_slot_id' => TimeSlot::factory(),
            'appointment_date' => $this->faker->dateTimeBetween('+1 week', '+2 months'),
            'reason' => $this->faker->sentence(),
            'status' => $this->faker->randomElement(['scheduled', 'confirmed', 'completed', 'cancelled']),
            'notes' => $this->faker->optional()->paragraph(),
        ];
    }
}
