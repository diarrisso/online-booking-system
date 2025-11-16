<?php

namespace Tests\Feature\Api\Mobile;

use App\Models\Appointment;
use App\Models\AppointmentType;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DoctorAgendaTest extends TestCase
{
    use RefreshDatabase;

    protected User $doctorUser;

    protected Doctor $doctor;

    protected function setUp(): void
    {
        parent::setUp();

        // Create doctor user with role
        $this->doctorUser = User::factory()->create();
        $doctorRole = \App\Models\Role::firstOrCreate(
            ['name' => 'doctor'],
            ['display_name' => 'Doctor', 'description' => 'Doctor role']
        );
        $this->doctorUser->roles()->syncWithoutDetaching([$doctorRole->id]);
        $this->doctor = Doctor::factory()->create(['user_id' => $this->doctorUser->id]);
    }

    public function test_doctor_can_view_agenda_for_today(): void
    {
        // Create appointments for today
        $today = Carbon::today();
        $appointmentType = AppointmentType::factory()->create();

        $appointments = Appointment::factory()->count(3)->create([
            'doctor_id' => $this->doctor->id,
            'appointment_date' => $today->toDateString(),
            'appointment_type_id' => $appointmentType->id,
        ]);

        $response = $this->actingAs($this->doctorUser, 'sanctum')
            ->getJson('/api/mobile/v1/doctor/agenda');

        $response->assertSuccessful()
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonStructure([
                'success',
                'data' => [
                    'date',
                    'statistics' => [
                        'total',
                        'pending',
                        'confirmed',
                        'in_progress',
                        'completed',
                        'cancelled',
                    ],
                    'appointments' => [
                        '*' => [
                            'id',
                            'reference',
                            'appointment_date',
                            'appointment_time',
                            'status',
                            'is_first_visit',
                            'reason',
                            'patient' => [
                                'id',
                                'name',
                                'phone',
                                'date_of_birth',
                            ],
                        ],
                    ],
                ],
            ]);

        $this->assertEquals(3, $response->json('data.statistics.total'));
    }

    public function test_doctor_can_view_agenda_for_specific_date(): void
    {
        $targetDate = Carbon::tomorrow();

        // Create appointments for tomorrow
        Appointment::factory()->count(2)->create([
            'doctor_id' => $this->doctor->id,
            'appointment_date' => $targetDate->toDateString(),
        ]);

        // Create appointment for today (should not appear)
        Appointment::factory()->create([
            'doctor_id' => $this->doctor->id,
            'appointment_date' => Carbon::today()->toDateString(),
        ]);

        $response = $this->actingAs($this->doctorUser, 'sanctum')
            ->getJson('/api/mobile/v1/doctor/agenda?date='.$targetDate->toDateString());

        $response->assertSuccessful()
            ->assertJson([
                'success' => true,
                'data' => [
                    'date' => $targetDate->toDateString(),
                ],
            ]);

        $this->assertEquals(2, $response->json('data.statistics.total'));
    }

    public function test_agenda_statistics_are_calculated_correctly(): void
    {
        $today = Carbon::today();

        // Create appointments with different statuses
        Appointment::factory()->create([
            'doctor_id' => $this->doctor->id,
            'appointment_date' => $today->toDateString(),
            'status' => 'pending',
        ]);
        Appointment::factory()->create([
            'doctor_id' => $this->doctor->id,
            'appointment_date' => $today->toDateString(),
            'status' => 'confirmed',
        ]);
        Appointment::factory()->count(2)->create([
            'doctor_id' => $this->doctor->id,
            'appointment_date' => $today->toDateString(),
            'status' => 'completed',
        ]);

        $response = $this->actingAs($this->doctorUser, 'sanctum')
            ->getJson('/api/mobile/v1/doctor/agenda');

        $response->assertSuccessful();

        $statistics = $response->json('data.statistics');
        $this->assertEquals(4, $statistics['total']);
        $this->assertEquals(1, $statistics['pending']);
        $this->assertEquals(1, $statistics['confirmed']);
        $this->assertEquals(2, $statistics['completed']);
    }

    public function test_agenda_requires_doctor_role(): void
    {
        $patientUser = User::factory()->create();
        $patientRole = \App\Models\Role::firstOrCreate(
            ['name' => 'patient'],
            ['display_name' => 'Patient', 'description' => 'Patient role']
        );
        $patientUser->roles()->syncWithoutDetaching([$patientRole->id]);
        Patient::factory()->create(['user_id' => $patientUser->id]);

        $response = $this->actingAs($patientUser, 'sanctum')
            ->getJson('/api/mobile/v1/doctor/agenda');

        $response->assertForbidden();
    }

    public function test_agenda_returns_error_for_invalid_date_format(): void
    {
        $response = $this->actingAs($this->doctorUser, 'sanctum')
            ->getJson('/api/mobile/v1/doctor/agenda?date=invalid-date');

        $response->assertUnprocessable()
            ->assertJson([
                'success' => false,
                'message' => 'Format de date invalide',
            ]);
    }

    public function test_agenda_requires_authentication(): void
    {
        $response = $this->getJson('/api/mobile/v1/doctor/agenda');

        $response->assertUnauthorized();
    }
}
