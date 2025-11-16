<?php

use App\Models\Staff;
use App\Models\StaffAttendance;
use App\Models\User;

use function Pest\Laravel\actingAs;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);

    $this->admin = User::factory()->create();
    $this->admin->assignRole('admin');
});

describe('Staff Attendance Index', function () {
    it('displays attendance records for admin', function () {
        StaffAttendance::factory()->count(5)->create([
            'date' => now()->toDateString(),
        ]);

        $response = actingAs($this->admin)->get(route('admin.staff-attendance.index'));

        $response->assertSuccessful();
        $response->assertInertia(
            fn ($page) => $page
                ->component('Admin/Staff/Attendance')
                ->has('attendance')
                ->has('stats')
                ->has('staff')
        );
    });

    it('paginates attendance records', function () {
        StaffAttendance::factory()->count(35)->create([
            'date' => now()->toDateString(),
        ]);

        $response = actingAs($this->admin)->get(route('admin.staff-attendance.index'));

        $response->assertSuccessful();
        $response->assertInertia(
            fn ($page) => $page
                ->where('attendance.per_page', 30)
                ->where('attendance.total', 35)
        );
    });

    it('filters attendance by status', function () {
        StaffAttendance::factory()->count(3)->present()->create([
            'date' => now()->toDateString(),
        ]);
        StaffAttendance::factory()->count(2)->late()->create([
            'date' => now()->toDateString(),
        ]);

        $response = actingAs($this->admin)->get(route('admin.staff-attendance.index', [
            'filter' => ['status' => 'present'],
        ]));

        $response->assertSuccessful();
        $response->assertInertia(
            fn ($page) => $page->where('attendance.total', 3)
        );
    });

    it('filters attendance by staff member', function () {
        $staff = Staff::factory()->create();
        StaffAttendance::factory()->count(4)->create([
            'staff_id' => $staff->id,
            'date' => now()->toDateString(),
        ]);
        StaffAttendance::factory()->count(2)->create([
            'date' => now()->toDateString(),
        ]);

        $response = actingAs($this->admin)->get(route('admin.staff-attendance.index', [
            'filter' => ['staff_id' => $staff->id],
        ]));

        $response->assertSuccessful();
        $response->assertInertia(
            fn ($page) => $page->where('attendance.total', 4)
        );
    });

    it('returns correct statistics for date range', function () {
        StaffAttendance::factory()->count(5)->present()->create([
            'date' => now()->toDateString(),
        ]);
        StaffAttendance::factory()->count(3)->late()->create([
            'date' => now()->toDateString(),
        ]);
        StaffAttendance::factory()->count(2)->absent()->create([
            'date' => now()->toDateString(),
        ]);

        $response = actingAs($this->admin)->get(route('admin.staff-attendance.index'));

        $response->assertSuccessful();
        $response->assertInertia(function ($page) {
            $stats = $page->toArray()['props']['stats'];
            expect($stats['present'])->toBe(5);
            expect($stats['late'])->toBe(3);
            expect($stats['absent'])->toBe(2);
        });
    });

    it('sorts attendance by date', function () {
        StaffAttendance::factory()->create(['date' => now()->subDays(2)]);
        StaffAttendance::factory()->create(['date' => now()]);
        StaffAttendance::factory()->create(['date' => now()->subDays(1)]);

        $response = actingAs($this->admin)->get(route('admin.staff-attendance.index', [
            'sort' => 'date',
        ]));

        $response->assertSuccessful();
    });

    it('denies access to non-admin users', function () {
        $user = User::factory()->create();

        $response = actingAs($user)->get(route('admin.staff-attendance.index'));

        $response->assertForbidden();
    });
});
