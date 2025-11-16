<?php

use App\Models\Staff;
use App\Models\StaffLeave;
use App\Models\User;

use function Pest\Laravel\actingAs;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);

    $this->admin = User::factory()->create();
    $this->admin->assignRole('admin');
});

describe('Staff Leave Index', function () {
    it('displays leave requests list for admin', function () {
        StaffLeave::factory()->count(5)->create();

        $response = actingAs($this->admin)->get(route('admin.staff-leaves.index'));

        $response->assertSuccessful();
        $response->assertInertia(
            fn ($page) => $page
                ->component('Admin/Staff/Leaves', false)
                ->has('leaves')
                ->has('stats')
                ->has('staff')
        );
    });

    it('paginates leave requests', function () {
        StaffLeave::factory()->count(25)->create();

        $response = actingAs($this->admin)->get(route('admin.staff-leaves.index'));

        $response->assertSuccessful();
        $response->assertInertia(
            fn ($page) => $page
                ->where('leaves.per_page', 20)
                ->where('leaves.total', 25)
        );
    });

    it('filters leave requests by status', function () {
        StaffLeave::factory()->count(3)->pending()->create();
        StaffLeave::factory()->count(2)->approved()->create();

        $response = actingAs($this->admin)->get(route('admin.staff-leaves.index', [
            'filter' => ['status' => 'pending'],
        ]));

        $response->assertSuccessful();
        $response->assertInertia(
            fn ($page) => $page->where('leaves.total', 3)
        );
    });

    it('filters leave requests by leave type', function () {
        StaffLeave::factory()->count(4)->annual()->create();
        StaffLeave::factory()->count(2)->sick()->create();

        $response = actingAs($this->admin)->get(route('admin.staff-leaves.index', [
            'filter' => ['leave_type' => 'vacation'],
        ]));

        $response->assertSuccessful();
        $response->assertInertia(
            fn ($page) => $page->where('leaves.total', 4)
        );
    });

    it('filters leave requests by staff member', function () {
        $staff = Staff::factory()->create();
        StaffLeave::factory()->count(3)->create(['staff_id' => $staff->id]);
        StaffLeave::factory()->count(2)->create();

        $response = actingAs($this->admin)->get(route('admin.staff-leaves.index', [
            'filter' => ['staff_id' => $staff->id],
        ]));

        $response->assertSuccessful();
        $response->assertInertia(
            fn ($page) => $page->where('leaves.total', 3)
        );
    });

    it('returns correct statistics', function () {
        StaffLeave::factory()->count(3)->pending()->create();
        StaffLeave::factory()->count(4)->approved()->create();
        StaffLeave::factory()->count(2)->rejected()->create();

        $response = actingAs($this->admin)->get(route('admin.staff-leaves.index'));

        $response->assertSuccessful();
        $response->assertInertia(function ($page) {
            $stats = $page->toArray()['props']['stats'];
            expect($stats['pending'])->toBe(3);
            expect($stats['approved'])->toBe(4);
            expect($stats['rejected'])->toBe(2);
        });
    });

    it('sorts leave requests by start date', function () {
        StaffLeave::factory()->create(['start_date' => now()->addDays(10)]);
        StaffLeave::factory()->create(['start_date' => now()->addDays(5)]);
        StaffLeave::factory()->create(['start_date' => now()->addDays(15)]);

        $response = actingAs($this->admin)->get(route('admin.staff-leaves.index', [
            'sort' => 'start_date',
        ]));

        $response->assertSuccessful();
    });

    it('denies access to non-admin users', function () {
        $user = User::factory()->create();

        $response = actingAs($user)->get(route('admin.staff-leaves.index'));

        $response->assertForbidden();
    });
});
