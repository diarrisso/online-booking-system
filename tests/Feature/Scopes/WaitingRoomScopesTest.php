<?php

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\WaitingRoom;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    Carbon::setTestNow('2025-01-15 10:00:00');

    $this->doctor = Doctor::factory()->create();
    $this->patient = Patient::factory()->create();

    $this->todayAppointment = Appointment::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'appointment_date' => Carbon::today(),
    ]);

    // Waiting patient (normal priority)
    $this->waitingEntry = WaitingRoom::factory()->create([
        'appointment_id' => $this->todayAppointment->id,
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'status' => 'waiting',
        'priority' => 'normal',
        'checkin_method' => 'self_service',
        'sms_sent' => 0,
        'checked_in_at' => Carbon::now(),
        'wait_time_minutes' => null,
    ]);

    // In consultation patient (high priority)
    $this->inConsultationAppointment = Appointment::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'appointment_date' => Carbon::today(),
    ]);

    $this->inConsultationEntry = WaitingRoom::factory()->create([
        'appointment_id' => $this->inConsultationAppointment->id,
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'status' => 'in_consultation',
        'priority' => 'high',
        'checkin_method' => 'receptionist',
        'sms_sent' => 1,
        'checked_in_at' => Carbon::now(),
        'wait_time_minutes' => 15,
    ]);

    // Completed patient
    $this->completedAppointment = Appointment::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'appointment_date' => Carbon::today(),
    ]);

    $this->completedEntry = WaitingRoom::factory()->create([
        'appointment_id' => $this->completedAppointment->id,
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'status' => 'completed',
        'priority' => 'normal',
        'checkin_method' => 'self_service',
        'sms_sent' => 0,
        'checked_in_at' => Carbon::now(),
        'wait_time_minutes' => 25,
    ]);

    // No-show patient
    $this->noShowAppointment = Appointment::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'appointment_date' => Carbon::today(),
    ]);

    $this->noShowEntry = WaitingRoom::factory()->create([
        'appointment_id' => $this->noShowAppointment->id,
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'status' => 'no_show',
        'priority' => 'low',
        'checkin_method' => 'receptionist',
        'sms_sent' => 1,
        'checked_in_at' => Carbon::now(),
        'wait_time_minutes' => null,
    ]);

    // Urgent patient
    $this->urgentAppointment = Appointment::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'appointment_date' => Carbon::today(),
    ]);

    $this->urgentEntry = WaitingRoom::factory()->create([
        'appointment_id' => $this->urgentAppointment->id,
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'status' => 'checked_in',
        'priority' => 'urgent',
        'checkin_method' => 'receptionist',
        'sms_sent' => 1,
        'checked_in_at' => Carbon::now(),
        'wait_time_minutes' => null,
    ]);

    // Yesterday's entry
    $this->yesterdayAppointment = Appointment::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'appointment_date' => Carbon::yesterday(),
    ]);

    $this->yesterdayEntry = WaitingRoom::factory()->create([
        'appointment_id' => $this->yesterdayAppointment->id,
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'status' => 'completed',
        'priority' => 'normal',
        'checkin_method' => 'self_service',
        'sms_sent' => 0,
        'checked_in_at' => Carbon::now(),
        'wait_time_minutes' => 10,
    ]);
});

afterEach(function () {
    Carbon::setTestNow();
});

// ============================================================================
// DATE SCOPES
// ============================================================================

it('filters entries for today', function () {
    $results = WaitingRoom::query()->today()->get();

    // All except yesterdayEntry
    expect($results)->toHaveCount(5);
});

it('filters entries between dates', function () {
    $start = Carbon::yesterday()->format('Y-m-d');
    $end = Carbon::today()->format('Y-m-d');

    $results = WaitingRoom::query()->betweenDates($start, $end)->get();

    // Should include entries with appointments between yesterday and today
    expect($results->count())->toBeGreaterThanOrEqual(1)
        ->and($results->every(fn ($entry) => Carbon::parse($entry->appointment->appointment_date)->between(Carbon::yesterday(), Carbon::today())))->toBeTrue();
});

// ============================================================================
// STATUS SCOPES
// ============================================================================

it('filters entries by status', function () {
    $waiting = WaitingRoom::query()->byStatus('waiting')->get();
    $completed = WaitingRoom::query()->byStatus('completed')->get();

    expect($waiting)->toHaveCount(1)
        ->and($waiting->first()->id)->toBe($this->waitingEntry->id)
        ->and($completed)->toHaveCount(2); // completedEntry and yesterdayEntry
});

it('filters waiting entries', function () {
    $results = WaitingRoom::query()->waiting()->get();

    expect($results)->toHaveCount(2) // waitingEntry (waiting) and urgentEntry (checked_in)
        ->and($results->every(fn ($entry) => in_array($entry->status, ['checked_in', 'waiting'])))->toBeTrue();
});

it('filters entries in consultation', function () {
    $results = WaitingRoom::query()->inConsultation()->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->inConsultationEntry->id);
});

it('filters completed entries', function () {
    $results = WaitingRoom::query()->completed()->get();

    expect($results)->toHaveCount(2); // completedEntry and yesterdayEntry
});

it('filters no-show entries', function () {
    $results = WaitingRoom::query()->noShow()->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->noShowEntry->id);
});

// ============================================================================
// RELATIONSHIP SCOPES
// ============================================================================

it('filters entries by doctor', function () {
    $results = WaitingRoom::query()->forDoctor($this->doctor->id)->get();

    expect($results)->toHaveCount(6)
        ->and($results->every(fn ($entry) => $entry->doctor_id === $this->doctor->id))->toBeTrue();
});

it('filters entries by patient', function () {
    $results = WaitingRoom::query()->forPatient($this->patient->id)->get();

    expect($results)->toHaveCount(6)
        ->and($results->every(fn ($entry) => $entry->patient_id === $this->patient->id))->toBeTrue();
});

// ============================================================================
// PRIORITY SCOPES
// ============================================================================

it('filters entries by priority', function () {
    $normal = WaitingRoom::query()->byPriority('normal')->get();
    $high = WaitingRoom::query()->byPriority('high')->get();

    expect($normal)->toHaveCount(3) // waitingEntry, completedEntry, yesterdayEntry
        ->and($high)->toHaveCount(1)
        ->and($high->first()->id)->toBe($this->inConsultationEntry->id);
});

it('filters urgent entries', function () {
    $results = WaitingRoom::query()->urgent()->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->urgentEntry->id);
});

it('filters high priority entries', function () {
    $results = WaitingRoom::query()->highPriority()->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->inConsultationEntry->id);
});

it('orders entries by priority', function () {
    $results = WaitingRoom::query()->orderedByPriority()->get();

    // First should be urgent, then high, then normal, then low
    expect($results->first()->id)->toBe($this->urgentEntry->id);
});

// ============================================================================
// SPECIAL CHARACTERISTICS SCOPES
// ============================================================================

it('filters entries with wait time recorded', function () {
    $results = WaitingRoom::query()->withWaitTime()->get();

    expect($results)->toHaveCount(3) // inConsultationEntry (15), completedEntry (25), yesterdayEntry (10)
        ->and($results->every(fn ($entry) => $entry->wait_time_minutes !== null))->toBeTrue();
});

it('filters entries checked in by receptionist', function () {
    $results = WaitingRoom::query()->checkedInByReceptionist()->get();

    expect($results)->toHaveCount(3) // inConsultationEntry, noShowEntry, urgentEntry
        ->and($results->every(fn ($entry) => $entry->checkin_method === 'receptionist'))->toBeTrue();
});

it('filters entries with SMS sent', function () {
    $results = WaitingRoom::query()->smsSent()->get();

    expect($results)->toHaveCount(3) // inConsultationEntry, noShowEntry, urgentEntry
        ->and($results->every(fn ($entry) => $entry->sms_sent == 1))->toBeTrue();
});

// ============================================================================
// COMPLEX SCOPE COMBINATIONS
// ============================================================================

it('finds urgent waiting entries for today', function () {
    $results = WaitingRoom::query()
        ->today()
        ->waiting()
        ->urgent()
        ->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->urgentEntry->id);
});

it('finds completed entries with wait time for a doctor', function () {
    $results = WaitingRoom::query()
        ->completed()
        ->withWaitTime()
        ->forDoctor($this->doctor->id)
        ->get();

    expect($results)->toHaveCount(2); // completedEntry and yesterdayEntry
});

it('returns empty collection when no matches', function () {
    $results = WaitingRoom::query()
        ->byStatus('non_existent_status')
        ->get();

    expect($results)->toBeEmpty();
});
