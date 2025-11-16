<?php

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Prescription;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    Carbon::setTestNow('2025-01-15 10:00:00');

    $this->doctor = Doctor::factory()->create();
    $this->patient = Patient::factory()->create([
        'first_name' => 'John',
        'last_name' => 'Doe',
    ]);
    $this->appointment = Appointment::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'appointment_date' => Carbon::today(),
    ]);
    $this->medicalRecord = MedicalRecord::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'appointment_id' => $this->appointment->id,
    ]);

    // Create active prescription (valid and not expired)
    $this->activePrescription = Prescription::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'medical_record_id' => $this->medicalRecord->id,
        'prescription_number' => 'ORD-ACTIVE001',
        'status' => 'active',
        'prescription_type' => 'standard',
        'prescription_date' => Carbon::today(),
        'valid_until' => Carbon::today()->addMonths(3),
        'is_renewable' => 1,
        'is_narcotic' => 0,
        'requires_id_verification' => 0,
        'renewal_count' => 0,
    ]);

    // Create expired prescription
    $this->expiredPrescription = Prescription::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'prescription_number' => 'ORD-EXPIRED001',
        'status' => 'active',
        'prescription_type' => 'standard',
        'prescription_date' => Carbon::today()->subMonths(4),
        'valid_until' => Carbon::today()->subDays(10),
        'is_renewable' => 0,
        'is_narcotic' => 0,
        'requires_id_verification' => 0,
        'renewal_count' => 0,
    ]);

    // Create dispensed prescription
    $this->dispensedPrescription = Prescription::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'prescription_number' => 'ORD-DISPENSED001',
        'status' => 'dispensed',
        'prescription_type' => 'chronic',
        'prescription_date' => Carbon::today()->subDays(5),
        'valid_until' => Carbon::today()->addMonths(2),
        'dispensed_at' => Carbon::now(),
        'is_renewable' => 1,
        'is_narcotic' => 0,
        'requires_id_verification' => 0,
        'renewal_count' => 1,
    ]);

    // Create cancelled prescription
    $this->cancelledPrescription = Prescription::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'prescription_number' => 'ORD-CANCELLED001',
        'status' => 'cancelled',
        'prescription_type' => 'hospital',
        'prescription_date' => Carbon::today()->subDays(2),
        'valid_until' => Carbon::today()->addMonths(1),
        'is_renewable' => 0,
        'is_narcotic' => 0,
        'requires_id_verification' => 0,
        'renewal_count' => 0,
    ]);

    // Create narcotic prescription
    $this->narcoticPrescription = Prescription::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'prescription_number' => 'ORD-NARCOTIC001',
        'status' => 'active',
        'prescription_type' => 'secure',
        'prescription_date' => Carbon::today(),
        'valid_until' => Carbon::today()->addMonth(),
        'is_renewable' => 0,
        'is_narcotic' => 1,
        'requires_id_verification' => 1,
        'renewal_count' => 0,
    ]);

    // Create prescription expiring soon (in 5 days)
    $this->expiringSoonPrescription = Prescription::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'prescription_number' => 'ORD-EXPIRING001',
        'status' => 'active',
        'prescription_type' => 'standard',
        'prescription_date' => Carbon::today()->subMonths(2)->addDays(26),
        'valid_until' => Carbon::today()->addDays(5),
        'is_renewable' => 1,
        'is_narcotic' => 0,
        'requires_id_verification' => 0,
        'renewal_count' => 0,
    ]);

    // Create old prescription (>30 days ago)
    $this->oldPrescription = Prescription::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'status' => 'dispensed',
        'prescription_type' => 'standard',
        'prescription_date' => Carbon::today()->subDays(45),
        'valid_until' => Carbon::today()->addMonths(1),
        'is_renewable' => 0,
        'is_narcotic' => 0,
        'requires_id_verification' => 0,
        'renewal_count' => 0,
    ]);
});

afterEach(function () {
    Carbon::setTestNow();
});

// ============================================================================
// STATUS SCOPES
// ============================================================================

it('filters active prescriptions', function () {
    $results = Prescription::query()->active()->get();

    expect($results->count())->toBeGreaterThan(0)
        ->and($results->every(fn ($rx) => $rx->status === 'active' && $rx->valid_until >= now()))->toBeTrue();
});

it('filters expired prescriptions', function () {
    $results = Prescription::query()->expired()->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->expiredPrescription->id);
});

it('filters dispensed prescriptions', function () {
    $results = Prescription::query()->dispensed()->get();

    expect($results->count())->toBeGreaterThanOrEqual(1)
        ->and($results->every(fn ($rx) => $rx->status === 'dispensed'))->toBeTrue();
});

it('filters cancelled prescriptions', function () {
    $results = Prescription::query()->cancelled()->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->cancelledPrescription->id);
});

it('filters prescriptions by status', function () {
    $active = Prescription::query()->status('active')->get();
    $dispensed = Prescription::query()->status('dispensed')->get();

    expect($active->count())->toBeGreaterThan(0)
        ->and($active->every(fn ($rx) => $rx->status === 'active'))->toBeTrue()
        ->and($dispensed->count())->toBeGreaterThan(0)
        ->and($dispensed->every(fn ($rx) => $rx->status === 'dispensed'))->toBeTrue();
});

// ============================================================================
// RELATIONSHIP SCOPES
// ============================================================================

it('filters prescriptions by patient', function () {
    $results = Prescription::query()->forPatient($this->patient->id)->get();

    expect($results)->toHaveCount(7)
        ->and($results->every(fn ($rx) => $rx->patient_id === $this->patient->id))->toBeTrue();
});

it('filters prescriptions by doctor', function () {
    $results = Prescription::query()->forDoctor($this->doctor->id)->get();

    expect($results)->toHaveCount(7)
        ->and($results->every(fn ($rx) => $rx->doctor_id === $this->doctor->id))->toBeTrue();
});

// ============================================================================
// SEARCH SCOPE
// ============================================================================

it('searches prescriptions by prescription number', function () {
    $results = Prescription::query()->search('ORD-ACTIVE001')->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->activePrescription->id);
});

it('searches prescriptions by patient name', function () {
    $this->patient->user->update(['name' => 'John Doe']);

    $results = Prescription::query()->search('John')->get();

    expect($results)->toHaveCount(7); // All prescriptions belong to this patient
});

// ============================================================================
// SPECIAL CHARACTERISTICS SCOPES
// ============================================================================

it('filters renewable prescriptions', function () {
    $results = Prescription::query()->renewable()->get();

    expect($results->count())->toBeGreaterThan(0)
        ->and($results->every(fn ($rx) => $rx->is_renewable == 1))->toBeTrue();
});

it('filters narcotic prescriptions', function () {
    $results = Prescription::query()->narcotic()->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->narcoticPrescription->id)
        ->and($results->first()->is_narcotic)->toBeTrue(); // Casted to boolean
});

it('filters prescriptions requiring ID verification', function () {
    $results = Prescription::query()->requiresIdVerification()->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->narcoticPrescription->id);
});

it('filters prescriptions with renewals', function () {
    $results = Prescription::query()->hasRenewals()->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->dispensedPrescription->id)
        ->and($results->first()->renewal_count)->toBeGreaterThan(0);
});

// ============================================================================
// DATE & VALIDITY SCOPES
// ============================================================================

it('filters prescriptions expiring soon', function () {
    $results = Prescription::query()->expiringSoon()->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->expiringSoonPrescription->id);
});

it('filters prescriptions created this month', function () {
    $results = Prescription::query()->thisMonth()->get();

    // activePrescription, narcoticPrescription, expiringSoonPrescription (indirectly), cancelledPrescription
    expect($results->count())->toBeGreaterThanOrEqual(2);
});

it('filters prescriptions valid on a specific date', function () {
    $futureDate = Carbon::today()->addMonths(2)->toDateString();

    $results = Prescription::query()->validOn($futureDate)->get();

    // activePrescription (valid for 3 months), narcoticPrescription (valid for 1 month won't be included)
    expect($results->count())->toBeGreaterThanOrEqual(1);
});

it('filters prescriptions created between dates', function () {
    $start = Carbon::today()->subDays(10)->toDateString();
    $end = Carbon::today()->toDateString();

    $results = Prescription::query()->createdBetween($start, $end)->get();

    // Should include: activePrescription, dispensedPrescription (5 days ago),
    // cancelledPrescription (2 days ago), narcoticPrescription
    // expiringSoonPrescription is from 2 months ago minus 26 days, so outside range
    expect($results->count())->toBeGreaterThanOrEqual(2);
});

it('filters recent prescriptions (last 30 days)', function () {
    $results = Prescription::query()->recent()->get();

    // Should exclude: oldPrescription (45 days ago), expiredPrescription (4 months ago)
    // Should include: activePrescription, dispensedPrescription, cancelledPrescription, narcoticPrescription
    expect($results->count())->toBeGreaterThanOrEqual(4);
});

// ============================================================================
// TYPE SCOPE
// ============================================================================

it('filters prescriptions by type', function () {
    $standard = Prescription::query()->byType('standard')->get();
    $chronic = Prescription::query()->byType('chronic')->get();
    $secure = Prescription::query()->byType('secure')->get();
    $hospital = Prescription::query()->byType('hospital')->get();

    expect($standard->count())->toBeGreaterThan(0)
        ->and($standard->every(fn ($rx) => $rx->prescription_type === 'standard'))->toBeTrue()
        ->and($chronic->count())->toBeGreaterThan(0)
        ->and($chronic->every(fn ($rx) => $rx->prescription_type === 'chronic'))->toBeTrue()
        ->and($secure->count())->toBeGreaterThan(0)
        ->and($secure->every(fn ($rx) => $rx->prescription_type === 'secure'))->toBeTrue()
        ->and($hospital->count())->toBeGreaterThan(0)
        ->and($hospital->every(fn ($rx) => $rx->prescription_type === 'hospital'))->toBeTrue();
});

// ============================================================================
// COMPLEX SCOPE COMBINATIONS
// ============================================================================

it('finds active renewable prescriptions for a patient', function () {
    $results = Prescription::query()
        ->active()
        ->renewable()
        ->forPatient($this->patient->id)
        ->get();

    expect($results->count())->toBeGreaterThan(0);
});

it('finds narcotic prescriptions requiring verification', function () {
    $results = Prescription::query()
        ->narcotic()
        ->requiresIdVerification()
        ->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->narcoticPrescription->id);
});

it('finds recent active prescriptions by doctor', function () {
    $results = Prescription::query()
        ->recent()
        ->active()
        ->forDoctor($this->doctor->id)
        ->get();

    expect($results->count())->toBeGreaterThan(0);
});

it('finds expiring prescriptions that are renewable', function () {
    $results = Prescription::query()
        ->expiringSoon()
        ->renewable()
        ->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->expiringSoonPrescription->id);
});

it('returns empty collection when no matches', function () {
    $results = Prescription::query()
        ->search('NonExistentPrescription')
        ->get();

    expect($results)->toBeEmpty();
});
