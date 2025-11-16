<?php

namespace Database\Factories;

use App\Models\Staff;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StaffLeave>
 */
class StaffLeaveFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = $this->faker->dateTimeBetween('now', '+1 month');
        $endDate = (clone $startDate)->modify('+'.rand(1, 14).' days');
        $totalDays = $startDate->diff($endDate)->days + 1;

        return [
            'staff_id' => Staff::factory(),
            'leave_type' => $this->faker->randomElement(['vacation', 'sick_leave', 'maternity', 'paternity', 'unpaid', 'compensatory', 'training']),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'total_days' => $totalDays,
            'reason' => $this->faker->sentence(),
            'status' => 'pending',
        ];
    }

    /**
     * Pending leave request
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }

    /**
     * Approved leave request
     */
    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'approved',
            'approved_at' => now(),
        ]);
    }

    /**
     * Rejected leave request
     */
    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'rejected',
            'rejection_reason' => $this->faker->sentence(),
            'approved_at' => now(),
        ]);
    }

    /**
     * Annual/Vacation leave type
     */
    public function annual(): static
    {
        return $this->state(fn (array $attributes) => [
            'leave_type' => 'vacation',
        ]);
    }

    /**
     * Sick leave type
     */
    public function sick(): static
    {
        return $this->state(fn (array $attributes) => [
            'leave_type' => 'sick_leave',
        ]);
    }
}
