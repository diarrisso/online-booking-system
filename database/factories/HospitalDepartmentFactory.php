<?php

namespace Database\Factories;

use App\Models\HospitalBuilding;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\HospitalDepartment>
 */
class HospitalDepartmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'building_id' => HospitalBuilding::factory(),
            'name' => $this->faker->randomElement(['Medicine', 'Surgery', 'Pediatrics', 'Maternity', 'Emergency']).' Department',
            'code' => strtoupper($this->faker->unique()->lexify('???')),
            'specialty' => $this->faker->randomElement([
                'general_medicine',
                'surgery',
                'pediatrics',
                'maternity',
                'intensive_care',
                'emergency',
                'psychiatry',
                'geriatrics',
                'rehabilitation',
                'other',
            ]),
            'floor_number' => $this->faker->numberBetween(1, 5),
            'total_beds' => $this->faker->numberBetween(10, 50),
            'is_active' => true,
        ];
    }
}
