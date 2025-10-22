<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AccessLog>
 */
class AccessLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'user_role' => fake()->randomElement(['admin', 'doctor', 'secretary']),
            'patient_id' => fake()->optional()->numberBetween(1, 50),
            'resource_type' => fake()->randomElement(['App\Models\MedicalRecord', 'App\Models\Prescription', 'App\Models\Patient']),
            'resource_id' => fake()->numberBetween(1, 100),
            'resource_title' => fake()->optional()->sentence(3),
            'action' => fake()->randomElement(['view', 'create', 'update', 'delete', 'download', 'print']),
            'description' => fake()->optional()->sentence(),
            'changes' => fake()->optional()->passthrough([
                'field' => fake()->word(),
                'old_value' => fake()->word(),
                'new_value' => fake()->word(),
            ]),
            'metadata' => fake()->optional()->passthrough([
                'module' => fake()->randomElement(['medical_records', 'prescriptions', 'appointments']),
            ]),
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
            'device_type' => fake()->randomElement(['desktop', 'mobile', 'tablet']),
            'browser' => fake()->randomElement(['Chrome', 'Firefox', 'Safari', 'Edge']),
            'platform' => fake()->randomElement(['Windows', 'Mac', 'Linux', 'iOS', 'Android']),
            'location' => fake()->optional()->city(),
            'session_id' => fake()->uuid(),
            'accessed_at' => fake()->dateTimeBetween('-1 month', 'now'),
            'duration_seconds' => fake()->numberBetween(1, 600),
            'is_legitimate_access' => fake()->boolean(95),
            'justification' => fake()->optional()->sentence(),
            'is_flagged' => fake()->boolean(5),
            'flag_reason' => fake()->optional()->sentence(),
        ];
    }
}
