<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Prescription>
 */
class PrescriptionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $medications = [];
        $numMedications = fake()->numberBetween(1, 4);

        for ($i = 0; $i < $numMedications; $i++) {
            $medications[] = [
                'name' => fake()->randomElement(['Paracétamol', 'Ibuprofène', 'Amoxicilline', 'Aspirine', 'Doliprane']),
                'dosage' => fake()->randomElement(['500mg', '1g', '200mg', '100mg']),
                'frequency' => fake()->randomElement(['1x par jour', '2x par jour', '3x par jour', 'Selon besoin']),
                'duration' => fake()->randomElement(['7 jours', '10 jours', '14 jours', '1 mois']),
                'instructions' => fake()->sentence(),
            ];
        }

        return [
            'prescription_number' => 'ORD-'.fake()->unique()->numerify('##########'),
            'patient_id' => \App\Models\Patient::factory(),
            'doctor_id' => \App\Models\Doctor::factory(),
            'medical_record_id' => null,
            'appointment_id' => null,
            'prescription_date' => fake()->dateTimeBetween('-1 month', 'now'),
            'valid_until' => fake()->dateTimeBetween('now', '+3 months'),
            'is_renewable' => fake()->boolean(30),
            'renewal_count' => 0,
            'prescription_type' => fake()->randomElement(['standard', 'chronic', 'secure', 'hospital']),
            'medications' => $medications,
            'general_instructions' => fake()->optional()->sentence(),
            'warnings' => fake()->optional()->sentence(),
            'status' => fake()->randomElement(['active', 'dispensed', 'expired']),
            'dispensed_at' => fake()->optional()->dateTimeBetween('-1 month', 'now'),
            'dispensed_by' => null,
            'requires_id_verification' => fake()->boolean(10),
            'is_narcotic' => fake()->boolean(5),
            'controlled_substance_details' => null,
            'pdf_path' => null,
            'qr_code_path' => null,
            'digital_signature' => null,
            'signed_at' => fake()->optional()->dateTimeBetween('-1 month', 'now'),
            'created_by' => \App\Models\User::factory(),
            'updated_by' => \App\Models\User::factory(),
        ];
    }
}
