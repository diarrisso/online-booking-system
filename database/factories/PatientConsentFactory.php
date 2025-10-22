<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PatientConsent>
 */
class PatientConsentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = fake()->randomElement(['granted', 'pending', 'denied', 'revoked']);
        $isPermanent = fake()->boolean(40);

        return [
            'patient_id' => \App\Models\Patient::factory(),
            'consent_type' => fake()->randomElement(['treatment', 'data_sharing', 'research', 'photography', 'third_party_sharing']),
            'custom_type' => null,
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'full_text' => fake()->paragraphs(3, true),
            'status' => $status,
            'granted_at' => $status === 'granted' ? fake()->dateTimeBetween('-1 year', 'now') : null,
            'denied_at' => $status === 'denied' ? fake()->dateTimeBetween('-1 year', 'now') : null,
            'revoked_at' => $status === 'revoked' ? fake()->dateTimeBetween('-6 months', 'now') : null,
            'expires_at' => ! $isPermanent && $status === 'granted' ? fake()->dateTimeBetween('now', '+2 years') : null,
            'is_permanent' => $isPermanent,
            'authorized_users' => fake()->optional()->passthrough([fake()->numberBetween(1, 10)]),
            'authorized_roles' => fake()->optional()->passthrough(['doctor', 'secretary']),
            'authorized_organizations' => null,
            'limitations' => fake()->optional()->sentence(),
            'excluded_data_types' => fake()->optional()->passthrough(['financial_data']),
            'signature_method' => fake()->randomElement(['digital', 'handwritten', 'email', 'sms']),
            'signature_path' => null,
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
            'witness_id' => fake()->optional()->numberBetween(1, 5),
            'witness_signature_path' => null,
            'witnessed_at' => fake()->optional()->dateTimeBetween('-1 year', 'now'),
            'revocation_reason' => $status === 'revoked' ? fake()->sentence() : null,
            'revoked_by' => $status === 'revoked' ? fake()->numberBetween(1, 5) : null,
            'gdpr_compliant' => true,
            'gdpr_notes' => fake()->optional()->sentence(),
            'patient_informed' => true,
            'patient_informed_at' => fake()->dateTimeBetween('-1 year', 'now'),
            'document_version' => fake()->randomElement(['1.0', '1.1', '2.0']),
            'previous_consent_id' => null,
            'requires_renewal' => ! $isPermanent && fake()->boolean(30),
            'renewal_months' => ! $isPermanent ? fake()->numberBetween(6, 24) : null,
            'renewal_reminder_sent_at' => null,
            'created_by' => null,
        ];
    }
}
