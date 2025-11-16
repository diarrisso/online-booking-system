<?php

namespace Database\Factories;

use App\Models\Staff;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StaffSchedule>
 */
class StaffScheduleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'staff_id' => Staff::factory(),
            'date' => $this->faker->dateTimeBetween('now', '+1 week'),
            'start_time' => '08:00:00',
            'end_time' => '17:00:00',
            'shift_type' => $this->faker->randomElement(['morning', 'afternoon', 'night', 'full_day']),
            'status' => 'scheduled',
        ];
    }

    /**
     * Morning shift
     */
    public function morning(): static
    {
        return $this->state(fn (array $attributes) => [
            'shift_type' => 'morning',
            'start_time' => '06:00:00',
            'end_time' => '14:00:00',
        ]);
    }

    /**
     * Afternoon shift
     */
    public function afternoon(): static
    {
        return $this->state(fn (array $attributes) => [
            'shift_type' => 'afternoon',
            'start_time' => '14:00:00',
            'end_time' => '22:00:00',
        ]);
    }

    /**
     * Night shift
     */
    public function night(): static
    {
        return $this->state(fn (array $attributes) => [
            'shift_type' => 'night',
            'start_time' => '22:00:00',
            'end_time' => '06:00:00',
        ]);
    }

    /**
     * Scheduled status
     */
    public function scheduled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'scheduled',
        ]);
    }

    /**
     * Completed status
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
        ]);
    }
}
