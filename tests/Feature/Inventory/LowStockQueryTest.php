<?php

use App\Models\MedicalInventoryItem;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('counts low stock items using minimum_stock without errors', function (): void {
    // Given: inventory items with varying quantities
    MedicalInventoryItem::factory()->create([
        'quantity' => 3,
        'minimum_stock' => 5,
    ]);

    MedicalInventoryItem::factory()->create([
        'quantity' => 10,
        'minimum_stock' => 5,
    ]);

    MedicalInventoryItem::factory()->create([
        'quantity' => 0,
        'minimum_stock' => 5,
    ]);

    // When: we query low stock items as the dashboard does
    $count = MedicalInventoryItem::whereColumn('quantity', '<=', 'minimum_stock')
        ->where('quantity', '>', 0)
        ->count();

    // Then: only the item with quantity 3 should be counted
    expect($count)->toBe(1);
});
