<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MedicalRecord>
 */
class MedicalRecordFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $weight = fake()->randomFloat(1, 50, 120);
        $height = fake()->numberBetween(150, 200);

        return [
            'patient_id' => \App\Models\Patient::factory(),
            'appointment_id' => \App\Models\Appointment::factory(),
            'doctor_id' => \App\Models\Doctor::factory(),
            'consultation_type' => fake()->randomElement(['first_visit', 'follow_up', 'emergency', 'routine_checkup']),
            'chief_complaint' => fake()->sentence(),
            'history_of_present_illness' => fake()->paragraph(),
            'physical_examination' => fake()->paragraph(),
            'temperature' => fake()->randomFloat(1, 36.0, 39.5),
            'blood_pressure' => fake()->numberBetween(90, 180).'/'.fake()->numberBetween(60, 120),
            'heart_rate' => fake()->numberBetween(60, 100),
            'respiratory_rate' => fake()->numberBetween(12, 20),
            'weight' => $weight,
            'height' => $height,
            'bmi' => round($weight / (($height / 100) * ($height / 100)), 2),
            'oxygen_saturation' => fake()->numberBetween(95, 100),
            'diagnosis' => fake()->sentence(),
            'icd_code' => fake()->optional()->regexify('[A-Z][0-9]{2}\.[0-9]'),
            'differential_diagnosis' => fake()->optional()->sentence(),
            'treatment_plan' => fake()->paragraph(),
            'medications_prescribed' => fake()->optional()->sentence(),
            'lab_tests_ordered' => fake()->optional()->sentence(),
            'imaging_ordered' => fake()->optional()->sentence(),
            'follow_up_instructions' => fake()->optional()->sentence(),
            'next_appointment_date' => fake()->optional()->dateTimeBetween('now', '+3 months'),
            'private_notes' => fake()->optional()->paragraph(),
            'attachments' => null,
            'patient_consent_given' => true,
            'patient_consent_date' => fake()->dateTimeBetween('-1 month', 'now'),
            'is_encrypted' => false,
            'encryption_key_version' => null,
            'created_by' => \App\Models\User::factory(),
            'updated_by' => \App\Models\User::factory(),
            'last_accessed_at' => fake()->optional()->dateTimeBetween('-1 week', 'now'),
            'last_accessed_by' => \App\Models\User::factory(),
        ];
    }
}
