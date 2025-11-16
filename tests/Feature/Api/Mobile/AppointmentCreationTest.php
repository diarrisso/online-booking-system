<?php

namespace Tests\Feature\Api\Mobile;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppointmentCreationTest extends TestCase
{
    use RefreshDatabase;

    protected User $patientUser;

    protected Patient $patient;

    protected Doctor $doctor;

    protected function setUp(): void
    {
        parent::setUp();

        // Create default appointment type and insurance
        \App\Models\AppointmentType::factory()->create([
            'name' => 'Consultation générale',
            'duration' => 30,
        ]);
        \App\Models\Insurance::factory()->create([
            'name' => 'Assurance Standard',
        ]);

        // Create patient user with role
        $this->patientUser = User::factory()->create();
        $patientRole = \App\Models\Role::firstOrCreate(
            ['name' => 'patient'],
            ['display_name' => 'Patient', 'description' => 'Patient role']
        );
        $this->patientUser->roles()->syncWithoutDetaching([$patientRole->id]);
        $this->patient = Patient::factory()->create(['user_id' => $this->patientUser->id]);

        // Create doctor with role
        $doctorUser = User::factory()->create();
        $doctorRole = \App\Models\Role::firstOrCreate(
            ['name' => 'doctor'],
            ['display_name' => 'Doctor', 'description' => 'Doctor role']
        );
        $doctorUser->roles()->syncWithoutDetaching([$doctorRole->id]);
        $this->doctor = Doctor::factory()->create(['user_id' => $doctorUser->id]);
    }

    public function test_patient_can_create_appointment_with_valid_data(): void
    {
        $appointmentData = [
            'doctor_id' => $this->doctor->id,
            'appointment_date' => Carbon::tomorrow()->toDateString(),
            'appointment_time' => '14:30',
            'reason' => 'Consultation de suivi',
            'is_first_visit' => false,
        ];

        $response = $this->actingAs($this->patientUser, 'sanctum')
            ->postJson('/api/mobile/v1/appointments', $appointmentData);

        $response->assertCreated()
            ->assertJson([
                'success' => true,
                'message' => 'Rendez-vous créé avec succès',
            ])
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'id',
                    'reference',
                    'appointment_date',
                    'appointment_time',
                    'status',
                    'reason',
                    'patient_id',
                    'doctor_id',
                ],
            ]);

        $this->assertDatabaseHas('appointments', [
            'patient_id' => $this->patient->id,
            'doctor_id' => $this->doctor->id,
            'appointment_date' => $appointmentData['appointment_date'],
            'appointment_time' => $appointmentData['appointment_time'],
            'reason' => $appointmentData['reason'],
            'status' => 'pending',
        ]);

        // Verify reference is generated
        $appointment = Appointment::latest()->first();
        $this->assertNotNull($appointment->reference);
        $this->assertStringStartsWith('RDV-', $appointment->reference);
    }

    public function test_appointment_creation_fails_with_past_date(): void
    {
        $appointmentData = [
            'doctor_id' => $this->doctor->id,
            'appointment_date' => Carbon::yesterday()->toDateString(),
            'appointment_time' => '14:30',
            'reason' => 'Consultation',
        ];

        $response = $this->actingAs($this->patientUser, 'sanctum')
            ->postJson('/api/mobile/v1/appointments', $appointmentData);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['appointment_date']);
    }

    public function test_appointment_creation_fails_with_invalid_time_format(): void
    {
        $appointmentData = [
            'doctor_id' => $this->doctor->id,
            'appointment_date' => Carbon::tomorrow()->toDateString(),
            'appointment_time' => '2:30 PM', // Invalid format
            'reason' => 'Consultation',
        ];

        $response = $this->actingAs($this->patientUser, 'sanctum')
            ->postJson('/api/mobile/v1/appointments', $appointmentData);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['appointment_time']);
    }

    public function test_appointment_creation_fails_when_slot_already_booked(): void
    {
        $appointmentDate = Carbon::tomorrow()->toDateString();
        $appointmentTime = '14:30';

        // Create existing appointment
        Appointment::factory()->create([
            'doctor_id' => $this->doctor->id,
            'appointment_date' => $appointmentDate,
            'appointment_time' => $appointmentTime,
            'status' => 'confirmed',
        ]);

        // Try to book same slot
        $appointmentData = [
            'doctor_id' => $this->doctor->id,
            'appointment_date' => $appointmentDate,
            'appointment_time' => $appointmentTime,
            'reason' => 'Consultation',
        ];

        $response = $this->actingAs($this->patientUser, 'sanctum')
            ->postJson('/api/mobile/v1/appointments', $appointmentData);

        $response->assertUnprocessable()
            ->assertJson([
                'success' => false,
                'message' => 'Ce créneau horaire n\'est pas disponible',
            ]);
    }

    public function test_appointment_creation_requires_authentication(): void
    {
        $appointmentData = [
            'doctor_id' => $this->doctor->id,
            'appointment_date' => Carbon::tomorrow()->toDateString(),
            'appointment_time' => '14:30',
            'reason' => 'Consultation',
        ];

        $response = $this->postJson('/api/mobile/v1/appointments', $appointmentData);

        $response->assertUnauthorized();
    }

    public function test_patient_can_cancel_appointment(): void
    {
        $appointment = Appointment::factory()->create([
            'patient_id' => $this->patient->id,
            'doctor_id' => $this->doctor->id,
            'appointment_date' => Carbon::tomorrow()->addDays(2)->toDateString(),
            'appointment_time' => '14:30',
            'status' => 'confirmed',
        ]);

        $response = $this->actingAs($this->patientUser, 'sanctum')
            ->postJson("/api/mobile/v1/appointments/{$appointment->id}/cancel", [
                'reason' => 'Empêchement imprévu',
            ]);

        $response->assertSuccessful()
            ->assertJson([
                'success' => true,
                'message' => 'Rendez-vous annulé avec succès',
            ]);

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => 'cancelled',
            'cancellation_reason' => 'Empêchement imprévu',
        ]);
    }

    public function test_patient_cannot_cancel_appointment_within_24_hours(): void
    {
        $appointment = Appointment::factory()->create([
            'patient_id' => $this->patient->id,
            'doctor_id' => $this->doctor->id,
            'appointment_date' => Carbon::tomorrow()->toDateString(),
            'appointment_time' => '14:30',
            'status' => 'confirmed',
        ]);

        $response = $this->actingAs($this->patientUser, 'sanctum')
            ->postJson("/api/mobile/v1/appointments/{$appointment->id}/cancel", [
                'reason' => 'Empêchement',
            ]);

        $response->assertUnprocessable()
            ->assertJson([
                'success' => false,
                'message' => 'Les rendez-vous ne peuvent être annulés que 24h à l\'avance',
            ]);
    }
}
