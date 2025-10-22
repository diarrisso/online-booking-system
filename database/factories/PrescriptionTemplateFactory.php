<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PrescriptionTemplate>
 */
class PrescriptionTemplateFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $medications = [];
        $numMedications = fake()->numberBetween(1, 3);

        for ($i = 0; $i < $numMedications; $i++) {
            $medications[] = [
                'name' => fake()->randomElement(['Paracétamol', 'Ibuprofène', 'Amoxicilline', 'Aspirine', 'Doliprane']),
                'dosage' => fake()->randomElement(['500mg', '1g', '200mg', '100mg']),
                'frequency' => fake()->randomElement(['1x par jour', '2x par jour', '3x par jour']),
                'duration' => fake()->randomElement(['7 jours', '10 jours', '14 jours']),
                'instructions' => fake()->sentence(),
            ];
        }

        return [
            'name' => fake()->sentence(3),
            'description' => fake()->optional()->sentence(),
            'doctor_id' => \App\Models\Doctor::factory(),
            'category' => fake()->randomElement(['pain_management', 'antibiotics', 'chronic_care', 'acute_care']),
            'medications' => $medications,
            'general_instructions' => fake()->optional()->sentence(),
            'warnings' => fake()->optional()->sentence(),
            'is_renewable' => fake()->boolean(40),
            'prescription_type' => fake()->randomElement(['standard', 'controlled', 'chronic']),
            'requires_id_verification' => fake()->boolean(10),
            'is_narcotic' => fake()->boolean(5),
            'usage_count' => fake()->numberBetween(0, 50),
            'last_used_at' => fake()->optional()->dateTimeBetween('-6 months', 'now'),
            'is_public' => fake()->boolean(30),
            'is_active' => true,
            'created_by' => null,
        ];
    }
}
