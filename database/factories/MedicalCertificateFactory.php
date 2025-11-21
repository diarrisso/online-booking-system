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
        $durationDays = fake()->numberBetween(1, 30);
        $validFrom = fake()->dateTimeBetween('-1 month', 'now');

        return [
            'certificate_number' => 'CERT-'.strtoupper(fake()->bothify('????????????')),
            'patient_id' => \App\Models\Patient::factory(),
            'doctor_id' => \App\Models\Doctor::factory(),
            'medical_record_id' => null,
            'appointment_id' => null,
            'certificate_type' => fake()->randomElement(['sick_leave', 'fitness_to_work', 'general', 'sports', 'disability']),
            'issue_date' => $validFrom,
            'valid_from' => $validFrom,
            'valid_until' => (clone $validFrom)->modify("+{$durationDays} days"),
            'duration_days' => $durationDays,
            'diagnosis_summary' => fake()->sentence(),
            'medical_findings' => fake()->optional()->paragraph(),
            'recommendations' => fake()->optional()->sentence(),
            'restrictions' => fake()->optional()->sentence(),
            'additional_notes' => fake()->optional()->sentence(),
            'with_hospital_stay' => fake()->boolean(10),
            'work_accident' => fake()->boolean(5),
            'allows_outings' => fake()->boolean(60),
            'workplace_restrictions' => fake()->optional()->sentence(),
            'sports_level' => fake()->optional()->randomElement(['recreational', 'competitive', 'professional']),
            'sports_restrictions' => fake()->optional()->sentence(),
            'status' => fake()->randomElement(['active', 'expired', 'cancelled']),
            'amended_by_certificate_id' => null,
            'pdf_path' => null,
            'qr_code_path' => null,
            'watermark_path' => null,
            'digital_signature' => null,
            'signed_at' => fake()->optional()->dateTimeBetween('-1 month', 'now'),
            'verification_code' => strtoupper(fake()->bothify('????????')),
            'sent_to_employer' => fake()->boolean(30),
            'employer_sent_at' => fake()->optional()->dateTimeBetween('-1 month', 'now'),
            'sent_to_insurance' => fake()->boolean(20),
            'insurance_sent_at' => fake()->optional()->dateTimeBetween('-1 month', 'now'),
            'patient_consent' => true,
            'consent_given_at' => fake()->dateTimeBetween('-1 month', 'now'),
            'is_confidential' => fake()->boolean(20),
            'created_by' => null,
            'updated_by' => null,
            'verified_by' => null,
            'last_accessed_at' => null,
        ];
    }
}
