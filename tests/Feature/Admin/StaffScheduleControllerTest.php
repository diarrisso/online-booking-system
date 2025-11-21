<?php

use App\Models\Staff;
use App\Models\StaffSchedule;
use App\Models\User;

use function Pest\Laravel\actingAs;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);

    $this->admin = User::factory()->create();
    $this->admin->assignRole('admin');

    // Create a staff member for tests
    $this->staff = Staff::factory()->create();
});

describe('Staff Schedule Index', function () {
    it('displays schedules for admin', function () {
        // Create schedules with different start times to avoid unique constraint
        StaffSchedule::factory()->create([
            'staff_id' => $this->staff->id,
            'date' => now()->toDateString(),
            'start_time' => '08:00',
        ]);
        StaffSchedule::factory()->create([
            'staff_id' => $this->staff->id,
            'date' => now()->toDateString(),
            'start_time' => '14:00',
        ]);

        $response = actingAs($this->admin)->get(route('admin.staff-schedules.index'));

        $response->assertSuccessful();
        $response->assertInertia(
            fn ($page) => $page
                ->has('schedules')
                ->has('staff')
        );
    });

    it('returns schedules with pagination', function () {
        StaffSchedule::factory()->create([
            'staff_id' => $this->staff->id,
            'date' => now()->toDateString(),
        ]);

        $response = actingAs($this->admin)->get(route('admin.staff-schedules.index'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page->has('schedules.data'));
    });

    it('filters schedules by date range', function () {
        StaffSchedule::factory()->create([
            'staff_id' => $this->staff->id,
            'date' => now()->toDateString(),
        ]);

        $response = actingAs($this->admin)->get(route('admin.staff-schedules.index', [
            'from_date' => now()->startOfWeek()->toDateString(),
            'to_date' => now()->endOfWeek()->toDateString(),
        ]));

        $response->assertSuccessful();
    });

    it('sorts schedules by date', function () {
        StaffSchedule::factory()->create([
            'staff_id' => $this->staff->id,
            'date' => now()->addDays(2)->toDateString(),
            'start_time' => '08:00',
        ]);
        StaffSchedule::factory()->create([
            'staff_id' => $this->staff->id,
            'date' => now()->toDateString(),
            'start_time' => '08:00',
        ]);

        $response = actingAs($this->admin)->get(route('admin.staff-schedules.index', [
            'sort' => 'date',
        ]));

        $response->assertSuccessful();
    });

    it('denies access to non-admin users', function () {
        $user = User::factory()->create();

        $response = actingAs($user)->get(route('admin.staff-schedules.index'));

        $response->assertForbidden();
    });
});

describe('Staff Schedule Store', function () {
    it('creates a new schedule', function () {
        $scheduleData = [
            'staff_id' => $this->staff->id,
            'date' => now()->addDays(5)->toDateString(),
            'start_time' => '08:00',
            'end_time' => '17:00',
            'shift_type' => 'full_day',
            'location' => 'Cabinet Principal',
            'notes' => 'Test schedule',
        ];

        $response = actingAs($this->admin)
            ->postJson(route('admin.staff-schedules.store'), $scheduleData);

        $response->assertStatus(201)
            ->assertJson(['success' => true]);

        expect(StaffSchedule::where('staff_id', $this->staff->id)
            ->where('shift_type', 'full_day')
            ->where('status', 'scheduled')
            ->exists())->toBeTrue();
    });

    it('validates required fields', function () {
        $response = actingAs($this->admin)
            ->postJson(route('admin.staff-schedules.store'), []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['staff_id', 'date', 'start_time', 'end_time', 'shift_type']);
    });

    it('validates end time is after start time', function () {
        $scheduleData = [
            'staff_id' => $this->staff->id,
            'date' => now()->addDays(5)->toDateString(),
            'start_time' => '17:00',
            'end_time' => '08:00',
            'shift_type' => 'full_day',
        ];

        $response = actingAs($this->admin)
            ->postJson(route('admin.staff-schedules.store'), $scheduleData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['end_time']);
    });

    it('validates shift type is valid', function () {
        $scheduleData = [
            'staff_id' => $this->staff->id,
            'date' => now()->addDays(5)->toDateString(),
            'start_time' => '08:00',
            'end_time' => '17:00',
            'shift_type' => 'invalid_shift',
        ];

        $response = actingAs($this->admin)
            ->postJson(route('admin.staff-schedules.store'), $scheduleData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['shift_type']);
    });
});

describe('Staff Schedule Update', function () {
    it('updates an existing schedule', function () {
        $schedule = StaffSchedule::factory()->create([
            'staff_id' => $this->staff->id,
            'date' => now()->addDays(3)->toDateString(),
        ]);

        $updateData = [
            'date' => now()->addDays(4)->toDateString(),
            'start_time' => '09:00',
            'end_time' => '18:00',
            'shift_type' => 'full_day',
            'location' => 'Annexe',
            'notes' => 'Updated notes',
        ];

        $response = actingAs($this->admin)
            ->putJson(route('admin.staff-schedules.update', $schedule), $updateData);

        $response->assertSuccessful()
            ->assertJson(['success' => true]);

        $schedule->refresh();
        expect($schedule->location)->toBe('Annexe');
    });

    it('updates schedule status', function () {
        $schedule = StaffSchedule::factory()->scheduled()->create([
            'staff_id' => $this->staff->id,
            'date' => now()->subDay()->toDateString(),
        ]);

        $updateData = [
            'date' => $schedule->date->toDateString(),
            'start_time' => '08:00',
            'end_time' => '17:00',
            'shift_type' => $schedule->shift_type,
            'status' => 'completed',
        ];

        $response = actingAs($this->admin)
            ->putJson(route('admin.staff-schedules.update', $schedule), $updateData);

        $response->assertSuccessful();

        $schedule->refresh();
        expect($schedule->status)->toBe('completed');
    });

    it('validates required fields on update', function () {
        $schedule = StaffSchedule::factory()->create([
            'staff_id' => $this->staff->id,
        ]);

        $response = actingAs($this->admin)
            ->putJson(route('admin.staff-schedules.update', $schedule), []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['date', 'start_time', 'end_time', 'shift_type']);
    });
});

describe('Staff Schedule Destroy', function () {
    it('deletes a schedule', function () {
        $schedule = StaffSchedule::factory()->create([
            'staff_id' => $this->staff->id,
        ]);
        $scheduleId = $schedule->id;

        $response = actingAs($this->admin)
            ->deleteJson(route('admin.staff-schedules.destroy', $schedule));

        $response->assertSuccessful()
            ->assertJson(['success' => true]);

        expect(StaffSchedule::find($scheduleId))->toBeNull();
    });

    it('returns 404 for non-existent schedule', function () {
        $response = actingAs($this->admin)
            ->deleteJson(route('admin.staff-schedules.destroy', 99999));

        $response->assertNotFound();
    });
});
