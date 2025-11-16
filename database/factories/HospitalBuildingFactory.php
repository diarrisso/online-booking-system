<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\HospitalBuilding>
 */
class HospitalBuildingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->company().' Building',
            'code' => strtoupper($this->faker->unique()->lexify('???')),
            'description' => $this->faker->sentence(),
            'floors_count' => $this->faker->numberBetween(1, 10),
            'building_type' => $this->faker->randomElement(['main', 'annex', 'surgical', 'emergency', 'outpatient']),
            'is_active' => true,
        ];
    }
}
