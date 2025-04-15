<?php

namespace Database\Factories;

use App\Http\Model\AppointmentDetails;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AppointmentDetails>
 */
class AppointmentDetailsFactory extends Factory
{


    protected $model = AppointmentDetails::class;    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => $this->faker->firstName,
            'last_name' => $this->faker->lastName,
            'gender' => $this->faker->randomElement(['Männlich', 'Weiblich', 'Divers']),
            'birth_date' => $this->faker->date(),
            'email' => $this->faker->unique()->safeEmail,
            'phone' => $this->faker->phoneNumber,
            'message' => $this->faker->sentence,

            'insurance_type' => $this->faker->randomElement(['gesetzlich', 'privat']),
            'appointment_type' => $this->faker->randomElement(['beratung', 'behandlung']),
            'doctor' => 'Dr. ' . $this->faker->lastName,
            'appointment_date' => $this->faker->dateTimeBetween('now', '+1 year'),
            'appointment_time' => $this->faker->time('H:i'),
            'formatted_date' => $this->faker->date('l, d. F Y'),
            'status' => $this->faker->randomElement(['pending', 'confirmed', 'cancelled']),
        ];
        ];
    }
}
