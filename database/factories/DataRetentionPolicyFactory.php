<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DataRetentionPolicy>
 */
class DataRetentionPolicyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'data_type' => fake()->randomElement(['medical_records', 'prescriptions', 'appointments', 'invoices', 'documents']),
            'custom_data_type' => null,
            'name' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'retention_period_months' => fake()->randomElement([12, 24, 36, 60, 120]),
            'legal_basis' => fake()->randomElement(['GDPR Article 6', 'GDPR Article 9', 'National Health Act']),
            'legal_reference' => fake()->optional()->sentence(),
            'expiry_action' => fake()->randomElement(['delete', 'anonymize', 'archive']),
            'applies_to_minors' => fake()->boolean(50),
            'applies_to_deceased' => fake()->boolean(50),
            'deceased_retention_extension_months' => fake()->numberBetween(12, 60),
            'exceptions' => fake()->optional()->sentence(),
            'legal_hold_override' => fake()->boolean(10),
            'auto_delete_enabled' => fake()->boolean(50),
            'auto_anonymize_enabled' => fake()->boolean(30),
            'warning_days_before_expiry' => fake()->numberBetween(30, 90),
            'notify_patient' => fake()->boolean(60),
            'notify_admin' => fake()->boolean(80),
            'archive_location' => fake()->optional()->word(),
            'archive_format' => fake()->optional()->randomElement(['pdf', 'json', 'xml']),
            'items_affected_count' => fake()->numberBetween(0, 1000),
            'last_enforcement_at' => fake()->optional()->dateTimeBetween('-6 months', 'now'),
            'items_deleted_count' => fake()->numberBetween(0, 100),
            'items_anonymized_count' => fake()->numberBetween(0, 100),
            'items_archived_count' => fake()->numberBetween(0, 200),
            'gdpr_compliant' => true,
            'gdpr_notes' => fake()->optional()->sentence(),
            'requires_dpo_approval' => fake()->boolean(40),
            'approved_by' => fake()->optional()->numberBetween(1, 5),
            'approved_at' => fake()->optional()->dateTimeBetween('-1 year', 'now'),
            'is_active' => true,
            'effective_from' => fake()->dateTimeBetween('-1 year', 'now'),
            'effective_until' => fake()->optional()->dateTimeBetween('now', '+2 years'),
            'created_by' => null,
        ];
    }
}
