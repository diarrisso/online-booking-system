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
});

describe('Staff Schedule Index', function () {
    it('displays schedules for admin', function () {
        StaffSchedule::factory()->count(5)->create([
            'date' => now()->toDateString(),
        ]);

        $response = actingAs($this->admin)->get(route('admin.staff-schedules.index'));

        $response->assertSuccessful();
        $response->assertInertia(
            fn ($page) => $page
                ->component('Admin/Staff/Schedule')
                ->has('schedules')
                ->has('staff')
        );
    });

    it('filters schedules by staff member', function () {
        $staff = Staff::factory()->create();
        StaffSchedule::factory()->count(3)->create([
            'staff_id' => $staff->id,
            'date' => now()->toDateString(),
        ]);
        StaffSchedule::factory()->count(2)->create([
            'date' => now()->toDateString(),
        ]);

        $response = actingAs($this->admin)->get(route('admin.staff-schedules.index', [
            'filter' => ['staff_id' => $staff->id],
        ]));

        $response->assertSuccessful();
        $response->assertInertia(function ($page) {
            $schedules = $page->toArray()['props']['schedules'];
            expect(count($schedules))->toBe(3);
        });
    });

    it('filters schedules by shift type', function () {
        StaffSchedule::factory()->count(4)->morning()->create([
            'date' => now()->toDateString(),
        ]);
        StaffSchedule::factory()->count(2)->afternoon()->create([
            'date' => now()->toDateString(),
        ]);

        $response = actingAs($this->admin)->get(route('admin.staff-schedules.index', [
            'filter' => ['shift_type' => 'morning'],
        ]));

        $response->assertSuccessful();
        $response->assertInertia(function ($page) {
            $schedules = $page->toArray()['props']['schedules'];
            expect(count($schedules))->toBe(4);
        });
    });

    it('filters schedules by status', function () {
        StaffSchedule::factory()->count(3)->scheduled()->create([
            'date' => now()->toDateString(),
        ]);
        StaffSchedule::factory()->count(2)->completed()->create([
            'date' => now()->toDateString(),
        ]);

        $response = actingAs($this->admin)->get(route('admin.staff-schedules.index', [
            'filter' => ['status' => 'scheduled'],
        ]));

        $response->assertSuccessful();
        $response->assertInertia(function ($page) {
            $schedules = $page->toArray()['props']['schedules'];
            expect(count($schedules))->toBe(3);
        });
    });

    it('sorts schedules by date', function () {
        StaffSchedule::factory()->create(['date' => now()->addDays(2)]);
        StaffSchedule::factory()->create(['date' => now()]);
        StaffSchedule::factory()->create(['date' => now()->addDays(1)]);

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
