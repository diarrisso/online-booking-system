<?php

use App\Models\Doctor;
use App\Models\Insurance;
use App\Models\Invoice;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    Carbon::setTestNow('2025-01-15 10:00:00');

    $this->doctor = Doctor::factory()->create();
    $this->patient = Patient::factory()->create();
    $this->insurance = Insurance::factory()->create();

    // Create invoices with different payment statuses
    $this->paidInvoice = Invoice::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'payment_status' => 'paid',
        'total' => 100.00,
        'issue_date' => Carbon::today(),
        'due_date' => Carbon::today()->addDays(30),
        'paid_date' => Carbon::today(),
    ]);

    $this->pendingInvoice = Invoice::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'payment_status' => 'pending',
        'total' => 200.00,
        'issue_date' => Carbon::today()->subDays(10),
        'due_date' => Carbon::today()->addDays(20),
    ]);

    $this->overdueInvoice = Invoice::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'payment_status' => 'pending',
        'total' => 150.00,
        'issue_date' => Carbon::today()->subDays(40),
        'due_date' => Carbon::today()->subDays(10),
    ]);

    $this->partialInvoice = Invoice::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'payment_status' => 'partial',
        'total' => 300.00,
        'paid_amount' => 150.00,
        'issue_date' => Carbon::today()->subDays(5),
        'due_date' => Carbon::today()->addDays(25),
    ]);
});

afterEach(function () {
    Carbon::setTestNow();
});

// ============================================================================
// PAYMENT STATUS SCOPES
// ============================================================================

it('filters paid invoices', function () {
    $invoices = Invoice::query()->paid()->get();

    expect($invoices->count())->toBeGreaterThan(0)
        ->and($invoices->every(fn ($inv) => $inv->payment_status === 'paid'))->toBeTrue();
});

it('filters pending invoices', function () {
    $invoices = Invoice::query()->pending()->get();

    expect($invoices->count())->toBeGreaterThan(0)
        ->and($invoices->every(fn ($inv) => $inv->payment_status === 'pending'))->toBeTrue();
});

it('filters partial payment invoices', function () {
    $invoices = Invoice::query()->partial()->get();

    expect($invoices->count())->toBeGreaterThan(0)
        ->and($invoices->every(fn ($inv) => $inv->payment_status === 'partial'))->toBeTrue();
});

it('filters overdue invoices', function () {
    $invoices = Invoice::query()->overdue()->get();

    expect($invoices->count())->toBeGreaterThan(0);
});

it('filters by payment status', function () {
    $paid = Invoice::query()->status('paid')->get();
    $pending = Invoice::query()->status('pending')->get();

    expect($paid->count())->toBeGreaterThan(0)
        ->and($paid->every(fn ($inv) => $inv->payment_status === 'paid'))->toBeTrue()
        ->and($pending->count())->toBeGreaterThan(0)
        ->and($pending->every(fn ($inv) => $inv->payment_status === 'pending'))->toBeTrue();
});

// ============================================================================
// RELATIONSHIP SCOPES
// ============================================================================

it('filters invoices by patient', function () {
    $invoices = Invoice::query()->forPatient($this->patient->id)->get();

    expect($invoices)->toHaveCount(4);
});

it('filters invoices by doctor', function () {
    $invoices = Invoice::query()->forDoctor($this->doctor->id)->get();

    expect($invoices)->toHaveCount(4);
});

// ============================================================================
// DATE SCOPES
// ============================================================================

it('filters invoices issued this month', function () {
    $invoices = Invoice::query()->thisMonth()->get();

    expect($invoices->count())->toBeGreaterThan(0)
        ->and($invoices->every(fn ($inv) => Carbon::parse($inv->issue_date)->month === now()->month &&
            Carbon::parse($inv->issue_date)->year === now()->year
        ))->toBeTrue();
});

it('filters invoices paid this month', function () {
    $invoices = Invoice::query()->paidThisMonth()->get();

    expect($invoices->count())->toBeGreaterThan(0)
        ->and($invoices->every(fn ($inv) => $inv->payment_status === 'paid'))->toBeTrue();
});

it('filters invoices issued between dates', function () {
    $start = Carbon::today()->subDays(15)->toDateString();
    $end = Carbon::today()->toDateString();

    $invoices = Invoice::query()->issuedBetween($start, $end)->get();

    expect($invoices->count())->toBeGreaterThan(0);
});

it('filters invoices due between dates', function () {
    $start = Carbon::today()->toDateString();
    $end = Carbon::today()->addDays(30)->toDateString();

    $invoices = Invoice::query()->dueBetween($start, $end)->get();

    expect($invoices->count())->toBeGreaterThan(0);
});

// ============================================================================
// AMOUNT SCOPES
// ============================================================================

it('filters invoices by amount range', function () {
    $invoices = Invoice::query()->amountBetween(100.00, 200.00)->get();

    expect($invoices->count())->toBeGreaterThan(0)
        ->and($invoices->every(fn ($inv) => $inv->total >= 100.00 && $inv->total <= 200.00))->toBeTrue();
});

// ============================================================================
// INSURANCE SCOPES
// ============================================================================

it('filters invoices with insurance', function () {
    // Add insurance to one invoice
    $this->paidInvoice->update(['insurance_id' => $this->insurance->id]);

    $invoices = Invoice::query()->withInsurance()->get();

    expect($invoices->count())->toBeGreaterThan(0)
        ->and($invoices->every(fn ($inv) => $inv->insurance_id !== null))->toBeTrue();
});

it('filters invoices without insurance', function () {
    $invoices = Invoice::query()->withoutInsurance()->get();

    expect($invoices->count())->toBeGreaterThan(0)
        ->and($invoices->every(fn ($inv) => $inv->insurance_id === null))->toBeTrue();
});

it('filters invoices sent to insurance', function () {
    $this->paidInvoice->update([
        'insurance_id' => $this->insurance->id,
        'sent_to_insurance' => 1,
    ]);

    $invoices = Invoice::query()->sentToInsurance()->get();

    expect($invoices->count())->toBeGreaterThan(0)
        ->and($invoices->every(fn ($inv) => $inv->sent_to_insurance == 1))->toBeTrue();
});

it('filters invoices not sent to insurance', function () {
    $invoices = Invoice::query()->notSentToInsurance()->get();

    expect($invoices->count())->toBeGreaterThan(0)
        ->and($invoices->every(fn ($inv) => $inv->sent_to_insurance == 0))->toBeTrue();
});

// ============================================================================
// SEARCH SCOPE
// ============================================================================

it('searches invoices by invoice number', function () {
    $this->paidInvoice->update(['invoice_number' => 'INV-2025-001']);

    $results = Invoice::query()->search('INV-2025-001')->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->invoice_number)->toBe('INV-2025-001');
});

it('searches invoices by patient name', function () {
    $this->patient->user->update(['name' => 'John Doe']);

    $results = Invoice::query()->search('John')->get();

    expect($results)->toHaveCount(4);
});

// ============================================================================
// COMPLEX SCOPE COMBINATIONS
// ============================================================================

it('finds overdue unpaid invoices for a patient', function () {
    $results = Invoice::query()
        ->overdue()
        ->forPatient($this->patient->id)
        ->get();

    expect($results->count())->toBeGreaterThan(0);
});

it('finds this month paid invoices within amount range', function () {
    $results = Invoice::query()
        ->paidThisMonth()
        ->amountBetween(50.00, 150.00)
        ->get();

    expect($results->count())->toBeGreaterThan(0)
        ->and($results->every(fn ($inv) => $inv->payment_status === 'paid'))->toBeTrue()
        ->and($results->every(fn ($inv) => $inv->total >= 50.00 && $inv->total <= 150.00))->toBeTrue();
});

it('returns empty collection when no matches', function () {
    $results = Invoice::query()
        ->search('NonExistentInvoice')
        ->get();

    expect($results)->toBeEmpty();
});
