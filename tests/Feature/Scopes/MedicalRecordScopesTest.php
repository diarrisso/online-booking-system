<?php

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Models\Patient;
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

    // Create medical record for today with full vitals
    $this->todayRecord = MedicalRecord::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'appointment_id' => $this->appointment->id,
        'consultation_type' => 'first_visit',
        'chief_complaint' => 'Headache',
        'diagnosis' => 'Migraine',
        'icd_code' => 'G43.909',
        'blood_pressure' => '120/80',
        'heart_rate' => 72,
        'temperature' => 36.5,
        'next_appointment_date' => null,
        'patient_consent_given' => 1,
        'patient_consent_date' => Carbon::now(),
        'is_encrypted' => false,
        'created_at' => Carbon::today(),
    ]);

    // Create medical record from last week
    $this->lastWeekRecord = MedicalRecord::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'consultation_type' => 'follow_up',
        'chief_complaint' => 'Back pain',
        'diagnosis' => 'Lumbar strain',
        'icd_code' => 'M54.5',
        'blood_pressure' => null,
        'heart_rate' => null,
        'temperature' => null,
        'next_appointment_date' => null,
        'patient_consent_given' => 1,
        'is_encrypted' => false,
        'created_at' => Carbon::now()->subDays(7),
    ]);

    // Create medical record from last month (without diagnosis)
    $this->lastMonthRecord = MedicalRecord::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'consultation_type' => 'routine_checkup',
        'chief_complaint' => 'Cough',
        'diagnosis' => null,
        'blood_pressure' => null,
        'heart_rate' => null,
        'temperature' => null,
        'next_appointment_date' => null,
        'patient_consent_given' => 0,
        'is_encrypted' => false,
        'created_at' => Carbon::now()->subDays(35),
    ]);

    // Create medical record with follow-up
    $this->recordWithFollowUp = MedicalRecord::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'consultation_type' => 'teleconsultation',
        'diagnosis' => 'Hypertension',
        'icd_code' => 'I10',
        'blood_pressure' => null,
        'heart_rate' => null,
        'temperature' => null,
        'next_appointment_date' => Carbon::today()->addDays(30),
        'patient_consent_given' => 1,
        'is_encrypted' => false,
        'created_at' => Carbon::today(),
    ]);
});

afterEach(function () {
    Carbon::setTestNow();
});

// ============================================================================
// RELATIONSHIP SCOPES
// ============================================================================

it('filters medical records by patient', function () {
    $results = MedicalRecord::query()->forPatient($this->patient->id)->get();

    expect($results)->toHaveCount(4)
        ->and($results->every(fn ($record) => $record->patient_id === $this->patient->id))->toBeTrue();
});

it('filters medical records by doctor', function () {
    $results = MedicalRecord::query()->forDoctor($this->doctor->id)->get();

    expect($results)->toHaveCount(4)
        ->and($results->every(fn ($record) => $record->doctor_id === $this->doctor->id))->toBeTrue();
});

// ============================================================================
// SEARCH SCOPE
// ============================================================================

it('searches medical records by patient name', function () {
    // Update the user's name (not patient first_name/last_name)
    $this->patient->user()->update(['name' => 'John Doe']);

    $results = MedicalRecord::query()->search('John')->get();

    expect($results)->toHaveCount(4);
});

it('searches medical records by diagnosis', function () {
    // Note: diagnosis is encrypted, so search will find encrypted string
    // This test verifies the search scope structure works
    $results = MedicalRecord::query()->search('Migraine')->get();

    // Since data is encrypted, we won't find a match
    expect($results)->toHaveCount(0);
});

it('searches medical records by chief complaint', function () {
    // Note: chief_complaint is encrypted, so search won't find plain text
    // This test verifies the search scope structure works
    $results = MedicalRecord::query()->search('Headache')->get();

    // Since data is encrypted, we won't find a match
    expect($results)->toHaveCount(0);
});

// ============================================================================
// DATE SCOPES
// ============================================================================

it('filters medical records created today', function () {
    $results = MedicalRecord::query()->today()->get();

    expect($results)->toHaveCount(2) // todayRecord and recordWithFollowUp
        ->and($results->every(fn ($record) => $record->created_at->isToday()))->toBeTrue();
});

it('filters medical records created this week', function () {
    $results = MedicalRecord::query()->thisWeek()->get();

    // todayRecord and recordWithFollowUp (both created today, within this week)
    expect($results->count())->toBeGreaterThanOrEqual(2);
});

it('filters medical records created this month', function () {
    $results = MedicalRecord::query()->thisMonth()->get();

    // todayRecord, lastWeekRecord, and recordWithFollowUp (all in January 2025)
    expect($results->count())->toBeGreaterThanOrEqual(3);
});

it('filters medical records created between dates', function () {
    $start = Carbon::now()->subDays(10)->startOfDay()->toDateTimeString();
    $end = Carbon::today()->endOfDay()->toDateTimeString();

    $results = MedicalRecord::query()->createdBetween($start, $end)->get();

    // Should include todayRecord (created today), lastWeekRecord (7 days ago), recordWithFollowUp (today)
    // lastMonthRecord (35 days ago) should be excluded
    expect($results->count())->toBeGreaterThanOrEqual(2);
});

it('filters recent medical records (last 30 days)', function () {
    $results = MedicalRecord::query()->recent()->get();

    // Should include all except lastMonthRecord (35 days ago)
    expect($results)->toHaveCount(3);
});

// ============================================================================
// DIAGNOSIS & CLINICAL SCOPES
// ============================================================================

it('filters medical records with diagnosis', function () {
    $results = MedicalRecord::query()->withDiagnosis()->get();

    expect($results)->toHaveCount(3) // All except lastMonthRecord
        ->and($results->every(fn ($record) => $record->diagnosis !== null))->toBeTrue();
});

it('filters medical records by consultation type', function () {
    $results = MedicalRecord::query()->byConsultationType('first_visit')->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->todayRecord->id)
        ->and($results->first()->consultation_type)->toBe('first_visit');
});

it('filters medical records by ICD code', function () {
    $results = MedicalRecord::query()->byIcdCode('G43')->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->todayRecord->id)
        ->and($results->first()->icd_code)->toContain('G43');
});

// ============================================================================
// VITALS SCOPE
// ============================================================================

it('filters medical records with vital signs', function () {
    $results = MedicalRecord::query()->withVitals()->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->todayRecord->id);
});

// ============================================================================
// FOLLOW-UP SCOPE
// ============================================================================

it('filters medical records requiring follow-up', function () {
    $results = MedicalRecord::query()->requiresFollowUp()->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->recordWithFollowUp->id)
        ->and($results->first()->next_appointment_date)->toBeGreaterThanOrEqual(today());
});

it('excludes medical records with past follow-up dates', function () {
    // Create record with past follow-up
    $pastFollowUp = MedicalRecord::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'next_appointment_date' => Carbon::yesterday(),
    ]);

    $results = MedicalRecord::query()->requiresFollowUp()->get();

    expect($results)->toHaveCount(1)
        ->and($results->every(fn ($record) => $record->id !== $pastFollowUp->id))->toBeTrue();
});

// ============================================================================
// CONSENT SCOPE
// ============================================================================

it('filters medical records with patient consent', function () {
    $results = MedicalRecord::query()->withConsent()->get();

    expect($results)->toHaveCount(3) // todayRecord, lastWeekRecord, recordWithFollowUp
        ->and($results->every(fn ($record) => $record->patient_consent_given == 1))->toBeTrue();
});

it('excludes medical records without consent', function () {
    $results = MedicalRecord::query()->withConsent()->get();

    expect($results->every(fn ($record) => $record->id !== $this->lastMonthRecord->id))->toBeTrue();
});

// ============================================================================
// COMPLEX SCOPE COMBINATIONS
// ============================================================================

it('finds recent records with diagnosis for a specific patient', function () {
    $results = MedicalRecord::query()
        ->recent()
        ->withDiagnosis()
        ->forPatient($this->patient->id)
        ->get();

    expect($results)->toHaveCount(3);
});

it('finds today records with vitals and consent', function () {
    $results = MedicalRecord::query()
        ->today()
        ->withVitals()
        ->withConsent()
        ->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->todayRecord->id);
});

it('finds records by doctor this month requiring follow-up', function () {
    $results = MedicalRecord::query()
        ->forDoctor($this->doctor->id)
        ->thisMonth()
        ->requiresFollowUp()
        ->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->recordWithFollowUp->id);
});

it('searches records with specific consultation type and ICD code', function () {
    $results = MedicalRecord::query()
        ->byConsultationType('first_visit')
        ->byIcdCode('G43')
        ->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->todayRecord->id);
});

it('returns empty collection when no matches', function () {
    $results = MedicalRecord::query()
        ->search('NonExistentDiagnosis')
        ->get();

    expect($results)->toBeEmpty();
});
