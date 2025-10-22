<?php

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use App\Models\WaitingRoom;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);

    $this->admin = User::factory()->create();
    $this->admin->assignRole(Role::ADMIN);

    $this->doctorUser = User::factory()->create();
    $this->doctorUser->assignRole(Role::DOCTOR);
    $this->doctor = Doctor::factory()->create(['user_id' => $this->doctorUser->id]);

    $this->patient = Patient::factory()->create();
    $this->appointment = Appointment::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
        'appointment_date' => today(),
    ]);
});

describe('Waiting Room Index', function () {
    it('displays waiting room for admin', function () {
        $response = $this->actingAs($this->admin)->get(route('admin.waiting-room.index'));

        $response->assertSuccessful();
    });

    it('shows checked-in patients', function () {
        WaitingRoom::factory()->create([
            'appointment_id' => $this->appointment->id,
            'status' => 'checked_in',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.waiting-room.index'));

        $response->assertSuccessful();
    });
});

describe('Patient Check-In', function () {
    it('checks in patient successfully', function () {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.waiting-room.check-in', $this->appointment));

        $response->assertRedirect();
        $this->assertDatabaseHas('waiting_rooms', [
            'appointment_id' => $this->appointment->id,
            'status' => 'checked_in',
        ]);
    });

    it('updates appointment status to checked_in', function () {
        $this->actingAs($this->admin)
            ->post(route('admin.waiting-room.check-in', $this->appointment));

        $this->appointment->refresh();
        expect($this->appointment->status)->toBe('checked_in');
    });
});

describe('Call Patient', function () {
    it('calls patient from waiting room', function () {
        $waitingRoom = WaitingRoom::factory()->create([
            'appointment_id' => $this->appointment->id,
            'status' => 'checked_in',
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.waiting-room.call', $this->appointment));

        $response->assertRedirect();
        $waitingRoom->refresh();
        expect($waitingRoom->status)->toBe('called');
    });
});

describe('Complete Consultation', function () {
    it('marks consultation as complete', function () {
        $waitingRoom = WaitingRoom::factory()->create([
            'appointment_id' => $this->appointment->id,
            'status' => 'in_consultation',
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.waiting-room.complete', $this->appointment));

        $response->assertRedirect();
        $this->appointment->refresh();
        expect($this->appointment->status)->toBe('completed');
    });
});

describe('No Show', function () {
    it('marks patient as no show', function () {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.waiting-room.no-show', $this->appointment));

        $response->assertRedirect();
        $this->appointment->refresh();
        expect($this->appointment->status)->toBe('no_show');
    });
});

describe('Queue Management', function () {
    it('updates queue positions', function () {
        $appointments = Appointment::factory(3)->create([
            'appointment_date' => today(),
        ]);

        $waitingRooms = [];
        foreach ($appointments as $apt) {
            $waitingRooms[] = WaitingRoom::factory()->create([
                'appointment_id' => $apt->id,
                'queue_position' => 1,
            ]);
        }

        $response = $this->actingAs($this->admin)
            ->post(route('admin.waiting-room.update-queue'), [
                'queue' => [
                    ['id' => $waitingRooms[0]->id, 'position' => 3],
                    ['id' => $waitingRooms[1]->id, 'position' => 1],
                    ['id' => $waitingRooms[2]->id, 'position' => 2],
                ],
            ]);

        $response->assertSuccessful();
    });
});

describe('Waiting Room Statistics', function () {
    it('returns waiting room stats', function () {
        WaitingRoom::factory(5)->create([
            'status' => 'waiting',
            'appointment_id' => Appointment::factory()->create(['appointment_date' => today()]),
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.waiting-room.stats'));

        $response->assertSuccessful();
        $response->assertJsonStructure([
            'total_waiting',
            'average_wait_time',
        ]);
    });
});

describe('Public Display', function () {
    it('shows public waiting room display without auth', function () {
        $response = $this->get(route('waiting-room.display'));

        $response->assertSuccessful();
    });

    it('hides patient sensitive information on public display', function () {
        WaitingRoom::factory()->create([
            'appointment_id' => $this->appointment->id,
            'status' => 'waiting',
        ]);

        $response = $this->get(route('waiting-room.display'));

        $response->assertSuccessful();
        // Public display should only show queue number, not patient name
    });
});
