<?php

namespace Database\Factories;

use App\Models\HospitalDepartment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\HospitalRoom>
 */
class HospitalRoomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'department_id' => HospitalDepartment::factory(),
            'room_number' => $this->faker->unique()->numerify('R-###'),
            'room_type' => $this->faker->randomElement(['single', 'double', 'shared', 'intensive_care', 'isolation', 'vip', 'observation']),
            'bed_capacity' => $this->faker->numberBetween(1, 6),
            'available_beds' => $this->faker->numberBetween(0, 6),
            'has_bathroom' => true,
            'has_oxygen' => $this->faker->boolean(),
            'has_monitoring' => $this->faker->boolean(),
            'daily_rate' => $this->faker->randomFloat(2, 100, 500),
            'status' => 'available',
        ];
    }
}
