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

    // Create active patient
    $this->activePatient = Patient::factory()->create([
        'first_name' => 'John',
        'last_name' => 'Doe',
        'email' => 'john.doe@example.com',
        'phone' => '123-456-7890',
        'gender' => 'male',
        'blood_type' => 'O+',
        'city' => 'Paris',
        'date_of_birth' => '1990-01-01',
    ]);

    // Create inactive (soft deleted) patient
    $this->inactivePatient = Patient::factory()->create([
        'first_name' => 'Jane',
        'last_name' => 'Smith',
        'email' => 'jane.smith@example.com',
        'gender' => 'female',
        'blood_type' => 'A+',
        'city' => 'Lyon',
        'date_of_birth' => '1985-01-01',
    ]);
    $this->inactivePatient->delete(); // Soft delete

    // Create doctor for relationship tests
    $this->doctor = Doctor::factory()->create();

    // Create insurance for insurance tests
    $this->insurance = Insurance::factory()->create();
});

afterEach(function () {
    Carbon::setTestNow();
});

// ============================================================================
// STATUS SCOPES
// ============================================================================

it('filters active patients', function () {
    $patients = Patient::query()->active()->get();

    expect($patients)->toHaveCount(1)
        ->and($patients->first()->id)->toBe($this->activePatient->id);
});

it('filters inactive patients', function () {
    $patients = Patient::withTrashed()->inactive()->get();

    expect($patients)->toHaveCount(1)
        ->and($patients->first()->id)->toBe($this->inactivePatient->id);
});

// ============================================================================
// AGE SCOPE
// ============================================================================

it('filters patients by minimum age', function () {
    // Patient born in 1990 is 35 years old (test date is 2025-01-15)
    $results = Patient::query()->whereAgeBetween(30)->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->activePatient->id);
});

it('filters patients by maximum age', function () {
    // Patient born in 1990 is 35 years old
    $results = Patient::query()->whereAgeBetween(null, 40)->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->activePatient->id);
});

it('filters patients by age range', function () {
    // Patient born in 1990 is 35 years old
    $results = Patient::query()->whereAgeBetween(30, 40)->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->activePatient->id);
});

// ============================================================================
// INSURANCE SCOPE
// ============================================================================

it('filters patients with insurance', function () {
    // Attach insurance to patient
    $this->activePatient->insurances()->attach($this->insurance->id, [
        'is_primary' => 1,
        'policy_number' => 'POL-123456',
        'start_date' => Carbon::today(),
    ]);

    $results = Patient::query()->hasInsurance()->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->activePatient->id);
});

it('returns empty when no patients have insurance', function () {
    $results = Patient::query()->hasInsurance()->get();

    expect($results)->toBeEmpty();
});

// ============================================================================
// RECENT CREATION SCOPE
// ============================================================================

it('filters recently created patients', function () {
    // Both test patients were just created
    $results = Patient::query()->recentlyCreated()->get();

    expect($results)->toHaveCount(1); // Only active patient
});

it('excludes patients created more than 7 days ago', function () {
    // Create old patient
    Carbon::setTestNow('2025-01-01'); // Go back 14 days
    $oldPatient = Patient::factory()->create();
    Carbon::setTestNow('2025-01-15'); // Return to test date

    $results = Patient::query()->recentlyCreated()->get();

    expect($results)->toHaveCount(1) // Only the activePatient from beforeEach
        ->and($results->first()->id)->not->toBe($oldPatient->id);
});

// ============================================================================
// DOCTOR RELATIONSHIP SCOPES
// ============================================================================

it('filters patients by doctor', function () {
    $this->activePatient->update(['primary_doctor_id' => $this->doctor->id]);

    $results = Patient::query()->forDoctor($this->doctor->id)->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->activePatient->id);
});

it('filters patients without primary doctor', function () {
    // activePatient has no doctor assigned by default
    $results = Patient::query()->withoutPrimaryDoctor()->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->activePatient->id);
});

// ============================================================================
// SEARCH SCOPE
// ============================================================================

it('searches patients by first name', function () {
    $results = Patient::query()->search('John')->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->activePatient->id);
});

it('searches patients by last name', function () {
    $results = Patient::query()->search('Doe')->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->activePatient->id);
});

it('searches patients by email', function () {
    $results = Patient::query()->search('john.doe@example.com')->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->activePatient->id);
});

it('searches patients by phone', function () {
    $results = Patient::query()->search('123-456')->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->activePatient->id);
});

// ============================================================================
// UPCOMING APPOINTMENTS SCOPE
// ============================================================================

it('filters patients with upcoming appointments', function () {
    // Create future appointment
    Appointment::factory()->create([
        'patient_id' => $this->activePatient->id,
        'doctor_id' => $this->doctor->id,
        'appointment_date' => Carbon::today()->addDays(3),
        'status' => 'confirmed',
    ]);

    $results = Patient::query()->withUpcomingAppointments()->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->activePatient->id);
});

it('excludes patients with only past appointments', function () {
    // Create past appointment
    Appointment::factory()->create([
        'patient_id' => $this->activePatient->id,
        'doctor_id' => $this->doctor->id,
        'appointment_date' => Carbon::today()->subDays(3),
        'status' => 'completed',
    ]);

    $results = Patient::query()->withUpcomingAppointments()->get();

    expect($results)->toBeEmpty();
});

it('excludes patients with cancelled appointments', function () {
    // Create cancelled future appointment
    Appointment::factory()->create([
        'patient_id' => $this->activePatient->id,
        'doctor_id' => $this->doctor->id,
        'appointment_date' => Carbon::today()->addDays(3),
        'status' => 'cancelled',
    ]);

    $results = Patient::query()->withUpcomingAppointments()->get();

    expect($results)->toBeEmpty();
});

// ============================================================================
// COMPLEX SCOPE COMBINATIONS
// ============================================================================

it('combines multiple scopes correctly', function () {
    $this->activePatient->update(['primary_doctor_id' => $this->doctor->id]);
    $this->activePatient->insurances()->attach($this->insurance->id, [
        'is_primary' => 1,  // Use integer instead of boolean for SQLite
        'policy_number' => 'POL-789012',
        'start_date' => Carbon::today(),
    ]);

    $results = Patient::query()
        ->active()
        ->forDoctor($this->doctor->id)
        ->hasInsurance()
        ->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->activePatient->id);
});

it('returns empty collection when no matches', function () {
    $results = Patient::query()
        ->search('non-existent-patient')
        ->get();

    expect($results)->toBeEmpty();
});
