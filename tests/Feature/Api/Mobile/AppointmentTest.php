<?php

use App\Models\Appointment;
use App\Models\AppointmentType;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Role;
use App\Models\TimeSlot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Create patient role
    $this->patientRole = Role::firstOrCreate(['name' => 'patient'], [
        'display_name' => 'Patient',
        'description' => 'Patient role',
    ]);

    // Create test user with patient role
    $this->user = User::factory()->create();
    $this->user->assignRole($this->patientRole);

    // Create patient profile
    $this->patient = Patient::factory()->create([
        'user_id' => $this->user->id,
    ]);

    // Create doctor
    $this->doctor = Doctor::factory()->create();

    // Create appointment type
    $this->appointmentType = AppointmentType::firstOrCreate(
        ['name' => 'Consultation'],
        ['duration' => 30, 'price' => 50]
    );

    // Create time slot
    $this->timeSlot = TimeSlot::firstOrCreate([
        'start_time' => '09:00:00',
        'end_time' => '09:30:00',
    ]);
});

it('patient can list their appointments', function () {
    // Create appointments for this patient
    Appointment::factory()->count(3)->create([
        'user_id' => $this->user->id,
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
    ]);

    // Create appointments for another patient (should not appear)
    $otherUser = User::factory()->create();
    Appointment::factory()->count(2)->create([
        'user_id' => $otherUser->id,
    ]);

    Sanctum::actingAs($this->user);

    $response = $this->getJson('/api/mobile/v1/appointments');

    $response->assertStatus(200)
        ->assertJsonCount(3, 'data');
});

it('patient can create new appointment', function () {
    Sanctum::actingAs($this->user);

    $appointmentDate = now()->addDays(7)->format('Y-m-d');

    $response = $this->postJson('/api/mobile/v1/appointments', [
        'doctor_id' => $this->doctor->id,
        'appointment_type_id' => $this->appointmentType->id,
        'time_slot_id' => $this->timeSlot->id,
        'appointment_date' => $appointmentDate,
        'reason' => 'Regular checkup',
    ]);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'data' => [
                'id',
                'appointment_date',
                'status',
                'reason',
            ],
        ]);

    $this->assertDatabaseHas('appointments', [
        'user_id' => $this->user->id,
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'reason' => 'Regular checkup',
    ]);
});

it('patient can cancel appointment', function () {
    Sanctum::actingAs($this->user);

    // Create appointment in the future (more than 24 hours)
    $appointment = Appointment::create([
        'user_id' => $this->user->id,
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'appointment_type_id' => $this->appointmentType->id,
        'time_slot_id' => $this->timeSlot->id,
        'appointment_date' => now()->addDays(7),
        'status' => 'scheduled',
        'reason' => 'Checkup',
    ]);

    $response = $this->postJson("/api/mobile/v1/appointments/{$appointment->id}/cancel");

    $response->assertStatus(200)
        ->assertJson([
            'message' => 'Appointment cancelled successfully',
        ]);

    $this->assertDatabaseHas('appointments', [
        'id' => $appointment->id,
        'status' => 'cancelled',
    ]);
});

it('patient cannot cancel appointment within 24 hours', function () {
    Sanctum::actingAs($this->user);

    // Create appointment within 24 hours
    $appointment = Appointment::create([
        'user_id' => $this->user->id,
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'appointment_type_id' => $this->appointmentType->id,
        'time_slot_id' => $this->timeSlot->id,
        'appointment_date' => now()->addHours(12),
        'status' => 'scheduled',
        'reason' => 'Checkup',
    ]);

    $response = $this->postJson("/api/mobile/v1/appointments/{$appointment->id}/cancel");

    $response->assertStatus(422)
        ->assertJsonFragment([
            'message' => 'Cannot cancel appointment within 24 hours',
        ]);

    // Verify appointment is still scheduled
    $this->assertDatabaseHas('appointments', [
        'id' => $appointment->id,
        'status' => 'scheduled',
    ]);
});

it('patient can view available time slots', function () {
    Sanctum::actingAs($this->user);

    $date = now()->addDays(5)->format('Y-m-d');

    $response = $this->getJson("/api/mobile/v1/appointments/available-slots?date={$date}&doctor_id={$this->doctor->id}");

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                '*' => ['id', 'start_time', 'end_time', 'available'],
            ],
        ]);
});

it('validates appointment creation data', function () {
    Sanctum::actingAs($this->user);

    $response = $this->postJson('/api/mobile/v1/appointments', [
        'doctor_id' => null,
        'appointment_date' => 'invalid-date',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['doctor_id', 'appointment_date']);
});

it('patient cannot create appointment for past date', function () {
    Sanctum::actingAs($this->user);

    $pastDate = now()->subDays(1)->format('Y-m-d');

    $response = $this->postJson('/api/mobile/v1/appointments', [
        'doctor_id' => $this->doctor->id,
        'appointment_type_id' => $this->appointmentType->id,
        'time_slot_id' => $this->timeSlot->id,
        'appointment_date' => $pastDate,
        'reason' => 'Checkup',
    ]);

    $response->assertStatus(422);
});
