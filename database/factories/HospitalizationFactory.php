<?php

namespace Database\Factories;

use App\Models\Doctor;
use App\Models\HospitalRoom;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Hospitalization>
 */
class HospitalizationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $room = HospitalRoom::factory()->create();

        return [
            'patient_id' => Patient::factory(),
            'admitting_doctor_id' => Doctor::factory(),
            'department_id' => $room->department_id,
            'room_id' => $room->id,
            'admission_datetime' => now(),
            'admission_type' => $this->faker->randomElement(['emergency', 'scheduled', 'transfer', 'observation']),
            'admission_reason' => $this->faker->randomElement(['medical', 'surgical', 'diagnostic', 'rehabilitation', 'maternity', 'psychiatric', 'other']),
            'admission_diagnosis' => $this->faker->paragraph(),
            'status' => 'admitted',
            'admission_number' => 'HOS-'.$this->faker->unique()->numerify('######'),
        ];
    }

    /**
     * Active hospitalization (admitted)
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'admitted',
        ]);
    }

    /**
     * Discharged hospitalization
     */
    public function discharged(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'discharged',
            'discharge_datetime' => now(),
            'discharge_type' => 'home',
            'discharge_diagnosis' => $this->faker->paragraph(),
        ]);
    }

    /**
     * Emergency admission type
     */
    public function emergency(): static
    {
        return $this->state(fn (array $attributes) => [
            'admission_type' => 'emergency',
        ]);
    }

    /**
     * Scheduled admission type
     */
    public function scheduled(): static
    {
        return $this->state(fn (array $attributes) => [
            'admission_type' => 'scheduled',
        ]);
    }

    /**
     * Admitted today
     */
    public function admittedToday(): static
    {
        return $this->state(fn (array $attributes) => [
            'admission_datetime' => now(),
        ]);
    }

    /**
     * Discharged today
     */
    public function dischargedToday(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'discharged',
            'discharge_datetime' => now(),
        ]);
    }
}
