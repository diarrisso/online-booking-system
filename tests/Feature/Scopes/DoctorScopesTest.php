<?php

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Specialization;
use App\Models\TimeSlot;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    Carbon::setTestNow('2025-01-15 10:00:00');

    $this->cardiology = Specialization::create(['name' => 'Cardiology', 'description' => 'Heart specialist']);
    $this->pediatrics = Specialization::create(['name' => 'Pediatrics', 'description' => 'Child specialist']);

    // Create active doctor with license
    $this->activeDoctor = Doctor::factory()->create([
        'first_name' => 'John',
        'last_name' => 'Smith',
        'phone' => '+33612345678',
        'specialization_id' => $this->cardiology->id,
        'consultation_fee' => 75.00,
        'license_number' => 'LIC-12345',
        'created_at' => Carbon::today(),
    ]);

    // Create another active doctor
    $this->pediatricsDoctor = Doctor::factory()->create([
        'first_name' => 'Jane',
        'last_name' => 'Doe',
        'phone' => '+33698765432',
        'specialization_id' => $this->pediatrics->id,
        'consultation_fee' => 60.00,
        'license_number' => 'LIC-67890',
        'created_at' => Carbon::today()->subDays(10),
    ]);

    // Create doctor without license
    $this->unlicensedDoctor = Doctor::factory()->create([
        'first_name' => 'Mike',
        'last_name' => 'Wilson',
        'specialization_id' => $this->cardiology->id,
        'consultation_fee' => 50.00,
        'license_number' => null,
        'created_at' => Carbon::today()->subMonths(2),
    ]);

    // Create expensive doctor
    $this->expensiveDoctor = Doctor::factory()->create([
        'first_name' => 'Sarah',
        'last_name' => 'Brown',
        'specialization_id' => $this->cardiology->id,
        'consultation_fee' => 150.00,
        'license_number' => 'LIC-99999',
        'created_at' => Carbon::today(),
    ]);
});

afterEach(function () {
    Carbon::setTestNow();
});

// ============================================================================
// ACTIVE/INACTIVE SCOPES
// ============================================================================

it('filters active doctors', function () {
    $results = Doctor::query()->active()->get();

    expect($results)->toHaveCount(4) // All have associated users
        ->and($results->every(fn ($doc) => $doc->user !== null))->toBeTrue();
});

it('filters inactive doctors', function () {
    // Soft delete one doctor
    $this->unlicensedDoctor->delete();

    $results = Doctor::query()->inactive()->withTrashed()->get();

    expect($results->count())->toBeGreaterThanOrEqual(1);
});

// ============================================================================
// SPECIALIZATION SCOPE
// ============================================================================

it('filters doctors by specialization', function () {
    $cardiologists = Doctor::query()->bySpecialization($this->cardiology->id)->get();
    $pediatricians = Doctor::query()->bySpecialization($this->pediatrics->id)->get();

    expect($cardiologists)->toHaveCount(3) // activeDoctor, unlicensedDoctor, expensiveDoctor
        ->and($cardiologists->every(fn ($doc) => $doc->specialization_id === $this->cardiology->id))->toBeTrue()
        ->and($pediatricians)->toHaveCount(1)
        ->and($pediatricians->first()->id)->toBe($this->pediatricsDoctor->id);
});

// ============================================================================
// SEARCH SCOPE
// ============================================================================

it('searches doctors by first name', function () {
    $results = Doctor::query()->search('John')->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->activeDoctor->id);
});

it('searches doctors by last name', function () {
    $results = Doctor::query()->search('Wilson')->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->unlicensedDoctor->id);
});

it('searches doctors by phone', function () {
    $results = Doctor::query()->search('612345678')->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->activeDoctor->id);
});

it('searches doctors by email', function () {
    $this->activeDoctor->user->update(['email' => 'john.smith@clinic.com']);

    $results = Doctor::query()->search('john.smith')->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->activeDoctor->id);
});

// ============================================================================
// APPOINTMENT SCOPES
// ============================================================================

it('filters doctors with upcoming appointments', function () {
    Appointment::factory()->create([
        'doctor_id' => $this->activeDoctor->id,
        'appointment_date' => Carbon::tomorrow(),
    ]);

    $results = Doctor::query()->withUpcomingAppointments()->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->activeDoctor->id);
});

it('filters doctors without upcoming appointments', function () {
    Appointment::factory()->create([
        'doctor_id' => $this->activeDoctor->id,
        'appointment_date' => Carbon::tomorrow(),
    ]);

    $results = Doctor::query()->withoutUpcomingAppointments()->get();

    // Should not include activeDoctor (has upcoming appointment)
    expect($results->every(fn ($doc) => $doc->id !== $this->activeDoctor->id))->toBeTrue();
});

// ============================================================================
// TIMESLOT SCOPE
// ============================================================================

it('filters doctors with available time slots', function () {
    TimeSlot::factory()->create([
        'doctor_id' => $this->pediatricsDoctor->id,
        'date' => Carbon::tomorrow()->format('Y-m-d'),
        'is_available' => true,
    ]);

    $results = Doctor::query()->withAvailableSlots()->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->pediatricsDoctor->id);
});

// ============================================================================
// FEE RANGE SCOPE
// ============================================================================

it('filters doctors by minimum consultation fee', function () {
    $results = Doctor::query()->byFeeRange(70)->get();

    expect($results)->toHaveCount(2) // activeDoctor (75) and expensiveDoctor (150)
        ->and($results->every(fn ($doc) => $doc->consultation_fee >= 70))->toBeTrue();
});

it('filters doctors by fee range', function () {
    $results = Doctor::query()->byFeeRange(55, 80)->get();

    expect($results)->toHaveCount(2) // pediatricsDoctor (60) and activeDoctor (75)
        ->and($results->every(fn ($doc) => $doc->consultation_fee >= 55 && $doc->consultation_fee <= 80))->toBeTrue();
});

// ============================================================================
// DATE & LICENSE SCOPES
// ============================================================================

it('filters doctors created this month', function () {
    $results = Doctor::query()->thisMonth()->get();

    expect($results)->toHaveCount(3); // activeDoctor, expensiveDoctor, pediatricsDoctor (10 days ago)
});

it('filters licensed doctors', function () {
    $results = Doctor::query()->licensed()->get();

    expect($results)->toHaveCount(3) // All except unlicensedDoctor
        ->and($results->every(fn ($doc) => $doc->license_number !== null))->toBeTrue();
});

// ============================================================================
// COMPLEX SCOPE COMBINATIONS
// ============================================================================

it('finds licensed cardiologists with high fees', function () {
    $results = Doctor::query()
        ->licensed()
        ->bySpecialization($this->cardiology->id)
        ->byFeeRange(100)
        ->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->expensiveDoctor->id);
});

it('finds active doctors created this month by specialization', function () {
    $results = Doctor::query()
        ->active()
        ->thisMonth()
        ->bySpecialization($this->cardiology->id)
        ->get();

    expect($results)->toHaveCount(2); // activeDoctor and expensiveDoctor
});

it('returns empty collection when no matches', function () {
    $results = Doctor::query()
        ->search('NonExistentDoctor')
        ->get();

    expect($results)->toBeEmpty();
});
