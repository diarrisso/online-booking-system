<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Staff>
 */
class StaffFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'employee_number' => 'EMP'.$this->faker->unique()->numberBetween(1000, 9999),
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phoneNumber(),
            'employment_type' => $this->faker->randomElement(['full_time', 'part_time', 'contract', 'intern']),
            'position' => $this->faker->randomElement(['nurse', 'receptionist', 'lab_technician', 'secretary', 'cleaning_staff', 'maintenance', 'other']),
            'hire_date' => $this->faker->date(),
            'hourly_rate' => $this->faker->randomFloat(2, 15, 50),
            'weekly_hours' => $this->faker->randomElement([20, 35, 40]),
            'status' => 'active',
        ];
    }

    /**
     * Active staff member
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
        ]);
    }

    /**
     * On leave staff member
     */
    public function onLeave(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'on_leave',
        ]);
    }

    /**
     * Full-time staff member
     */
    public function fullTime(): static
    {
        return $this->state(fn (array $attributes) => [
            'employment_type' => 'full_time',
            'weekly_hours' => 40,
        ]);
    }

    /**
     * Part-time staff member
     */
    public function partTime(): static
    {
        return $this->state(fn (array $attributes) => [
            'employment_type' => 'part_time',
            'weekly_hours' => 20,
        ]);
    }

    /**
     * Nurse position
     */
    public function nurse(): static
    {
        return $this->state(fn (array $attributes) => [
            'position' => 'nurse',
        ]);
    }

    /**
     * Receptionist position
     */
    public function receptionist(): static
    {
        return $this->state(fn (array $attributes) => [
            'position' => 'receptionist',
        ]);
    }
}
