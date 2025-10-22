<?php

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\Permission;
use App\Models\Role;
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

    // Create permissions
    $paymentPermission = Permission::firstOrCreate(['name' => 'manage_payments'], [
        'display_name' => 'Manage Payments',
        'description' => 'Can manage payments',
    ]);

    $this->adminRole->permissions()->syncWithoutDetaching($paymentPermission);

    // Create admin user
    $this->admin = User::factory()->create(['is_admin' => true]);
    $this->admin->assignRole($this->adminRole);

    // Create patient and doctor
    $this->patient = Patient::factory()->create();
    $this->doctor = Doctor::factory()->create();

    // Create appointment with all required fields
    $appointmentType = \App\Models\AppointmentType::factory()->create();
    $insurance = \App\Models\Insurance::factory()->create();
    $timeSlot = \App\Models\TimeSlot::factory()->create(['doctor_id' => $this->doctor->id]);

    $this->appointment = Appointment::create([
        'user_id' => $this->patient->user_id,
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'appointment_type_id' => $appointmentType->id,
        'insurance_id' => $insurance->id,
        'time_slot_id' => $timeSlot->id,
        'appointment_date' => now()->addDays(7),
        'status' => 'scheduled',
    ]);
});

it('admin can create payment', function () {
    Sanctum::actingAs($this->admin);

    // Create invoice
    $invoice = Invoice::create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'appointment_id' => $this->appointment->id,
        'subtotal' => 100.00,
        'tax_rate' => 10.00,
        'discount' => 0,
        'total' => 110.00,
        'paid_amount' => 0,
        'balance' => 110.00,
        'payment_status' => 'pending',
        'issue_date' => now(),
        'due_date' => now()->addDays(30),
    ]);

    $response = $this->postJson('/admin/payments', [
        'invoice_id' => $invoice->id,
        'amount' => 110.00,
        'payment_method' => 'cash',
        'payment_date' => now()->format('Y-m-d'),
        'notes' => 'Full payment received',
    ]);

    $response->assertStatus(302); // Redirect after successful creation

    $this->assertDatabaseHas('payments', [
        'invoice_id' => $invoice->id,
        'amount' => 110.00,
        'payment_method' => 'cash',
        'status' => 'completed',
    ]);
});

it('payment updates invoice status', function () {
    Sanctum::actingAs($this->admin);

    // Create invoice with pending status
    $invoice = Invoice::create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'appointment_id' => $this->appointment->id,
        'subtotal' => 100.00,
        'tax_rate' => 10.00,
        'discount' => 0,
        'total' => 110.00,
        'paid_amount' => 0,
        'balance' => 110.00,
        'payment_status' => 'pending',
        'issue_date' => now(),
        'due_date' => now()->addDays(30),
    ]);

    // Record payment via model method
    $invoice->recordPayment(110.00, 'cash', [
        'notes' => 'Full payment',
    ]);

    $invoice->refresh();

    // Check invoice status is updated to paid
    expect($invoice->payment_status)->toBe('paid');
    expect($invoice->paid_amount)->toBe(110.00);
    expect($invoice->balance)->toBe(0.00);
});

it('cannot overpay invoice', function () {
    Sanctum::actingAs($this->admin);

    $invoice = Invoice::create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'appointment_id' => $this->appointment->id,
        'subtotal' => 100.00,
        'tax_rate' => 10.00,
        'discount' => 0,
        'total' => 110.00,
        'paid_amount' => 0,
        'balance' => 110.00,
        'payment_status' => 'pending',
        'issue_date' => now(),
        'due_date' => now()->addDays(30),
    ]);

    $response = $this->postJson('/admin/payments', [
        'invoice_id' => $invoice->id,
        'amount' => 150.00, // More than invoice total
        'payment_method' => 'cash',
        'payment_date' => now()->format('Y-m-d'),
    ]);

    $response->assertStatus(302)
        ->assertSessionHasErrors('amount');
});

it('can export payments to csv', function () {
    Sanctum::actingAs($this->admin);

    // Create invoice and payment
    $invoice = Invoice::create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'appointment_id' => $this->appointment->id,
        'subtotal' => 100.00,
        'tax_rate' => 10.00,
        'discount' => 0,
        'total' => 110.00,
        'paid_amount' => 110.00,
        'balance' => 0,
        'payment_status' => 'paid',
        'issue_date' => now(),
        'due_date' => now()->addDays(30),
    ]);

    Payment::create([
        'invoice_id' => $invoice->id,
        'payment_reference' => 'PAY-TEST-001',
        'amount' => 110.00,
        'payment_method' => 'cash',
        'status' => 'completed',
        'payment_date' => now(),
        'processed_by' => $this->admin->id,
    ]);

    $response = $this->getJson('/admin/payments/export?format=csv');

    $response->assertStatus(200)
        ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
});

it('validates payment creation data', function () {
    Sanctum::actingAs($this->admin);

    $response = $this->postJson('/admin/payments', [
        'invoice_id' => 999999, // Non-existent invoice
        'amount' => -50, // Negative amount
        'payment_method' => 'invalid_method',
    ]);

    $response->assertStatus(302)
        ->assertSessionHasErrors(['invoice_id', 'amount', 'payment_method']);
});

it('tracks payment history correctly', function () {
    Sanctum::actingAs($this->admin);

    $invoice = Invoice::create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'appointment_id' => $this->appointment->id,
        'subtotal' => 100.00,
        'tax_rate' => 10.00,
        'discount' => 0,
        'total' => 110.00,
        'paid_amount' => 0,
        'balance' => 110.00,
        'payment_status' => 'pending',
        'issue_date' => now(),
        'due_date' => now()->addDays(30),
    ]);

    // Make partial payment
    $invoice->recordPayment(50.00, 'cash');

    // Make second payment
    $invoice->recordPayment(60.00, 'credit_card');

    $invoice->refresh();

    // Check we have 2 payments
    expect($invoice->payments)->toHaveCount(2);

    // Check total paid amount
    expect($invoice->paid_amount)->toBe(110.00);

    // Check invoice is fully paid
    expect($invoice->payment_status)->toBe('paid');
});
