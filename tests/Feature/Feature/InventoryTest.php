<?php

use App\Models\InventoryTransaction;
use App\Models\MedicalInventoryItem;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Create admin role with permissions
    $this->adminRole = Role::firstOrCreate(['name' => 'admin'], [
        'display_name' => 'Administrator',
        'description' => 'Admin role',
    ]);

    $inventoryPermission = Permission::firstOrCreate(['name' => 'manage_inventory'], [
        'display_name' => 'Manage Inventory',
        'description' => 'Can manage medical inventory',
    ]);

    $this->adminRole->permissions()->syncWithoutDetaching($inventoryPermission);

    // Create admin user
    $this->admin = User::factory()->create(['is_admin' => true]);
    $this->admin->assignRole($this->adminRole);

    // Create supplier
    $this->supplier = Supplier::firstOrCreate(
        ['name' => 'Test Medical Supplies'],
        [
            'contact_person' => 'John Doe',
            'email' => 'supplier@example.com',
            'phone' => '0123456789',
        ]
    );
});

it('can create inventory item', function () {
    Sanctum::actingAs($this->admin);

    $response = $this->postJson('/admin/inventory', [
        'name' => 'Surgical Gloves',
        'reference_code' => 'MED-001',
        'category' => 'Medical Supplies',
        'description' => 'Latex surgical gloves size M',
        'quantity' => 500,
        'minimum_stock' => 50,
        'unit' => 'box',
        'unit_price' => 15.50,
        'supplier_id' => $this->supplier->id,
        'storage_location' => 'Storage Room A',
    ]);

    $response->assertStatus(302); // Redirect after creation

    $this->assertDatabaseHas('medical_inventory_items', [
        'name' => 'Surgical Gloves',
        'reference_code' => 'MED-001',
        'quantity' => 500,
        'minimum_stock' => 50,
        'status' => 'active',
    ]);
});

it('low stock alert works correctly', function () {
    // Create item with low stock
    $item = MedicalInventoryItem::create([
        'name' => 'Bandages',
        'reference_code' => 'MED-002',
        'category' => 'Supplies',
        'quantity' => 10,
        'minimum_stock' => 50,
        'unit' => 'pack',
        'unit_price' => 5.00,
        'supplier_id' => $this->supplier->id,
        'status' => 'low_stock',
    ]);

    // Check if item is detected as low stock
    expect($item->isLowStock())->toBeTrue();
    expect($item->status)->toBe('low_stock');

    // Get all low stock items
    $lowStockItems = MedicalInventoryItem::lowStock()->get();
    expect($lowStockItems)->toHaveCount(1);
    expect($lowStockItems->first()->id)->toBe($item->id);
});

it('can adjust stock quantity', function () {
    Sanctum::actingAs($this->admin);

    // Create inventory item
    $item = MedicalInventoryItem::create([
        'name' => 'Syringes',
        'reference_code' => 'MED-003',
        'category' => 'Medical Equipment',
        'quantity' => 100,
        'minimum_stock' => 20,
        'unit' => 'piece',
        'unit_price' => 2.50,
        'supplier_id' => $this->supplier->id,
        'status' => 'active',
    ]);

    // Adjust stock using transaction
    $transaction = InventoryTransaction::createTransaction(
        inventoryItemId: $item->id,
        type: 'in',
        quantity: 50,
        reason: 'Restocking',
        reference: 'PO-2025-001',
        unitPrice: 2.50
    );

    $item->refresh();

    // Check quantity is updated
    expect($item->quantity)->toBe(150);

    // Check transaction was recorded
    expect($transaction->quantity_before)->toBe(100);
    expect($transaction->quantity_after)->toBe(150);
});

it('transaction history is recorded correctly', function () {
    Sanctum::actingAs($this->admin);

    // Create inventory item
    $item = MedicalInventoryItem::create([
        'name' => 'Masks',
        'reference_code' => 'MED-004',
        'category' => 'PPE',
        'quantity' => 200,
        'minimum_stock' => 50,
        'unit' => 'box',
        'unit_price' => 12.00,
        'supplier_id' => $this->supplier->id,
        'status' => 'active',
    ]);

    // Create multiple transactions
    InventoryTransaction::createTransaction(
        inventoryItemId: $item->id,
        type: 'in',
        quantity: 100,
        reason: 'Purchase order',
        reference: 'PO-001'
    );

    InventoryTransaction::createTransaction(
        inventoryItemId: $item->id,
        type: 'out',
        quantity: 50,
        reason: 'Department usage',
        reference: 'USE-001'
    );

    InventoryTransaction::createTransaction(
        inventoryItemId: $item->id,
        type: 'out',
        quantity: 25,
        reason: 'Patient care',
        reference: 'USE-002'
    );

    $item->refresh();

    // Check transaction history
    $transactions = $item->transactions()->orderBy('created_at')->get();

    expect($transactions)->toHaveCount(3);

    // Verify first transaction (IN)
    expect($transactions[0]->type)->toBe('in');
    expect($transactions[0]->quantity)->toBe(100);
    expect($transactions[0]->quantity_before)->toBe(200);
    expect($transactions[0]->quantity_after)->toBe(300);

    // Verify second transaction (OUT)
    expect($transactions[1]->type)->toBe('out');
    expect($transactions[1]->quantity)->toBe(50);
    expect($transactions[1]->quantity_before)->toBe(300);
    expect($transactions[1]->quantity_after)->toBe(250);

    // Verify final quantity
    expect($item->quantity)->toBe(225); // 200 + 100 - 50 - 25
});

it('detects expired items', function () {
    // Create expired item
    $expiredItem = MedicalInventoryItem::create([
        'name' => 'Expired Medicine',
        'reference_code' => 'MED-EXP-001',
        'category' => 'Medicines',
        'quantity' => 10,
        'minimum_stock' => 5,
        'unit' => 'bottle',
        'unit_price' => 25.00,
        'supplier_id' => $this->supplier->id,
        'expiration_date' => now()->subDays(10),
    ]);

    // Check if item is detected as expired
    expect($expiredItem->isExpired())->toBeTrue();

    // Get all expired items
    $expiredItems = MedicalInventoryItem::expired()->get();
    expect($expiredItems)->toHaveCount(1);
});

it('validates inventory item creation', function () {
    Sanctum::actingAs($this->admin);

    $response = $this->postJson('/admin/inventory', [
        'name' => '',
        'quantity' => -10, // Negative quantity
        'minimum_stock' => -5,
        'unit_price' => -1.00,
    ]);

    $response->assertStatus(302)
        ->assertSessionHasErrors(['name', 'quantity', 'unit_price']);
});

it('calculates total value correctly', function () {
    $item = MedicalInventoryItem::create([
        'name' => 'Antibiotics',
        'reference_code' => 'MED-005',
        'category' => 'Medicines',
        'quantity' => 50,
        'minimum_stock' => 10,
        'unit' => 'bottle',
        'unit_price' => 45.50,
        'supplier_id' => $this->supplier->id,
        'status' => 'active',
    ]);

    // Check total value calculation
    expect($item->total_value)->toBe(2275.00); // 50 * 45.50
});
