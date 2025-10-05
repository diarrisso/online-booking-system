<?php

namespace Database\Seeders;

use App\Models\MedicalInventoryItem;
use App\Models\Supplier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MedicalInventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = Supplier::all();

        if ($suppliers->isEmpty()) {
            $this->command->warn('No suppliers found. Skipping MedicalInventory seeding.');
            return;
        }

        // Create inventory items with suppliers
        foreach (range(1, 30) as $index) {
            MedicalInventoryItem::factory()->create([
                'supplier_id' => $suppliers->random()->id,
            ]);
        }

        $this->command->info('Medical inventory items seeded successfully.');
    }
}
