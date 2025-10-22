<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Invoice>
 */
class InvoiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 50, 500);
        $discount = fake()->randomFloat(2, 0, $subtotal * 0.2);
        $taxRate = fake()->randomElement([0, 5.5, 10, 20]);
        $taxAmount = ($subtotal - $discount) * ($taxRate / 100);
        $total = $subtotal - $discount + $taxAmount;
        $paidAmount = fake()->boolean(70) ? $total : fake()->randomFloat(2, 0, $total);

        return [
            'invoice_number' => 'INV-'.date('Y').'-'.fake()->unique()->numerify('######'),
            'patient_id' => \App\Models\Patient::factory(),
            'appointment_id' => null,
            'doctor_id' => \App\Models\Doctor::factory(), // Requis (NOT NULL dans la migration)
            'subtotal' => $subtotal,
            'tax_rate' => $taxRate,
            'tax_amount' => $taxAmount,
            'discount' => $discount,
            'total' => $total,
            'payment_status' => fake()->randomElement(['pending', 'partial', 'paid', 'overdue']),
            'paid_amount' => $paidAmount,
            'balance' => $total - $paidAmount,
            'issue_date' => fake()->dateTimeBetween('-2 months', 'now'),
            'due_date' => fake()->dateTimeBetween('now', '+1 month'),
            'paid_date' => $paidAmount >= $total ? fake()->dateTimeBetween('-1 month', 'now') : null,
            'insurance_id' => null, // Nullable pour éviter les contraintes FK
            'insurance_coverage' => fake()->randomFloat(2, 0, $total * 0.8),
            'patient_responsibility' => $total,
            'sent_to_insurance' => fake()->boolean(30),
            'insurance_sent_at' => fake()->optional()->dateTimeBetween('-1 month', 'now'),
            'notes' => fake()->optional()->sentence(),
            'pdf_path' => null,
            'created_by' => null,
            'updated_by' => null,
        ];
    }
}
