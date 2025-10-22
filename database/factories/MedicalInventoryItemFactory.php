<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MedicalInventoryItem>
 */
class MedicalInventoryItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $quantity = fake()->numberBetween(0, 200);
        $minimumStock = fake()->numberBetween(5, 20);

        return [
            'name' => fake()->randomElement([
                'Seringue 5ml',
                'Gants jetables',
                'Compresses stériles',
                'Alcool 70%',
                'Paracétamol 500mg',
                'Thermomètre digital',
                'Tensiomètre',
                'Bandages',
                'Coton hydrophile',
                'Masques chirurgicaux',
            ]),
            'reference_code' => 'MED-'.fake()->unique()->numerify('######'),
            'category' => fake()->randomElement(['medication', 'medical_equipment', 'consumables', 'office_supplies', 'other']),
            'description' => fake()->optional()->sentence(),
            'quantity' => $quantity,
            'minimum_stock' => $minimumStock,
            'unit' => fake()->randomElement(['pièce', 'boîte', 'paquet', 'litre', 'kg']),
            'unit_price' => fake()->randomFloat(2, 1, 100),
            'expiration_date' => fake()->optional()->dateTimeBetween('now', '+2 years'),
            'supplier_id' => \App\Models\Supplier::factory(),
            'storage_location' => fake()->randomElement(['Armoire A', 'Armoire B', 'Réfrigérateur', 'Entrepôt']),
            'batch_number' => fake()->optional()->numerify('LOT-######'),
            'status' => $quantity <= $minimumStock ? 'low_stock' : 'active',
        ];
    }
}
