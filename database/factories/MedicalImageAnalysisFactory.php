<?php

namespace Database\Factories;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MedicalImageAnalysis>
 */
class MedicalImageAnalysisFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $imageTypes = ['xray', 'ultrasound', 'ct', 'mri', 'ecg', 'other'];
        $urgencyLevels = ['routine', 'urgent', 'emergent'];

        return [
            'patient_id' => Patient::factory(),
            'user_id' => User::factory(),
            'consultation_id' => null,
            'image_path' => 'medical-images/'.$this->faker->uuid().'.'.$this->faker->randomElement(['jpg', 'png']),
            'image_type' => $this->faker->randomElement($imageTypes),
            'symptoms' => $this->faker->optional()->sentence(),
            'clinical_question' => $this->faker->optional()->sentence(),
            'analysis_result' => [
                'success' => true,
                'urgency_level' => $this->faker->randomElement($urgencyLevels),
                'confidence_score' => $this->faker->randomFloat(2, 60, 99),
                'findings' => [
                    $this->faker->sentence(),
                    $this->faker->sentence(),
                ],
                'diagnosis_suggestions' => [
                    [
                        'diagnosis' => $this->faker->word(),
                        'probability' => $this->faker->numberBetween(50, 95),
                    ],
                ],
                'treatment_recommendations' => [
                    $this->faker->sentence(),
                ],
                'limitations' => 'Cette analyse IA est fournie à titre indicatif et doit être validée par un professionnel de santé.',
            ],
            'urgency_level' => $this->faker->randomElement($urgencyLevels),
            'confidence_score' => $this->faker->randomFloat(2, 60, 99),
            'success' => true,
            'error_message' => null,
        ];
    }

    /**
     * Indicate that the analysis failed.
     */
    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'success' => false,
            'error_message' => 'Analysis failed: '.$this->faker->sentence(),
            'analysis_result' => [
                'success' => false,
                'error' => 'Analysis failed',
            ],
        ]);
    }

    /**
     * Indicate emergency urgency level.
     */
    public function emergent(): static
    {
        return $this->state(fn (array $attributes) => [
            'urgency_level' => 'emergent',
        ]);
    }

    /**
     * Indicate routine urgency level.
     */
    public function routine(): static
    {
        return $this->state(fn (array $attributes) => [
            'urgency_level' => 'routine',
        ]);
    }
}
