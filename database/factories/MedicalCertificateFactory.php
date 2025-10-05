<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MedicalCertificate>
 */
class MedicalCertificateFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'certificate_number' => 'CERT-' . strtoupper($this->faker->bothify('????????????')),
            'patient_id' => \App\Models\Patient::factory(),
            'doctor_id' => \App\Models\Doctor::factory(),
            'medical_record_id' => null,
            'appointment_id' => null,
            'certificate_type' => $this->faker->randomElement(['sick_leave', 'fitness_to_work', 'general']),
            'issue_date' => now(),
            'valid_from' => now(),
            'valid_until' => now()->addDays(7),
            'duration_days' => 7,
            'diagnosis_summary' => $this->faker->sentence(),
            'status' => 'active',
            'verification_code' => strtoupper($this->faker->bothify('????????')),
            'created_by' => \App\Models\User::factory(),
        ];
    }
}
