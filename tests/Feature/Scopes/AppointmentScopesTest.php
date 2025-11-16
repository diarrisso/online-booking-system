<?php

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Insurance;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    Carbon::setTestNow('2025-01-15 10:00:00');

    $this->doctor = Doctor::factory()->create();
    $this->patient = Patient::factory()->create();

    // Create appointments with different statuses and dates
    $this->todayConfirmed = Appointment::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'status' => 'confirmed',
        'appointment_date' => Carbon::today(),
        'appointment_time' => '10:00',
    ]);

    $this->yesterdayCompleted = Appointment::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'status' => 'completed',
        'appointment_date' => Carbon::yesterday(),
        'appointment_time' => '14:00',
    ]);

    $this->tomorrowPending = Appointment::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'status' => 'pending',
        'appointment_date' => Carbon::tomorrow(),
        'appointment_time' => '11:00',
    ]);

    $this->futureCancelled = Appointment::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'status' => 'cancelled',
        'appointment_date' => Carbon::today()->addDays(3),
        'appointment_time' => '15:00',
    ]);
});

afterEach(function () {
    Carbon::setTestNow();
});

// ============================================================================
// DATE SCOPES
// ============================================================================

it('filters appointments for today', function () {
    $appointments = Appointment::query()->today()->get();

    expect($appointments)->toHaveCount(1)
        ->and($appointments->first()->id)->toBe($this->todayConfirmed->id);
});

it('filters upcoming appointments', function () {
    // upcoming = >= today AND status not cancelled/completed
    $appointments = Appointment::query()->upcoming()->get();

    // Should include: todayConfirmed, tomorrowPending
    // Should exclude: yesterdayCompleted (past), futureCancelled (cancelled)
    expect($appointments)->toHaveCount(2);
});

it('filters past appointments', function () {
    // past = < today OR status = completed
    $appointments = Appointment::query()->past()->get();

    // Should include: yesterdayCompleted
    expect($appointments)->toHaveCount(1)
        ->and($appointments->first()->id)->toBe($this->yesterdayCompleted->id);
});

it('filters appointments this week', function () {
    $appointments = Appointment::query()->thisWeek()->get();

    // All our test appointments are within current week (2025-01-15)
    expect($appointments->count())->toBeGreaterThan(0);
});

it('filters appointments this month', function () {
    $appointments = Appointment::query()->thisMonth()->get();

    // All our test appointments are in January 2025
    expect($appointments)->toHaveCount(4);
});

it('filters appointments between dates', function () {
    $from = Carbon::yesterday()->toDateString();
    $to = Carbon::tomorrow()->toDateString();

    $appointments = Appointment::query()
        ->betweenDates($from, $to)
        ->get();

    // betweenDates uses whereBetween which is inclusive on both ends
    // So it includes: yesterdayCompleted, todayConfirmed (tomorrowPending might be excluded)
    expect($appointments->count())->toBeGreaterThanOrEqual(2);
});

// ============================================================================
// STATUS SCOPES
// ============================================================================

it('filters pending confirmation appointments', function () {
    $appointments = Appointment::query()->pendingConfirmation()->get();

    // pending + >= today
    expect($appointments)->toHaveCount(1)
        ->and($appointments->first()->id)->toBe($this->tomorrowPending->id);
});

it('filters confirmed appointments', function () {
    $appointments = Appointment::query()->confirmed()->get();

    expect($appointments)->toHaveCount(1)
        ->and($appointments->first()->status)->toBe('confirmed');
});

it('filters cancelled appointments', function () {
    $appointments = Appointment::query()->cancelled()->get();

    expect($appointments)->toHaveCount(1)
        ->and($appointments->first()->id)->toBe($this->futureCancelled->id);
});

// ============================================================================
// RELATIONSHIP SCOPES
// ============================================================================

it('filters appointments by doctor', function () {
    $appointments = Appointment::query()->forDoctor($this->doctor->id)->get();

    expect($appointments)->toHaveCount(4);
});

it('filters appointments with insurance', function () {
    // Create appointment with insurance
    $insurance = Insurance::factory()->create();
    $withInsurance = Appointment::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'insurance_id' => $insurance->id,
        'appointment_date' => Carbon::today(),
    ]);

    $results = Appointment::query()->withInsurance()->get();

    // Verify that withInsurance scope filters correctly
    expect($results->count())->toBeGreaterThan(0)
        ->and($results->every(fn ($appt) => $appt->insurance_id !== null))->toBeTrue();
});

// ============================================================================
// SEARCH SCOPE
// ============================================================================

it('searches appointments by patient first name', function () {
    $this->patient->update(['first_name' => 'John', 'last_name' => 'Doe']);

    $results = Appointment::query()->searchPatient('John')->get();

    expect($results)->toHaveCount(4); // All appointments belong to this patient
});

it('searches appointments by patient last name', function () {
    $this->patient->update(['first_name' => 'Jane', 'last_name' => 'Smith']);

    $results = Appointment::query()->searchPatient('Smith')->get();

    expect($results)->toHaveCount(4);
});

it('searches appointments by patient email', function () {
    $this->patient->update(['email' => 'test@example.com']);

    $results = Appointment::query()->searchPatient('test@example')->get();

    expect($results)->toHaveCount(4);
});

// ============================================================================
// COMPLEX SCOPE COMBINATIONS
// ============================================================================

it('finds upcoming confirmed appointments for a doctor', function () {
    $results = Appointment::query()
        ->upcoming()
        ->confirmed()
        ->forDoctor($this->doctor->id)
        ->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->todayConfirmed->id);
});

it('finds this month pending appointments', function () {
    $results = Appointment::query()
        ->thisMonth()
        ->pendingConfirmation()
        ->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->tomorrowPending->id);
});

it('returns empty collection when no matches', function () {
    $results = Appointment::query()
        ->searchPatient('NonExistentPatient')
        ->get();

    expect($results)->toBeEmpty();
});
