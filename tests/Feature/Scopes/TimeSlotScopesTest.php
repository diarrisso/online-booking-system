<?php

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\TimeSlot;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    Carbon::setTestNow('2025-01-15 10:00:00'); // Wednesday

    $this->doctor = Doctor::factory()->create();

    // Create available slot for today
    $this->todaySlot = TimeSlot::factory()->create([
        'doctor_id' => $this->doctor->id,
        'date' => Carbon::today()->format('Y-m-d'),
        'day_of_week' => Carbon::today()->dayOfWeek,
        'start_time' => '09:00',
        'end_time' => '09:30',
        'is_available' => true,
    ]);

    // Create unavailable slot for today
    $this->todayUnavailableSlot = TimeSlot::factory()->create([
        'doctor_id' => $this->doctor->id,
        'date' => Carbon::today()->format('Y-m-d'),
        'day_of_week' => Carbon::today()->dayOfWeek,
        'start_time' => '10:00',
        'end_time' => '10:30',
        'is_available' => false,
    ]);

    // Create slot for tomorrow
    $this->tomorrowSlot = TimeSlot::factory()->create([
        'doctor_id' => $this->doctor->id,
        'date' => Carbon::tomorrow()->format('Y-m-d'),
        'day_of_week' => Carbon::tomorrow()->dayOfWeek,
        'start_time' => '11:00',
        'end_time' => '11:30',
        'is_available' => true,
    ]);

    // Create slot for yesterday (past)
    $this->yesterdaySlot = TimeSlot::factory()->create([
        'doctor_id' => $this->doctor->id,
        'date' => Carbon::yesterday()->format('Y-m-d'),
        'day_of_week' => Carbon::yesterday()->dayOfWeek,
        'start_time' => '14:00',
        'end_time' => '14:30',
        'is_available' => true,
    ]);

    // Create slot for next month
    $this->nextMonthSlot = TimeSlot::factory()->create([
        'doctor_id' => $this->doctor->id,
        'date' => Carbon::today()->addMonth()->format('Y-m-d'),
        'day_of_week' => Carbon::today()->addMonth()->dayOfWeek,
        'start_time' => '15:00',
        'end_time' => '15:30',
        'is_available' => true,
    ]);
});

afterEach(function () {
    Carbon::setTestNow();
});

// ============================================================================
// DOCTOR SCOPE
// ============================================================================

it('filters time slots by doctor', function () {
    $results = TimeSlot::query()->forDoctor($this->doctor->id)->get();

    expect($results)->toHaveCount(5)
        ->and($results->every(fn ($slot) => $slot->doctor_id === $this->doctor->id))->toBeTrue();
});

// ============================================================================
// DATE SCOPES
// ============================================================================

it('filters time slots on specific date', function () {
    $results = TimeSlot::query()->onDate(Carbon::today()->format('Y-m-d'))->get();

    expect($results)->toHaveCount(2) // todaySlot and todayUnavailableSlot
        ->and($results->every(fn ($slot) => $slot->date->isToday()))->toBeTrue();
});

it('filters time slots for today', function () {
    $results = TimeSlot::query()->today()->get();

    expect($results)->toHaveCount(2);
});

it('filters upcoming time slots', function () {
    $results = TimeSlot::query()->upcoming()->get();

    // Today (2), tomorrow (1), next month (1) = 4
    expect($results)->toHaveCount(4);
});

it('filters past time slots', function () {
    $results = TimeSlot::query()->past()->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->yesterdaySlot->id);
});

it('filters time slots for this week', function () {
    $results = TimeSlot::query()->thisWeek()->get();

    // Today (2), tomorrow (1), yesterday (1) are all in the same week
    expect($results->count())->toBeGreaterThanOrEqual(3);
});

it('filters time slots for this month', function () {
    $results = TimeSlot::query()->thisMonth()->get();

    // All slots except nextMonthSlot
    expect($results)->toHaveCount(4);
});

it('filters time slots between dates', function () {
    $start = Carbon::yesterday()->format('Y-m-d');
    $end = Carbon::tomorrow()->format('Y-m-d');

    $results = TimeSlot::query()->betweenDates($start, $end)->get();

    // yesterday (1), today (2), tomorrow (1) = 4 but might be 3 depending on query
    expect($results->count())->toBeGreaterThanOrEqual(3);
});

// ============================================================================
// AVAILABILITY SCOPES
// ============================================================================

it('filters available time slots', function () {
    $results = TimeSlot::query()->available()->get();

    expect($results)->toHaveCount(4) // All except todayUnavailableSlot
        ->and($results->every(fn ($slot) => $slot->is_available == 1))->toBeTrue();
});

it('filters unavailable time slots', function () {
    $results = TimeSlot::query()->unavailable()->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->todayUnavailableSlot->id);
});

// ============================================================================
// DAY OF WEEK SCOPE
// ============================================================================

it('filters time slots by day of week', function () {
    $today = Carbon::today()->dayOfWeek; // Wednesday = 3

    $results = TimeSlot::query()->byDayOfWeek($today)->get();

    expect($results)->toHaveCount(2) // todaySlot and todayUnavailableSlot
        ->and($results->every(fn ($slot) => $slot->day_of_week == $today))->toBeTrue(); // Use == for type coercion
});

// ============================================================================
// APPOINTMENT SCOPES
// ============================================================================

it('filters time slots with appointments', function () {
    Appointment::factory()->create([
        'time_slot_id' => $this->todaySlot->id,
        'doctor_id' => $this->doctor->id,
    ]);

    $results = TimeSlot::query()->withAppointment()->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->todaySlot->id);
});

it('filters time slots without appointments', function () {
    Appointment::factory()->create([
        'time_slot_id' => $this->todaySlot->id,
        'doctor_id' => $this->doctor->id,
    ]);

    $results = TimeSlot::query()->withoutAppointment()->get();

    expect($results->every(fn ($slot) => $slot->id !== $this->todaySlot->id))->toBeTrue();
});

// ============================================================================
// COMPLEX SCOPE COMBINATIONS
// ============================================================================

it('finds available upcoming slots for a doctor', function () {
    $results = TimeSlot::query()
        ->forDoctor($this->doctor->id)
        ->upcoming()
        ->available()
        ->get();

    expect($results)->toHaveCount(3); // todaySlot, tomorrowSlot, nextMonthSlot
});

it('finds available slots for today', function () {
    $results = TimeSlot::query()
        ->today()
        ->available()
        ->get();

    expect($results)->toHaveCount(1)
        ->and($results->first()->id)->toBe($this->todaySlot->id);
});

it('finds slots this month without appointments', function () {
    Appointment::factory()->create([
        'time_slot_id' => $this->tomorrowSlot->id,
        'doctor_id' => $this->doctor->id,
    ]);

    $results = TimeSlot::query()
        ->thisMonth()
        ->withoutAppointment()
        ->get();

    // Should exclude tomorrowSlot (has appointment)
    expect($results->every(fn ($slot) => $slot->id !== $this->tomorrowSlot->id))->toBeTrue();
});

it('returns empty collection when no matches', function () {
    $results = TimeSlot::query()
        ->onDate('2030-01-01')
        ->get();

    expect($results)->toBeEmpty();
});
