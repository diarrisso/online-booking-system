<?php

namespace Database\Factories;

use App\Models\Patient;
use App\Models\PatientDocument;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PatientDocument>
 */
class PatientDocumentFactory extends Factory
{
    protected $model = PatientDocument::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $fileTypes = ['prescription', 'lab_result', 'scan', 'radiology', 'report', 'other'];

        return [
            'patient_id' => Patient::factory(),
            'uploaded_by' => User::factory(),
            'title' => fake()->sentence(3),
            'description' => fake()->sentence(10),
            'file_name' => fake()->uuid() . '.pdf',
            'file_path' => 'patient_documents/' . fake()->uuid() . '.pdf',
            'file_type' => fake()->randomElement($fileTypes),
            'mime_type' => 'application/pdf',
            'file_size' => fake()->numberBetween(1024, 10485760), // 1KB to 10MB
            'document_date' => fake()->dateTimeBetween('-1 year', 'now'),
            'is_shared_with_patient' => fake()->boolean(80), // 80% chance of being shared
        ];
    }

    /**
     * Document shared with patient
     */
    public function shared(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_shared_with_patient' => true,
        ]);
    }

    /**
     * Document not shared with patient
     */
    public function notShared(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_shared_with_patient' => false,
        ]);
    }

    /**
     * Prescription document type
     */
    public function prescription(): static
    {
        return $this->state(fn (array $attributes) => [
            'file_type' => 'prescription',
            'title' => 'Ordonnance - ' . fake()->word(),
        ]);
    }

    /**
     * Lab result document type
     */
    public function labResult(): static
    {
        return $this->state(fn (array $attributes) => [
            'file_type' => 'lab_result',
            'title' => 'Résultat de laboratoire - ' . fake()->word(),
        ]);
    }
}
