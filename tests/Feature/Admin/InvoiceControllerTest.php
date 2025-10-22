<?php

use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Seed roles and permissions
    $this->seed(RolesAndPermissionsSeeder::class);

    // Create admin user
    $this->admin = User::factory()->create();
    $this->admin->assignRole(Role::ADMIN);

    // Create regular patient user
    $this->patientUser = User::factory()->create();
    $this->patientUser->assignRole(Role::PATIENT);

    // Create doctor user
    $this->doctorUser = User::factory()->create();
    $this->doctorUser->assignRole(Role::DOCTOR);
    $this->doctor = \App\Models\Doctor::factory()->create(['user_id' => $this->doctorUser->id]);

    // Create test patient and invoice
    $this->patient = Patient::factory()->create();
    $this->invoice = Invoice::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
    ]);
});

describe('Invoice Index', function () {
    it('displays invoices list for admin', function () {
        $response = $this->actingAs($this->admin)->get(route('admin.invoices.index'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page->component('Admin/Invoices/Index'));
    });

    it('denies access to non-admin users', function () {
        $response = $this->actingAs($this->patientUser)->get(route('admin.invoices.index'));

        $response->assertForbidden();
    });

    it('requires authentication', function () {
        $response = $this->get(route('admin.invoices.index'));

        $response->assertRedirect(route('login'));
    });
});

describe('Invoice Show', function () {
    it('displays single invoice for admin', function () {
        $response = $this->actingAs($this->admin)->get(route('admin.invoices.show', $this->invoice));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Invoices/Show')
            ->has('invoice')
        );
    });

    it('denies access to non-admin users', function () {
        $response = $this->actingAs($this->patientUser)->get(route('admin.invoices.show', $this->invoice));

        $response->assertForbidden();
    });
});

describe('Invoice Create', function () {
    it('displays create invoice form', function () {
        $response = $this->actingAs($this->admin)->get(route('admin.invoices.create'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page->component('Admin/Invoices/Create'));
    });

    it('creates new invoice with valid data', function () {
        $invoiceData = [
            'patient_id' => $this->patient->id,
            'invoice_number' => 'INV-2025-001',
            'issue_date' => now()->toDateString(),
            'due_date' => now()->addDays(30)->toDateString(),
            'subtotal' => 100.00,
            'tax' => 20.00,
            'total' => 120.00,
            'payment_status' => 'pending',
            'items' => [
                [
                    'description' => 'Consultation',
                    'quantity' => 1,
                    'unit_price' => 100.00,
                    'total' => 100.00,
                ],
            ],
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.invoices.store'), $invoiceData);

        $response->assertRedirect();
        $this->assertDatabaseHas('invoices', [
            'invoice_number' => 'INV-2025-001',
            'patient_id' => $this->patient->id,
            'total' => 120.00,
        ]);
    });

    it('validates required fields', function ($field) {
        $invoiceData = [
            'patient_id' => $this->patient->id,
            'invoice_number' => 'INV-2025-002',
            'issue_date' => now()->toDateString(),
            'due_date' => now()->addDays(30)->toDateString(),
            'subtotal' => 100.00,
            'tax' => 20.00,
            'total' => 120.00,
        ];

        unset($invoiceData[$field]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.invoices.store'), $invoiceData);

        $response->assertSessionHasErrors($field);
    })->with(['patient_id', 'invoice_number', 'issue_date', 'total']);
});

describe('Invoice Update', function () {
    it('updates invoice with valid data', function () {
        $updateData = [
            'payment_status' => 'paid',
            'notes' => 'Payment received',
        ];

        $response = $this->actingAs($this->admin)
            ->put(route('admin.invoices.update', $this->invoice), $updateData);

        $response->assertRedirect();
        $this->invoice->refresh();
        expect($this->invoice->payment_status)->toBe('paid');
        expect($this->invoice->notes)->toBe('Payment received');
    });

    it('denies update to non-admin users', function () {
        $response = $this->actingAs($this->patientUser)
            ->put(route('admin.invoices.update', $this->invoice), ['notes' => 'Test']);

        $response->assertForbidden();
    });
});

describe('Invoice Delete', function () {
    it('deletes invoice', function () {
        $response = $this->actingAs($this->admin)
            ->delete(route('admin.invoices.destroy', $this->invoice));

        $response->assertRedirect();
        $this->assertSoftDeleted('invoices', ['id' => $this->invoice->id]);
    });

    it('denies deletion to non-admin users', function () {
        $response = $this->actingAs($this->patientUser)
            ->delete(route('admin.invoices.destroy', $this->invoice));

        $response->assertForbidden();
    });
});

describe('Invoice PDF Download', function () {
    it('generates PDF for invoice', function () {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.invoices.download', $this->invoice));

        $response->assertSuccessful();
        $response->assertHeader('Content-Type', 'application/pdf');
    });

    it('denies PDF download to non-admin users', function () {
        $response = $this->actingAs($this->patientUser)
            ->get(route('admin.invoices.download', $this->invoice));

        $response->assertForbidden();
    });
});

describe('Invoice Payment Recording', function () {
    it('records payment for invoice', function () {
        $paymentData = [
            'amount' => 120.00,
            'payment_method' => 'cash',
            'payment_date' => now()->toDateString(),
            'notes' => 'Cash payment received',
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.invoices.record-payment', $this->invoice), $paymentData);

        $response->assertRedirect();
        $this->assertDatabaseHas('payments', [
            'payable_id' => $this->invoice->id,
            'payable_type' => Invoice::class,
            'amount' => 120.00,
            'payment_method' => 'cash',
        ]);
    });

    it('validates payment amount', function () {
        $paymentData = [
            'amount' => -50.00, // Invalid negative amount
            'payment_method' => 'cash',
            'payment_date' => now()->toDateString(),
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.invoices.record-payment', $this->invoice), $paymentData);

        $response->assertSessionHasErrors('amount');
    });
});
