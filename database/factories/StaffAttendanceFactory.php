<?php

namespace Database\Factories;

use App\Models\Staff;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StaffAttendance>
 */
class StaffAttendanceFactory extends Factory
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
            'date' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'clock_in' => '08:00:00',
            'clock_out' => '17:00:00',
            'total_minutes' => 540,
            'status' => 'present',
        ];
    }

    /**
     * Present status
     */
    public function present(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'present',
            'clock_in' => '08:00:00',
            'clock_out' => '17:00:00',
            'total_minutes' => 540,
        ]);
    }

    /**
     * Late status
     */
    public function late(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'late',
            'clock_in' => '09:30:00',
            'clock_out' => '17:00:00',
            'total_minutes' => 450,
        ]);
    }

    /**
     * Absent status
     */
    public function absent(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'absent',
            'clock_in' => null,
            'clock_out' => null,
            'total_minutes' => 0,
        ]);
    }

    /**
     * Today's attendance
     */
    public function today(): static
    {
        return $this->state(fn (array $attributes) => [
            'date' => now()->toDateString(),
        ]);
    }
}
