<?php

use App\Models\Staff;
use App\Models\StaffLeave;
use App\Models\StaffLeaveBalance;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertSoftDeleted;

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

    it('returns active staff members for dropdown', function () {
        Staff::factory()->count(3)->active()->create();
        Staff::factory()->count(2)->onLeave()->create();

        $response = actingAs($this->admin)->get(route('admin.staff-leaves.index'));

        $response->assertSuccessful();
        $response->assertInertia(function ($page) {
            $staff = $page->toArray()['props']['staff'];
            expect(count($staff))->toBe(3);
        });
    });

    it('denies access to non-admin users', function () {
        $user = User::factory()->create();

        $response = actingAs($user)->get(route('admin.staff-leaves.index'));

        $response->assertForbidden();
    });
});

describe('Staff Leave Store', function () {
    it('creates a leave request successfully', function () {
        $staff = Staff::factory()->create();
        $startDate = now()->addDays(5)->toDateString();
        $endDate = now()->addDays(10)->toDateString();

        $response = actingAs($this->admin)->post(route('admin.staff-leaves.store'), [
            'staff_id' => $staff->id,
            'leave_type' => 'vacation',
            'start_date' => $startDate,
            'end_date' => $endDate,
            'reason' => 'Annual vacation',
        ]);

        $response->assertRedirect(route('admin.staff-leaves.index'));
        $response->assertSessionHas('success');

        assertDatabaseHas('staff_leaves', [
            'staff_id' => $staff->id,
            'leave_type' => 'vacation',
            'reason' => 'Annual vacation',
            'status' => 'pending',
            'total_days' => 6,
        ]);
    });

    it('validates required fields', function () {
        $response = actingAs($this->admin)->post(route('admin.staff-leaves.store'), []);

        $response->assertSessionHasErrors(['staff_id', 'leave_type', 'start_date', 'end_date', 'reason']);
    });

    it('validates staff exists', function () {
        $response = actingAs($this->admin)->post(route('admin.staff-leaves.store'), [
            'staff_id' => 99999,
            'leave_type' => 'annual',
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
            'reason' => 'Test',
        ]);

        $response->assertSessionHasErrors(['staff_id']);
    });

    it('validates leave type is valid', function () {
        $staff = Staff::factory()->create();

        $response = actingAs($this->admin)->post(route('admin.staff-leaves.store'), [
            'staff_id' => $staff->id,
            'leave_type' => 'invalid_type',
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
            'reason' => 'Test',
        ]);

        $response->assertSessionHasErrors(['leave_type']);
    });

    it('accepts all valid leave types', function ($leaveType) {
        $staff = Staff::factory()->create();

        $response = actingAs($this->admin)->post(route('admin.staff-leaves.store'), [
            'staff_id' => $staff->id,
            'leave_type' => $leaveType,
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(7)->toDateString(),
            'reason' => 'Test leave',
        ]);

        $response->assertRedirect();
        assertDatabaseHas('staff_leaves', [
            'staff_id' => $staff->id,
            'leave_type' => $leaveType,
        ]);
    })->with(['vacation', 'sick_leave', 'maternity', 'paternity', 'unpaid', 'compensatory']);

    it('validates end date is after or equal to start date', function () {
        $staff = Staff::factory()->create();

        $response = actingAs($this->admin)->post(route('admin.staff-leaves.store'), [
            'staff_id' => $staff->id,
            'leave_type' => 'vacation',
            'start_date' => now()->addDays(10)->toDateString(),
            'end_date' => now()->addDays(5)->toDateString(),
            'reason' => 'Test',
        ]);

        $response->assertSessionHasErrors(['end_date']);
    });

    it('calculates total days correctly', function () {
        $staff = Staff::factory()->create();

        $response = actingAs($this->admin)->post(route('admin.staff-leaves.store'), [
            'staff_id' => $staff->id,
            'leave_type' => 'sick_leave',
            'start_date' => '2025-01-15',
            'end_date' => '2025-01-17',
            'reason' => 'Sick',
        ]);

        $response->assertRedirect();
        assertDatabaseHas('staff_leaves', [
            'staff_id' => $staff->id,
            'total_days' => 3,
        ]);
    });

    it('denies access to non-admin users', function () {
        $user = User::factory()->create();
        $staff = Staff::factory()->create();

        $response = actingAs($user)->post(route('admin.staff-leaves.store'), [
            'staff_id' => $staff->id,
            'leave_type' => 'vacation',
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
            'reason' => 'Test',
        ]);

        $response->assertForbidden();
    });
});

describe('Staff Leave Approve', function () {
    it('approves a pending leave request', function () {
        $staff = Staff::factory()->create();
        $leave = StaffLeave::factory()->pending()->create([
            'staff_id' => $staff->id,
            'leave_type' => 'vacation',
        ]);

        $response = actingAs($this->admin)->post(route('admin.staff-leaves.approve', $leave));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $leave->refresh();
        expect($leave->status)->toBe('approved');
        expect($leave->approved_by)->toBe($this->admin->id);
        expect($leave->approved_at)->not->toBeNull();
    });

    it('creates leave balance when approving', function () {
        $staff = Staff::factory()->create();
        $leave = StaffLeave::factory()->pending()->create([
            'staff_id' => $staff->id,
            'leave_type' => 'vacation',
            'total_days' => 5,
        ]);

        actingAs($this->admin)->post(route('admin.staff-leaves.approve', $leave));

        assertDatabaseHas('staff_leave_balances', [
            'staff_id' => $staff->id,
            'leave_type' => 'vacation',
            'used_days' => 5,
        ]);
    });

    it('updates existing leave balance when approving', function () {
        $staff = Staff::factory()->create();
        StaffLeaveBalance::create([
            'staff_id' => $staff->id,
            'year' => now()->year,
            'leave_type' => 'vacation',
            'total_days' => 25,
            'used_days' => 5,
            'remaining_days' => 20,
            'carried_over' => 0,
        ]);

        $leave = StaffLeave::factory()->pending()->create([
            'staff_id' => $staff->id,
            'leave_type' => 'vacation',
            'total_days' => 3,
        ]);

        actingAs($this->admin)->post(route('admin.staff-leaves.approve', $leave));

        assertDatabaseHas('staff_leave_balances', [
            'staff_id' => $staff->id,
            'leave_type' => 'vacation',
            'used_days' => 8,
            'remaining_days' => 17,
        ]);
    });

    it('denies access to non-admin users', function () {
        $user = User::factory()->create();
        $leave = StaffLeave::factory()->pending()->create();

        $response = actingAs($user)->post(route('admin.staff-leaves.approve', $leave));

        $response->assertForbidden();
    });
});

describe('Staff Leave Reject', function () {
    it('rejects a pending leave request', function () {
        $leave = StaffLeave::factory()->pending()->create();

        $response = actingAs($this->admin)->post(route('admin.staff-leaves.reject', $leave), [
            'rejection_reason' => 'Insufficient coverage during this period',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $leave->refresh();
        expect($leave->status)->toBe('rejected');
        expect($leave->approved_by)->toBe($this->admin->id);
        expect($leave->rejection_reason)->toBe('Insufficient coverage during this period');
    });

    it('validates rejection reason is required', function () {
        $leave = StaffLeave::factory()->pending()->create();

        $response = actingAs($this->admin)->post(route('admin.staff-leaves.reject', $leave), []);

        $response->assertSessionHasErrors(['rejection_reason']);
    });

    it('denies access to non-admin users', function () {
        $user = User::factory()->create();
        $leave = StaffLeave::factory()->pending()->create();

        $response = actingAs($user)->post(route('admin.staff-leaves.reject', $leave), [
            'rejection_reason' => 'Test reason',
        ]);

        $response->assertForbidden();
    });
});

describe('Staff Leave Delete', function () {
    it('deletes a leave request', function () {
        $leave = StaffLeave::factory()->pending()->create();
        $leaveId = $leave->id;

        $response = actingAs($this->admin)->delete(route('admin.staff-leaves.destroy', $leave));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        assertSoftDeleted('staff_leaves', ['id' => $leaveId]);
    });

    it('deletes approved leave request', function () {
        $leave = StaffLeave::factory()->approved()->create();
        $leaveId = $leave->id;

        $response = actingAs($this->admin)->delete(route('admin.staff-leaves.destroy', $leave));

        $response->assertRedirect();
        assertSoftDeleted('staff_leaves', ['id' => $leaveId]);
    });

    it('denies access to non-admin users', function () {
        $user = User::factory()->create();
        $leave = StaffLeave::factory()->create();

        $response = actingAs($user)->delete(route('admin.staff-leaves.destroy', $leave));

        $response->assertForbidden();
    });
});

describe('Staff Leave Date Range Filtering', function () {
    it('filters by from_date', function () {
        StaffLeave::factory()->create(['start_date' => '2025-01-01']);
        StaffLeave::factory()->create(['start_date' => '2025-01-15']);
        StaffLeave::factory()->create(['start_date' => '2025-02-01']);

        $response = actingAs($this->admin)->get(route('admin.staff-leaves.index', [
            'filter' => ['from_date' => '2025-01-10'],
        ]));

        $response->assertSuccessful();
        $response->assertInertia(
            fn ($page) => $page->where('leaves.total', 2)
        );
    });

    it('filters by to_date', function () {
        StaffLeave::factory()->create(['end_date' => '2025-01-05']);
        StaffLeave::factory()->create(['end_date' => '2025-01-20']);
        StaffLeave::factory()->create(['end_date' => '2025-02-15']);

        $response = actingAs($this->admin)->get(route('admin.staff-leaves.index', [
            'filter' => ['to_date' => '2025-01-25'],
        ]));

        $response->assertSuccessful();
        $response->assertInertia(
            fn ($page) => $page->where('leaves.total', 2)
        );
    });

    it('filters by date range', function () {
        StaffLeave::factory()->create(['start_date' => '2025-01-01', 'end_date' => '2025-01-05']);
        StaffLeave::factory()->create(['start_date' => '2025-01-10', 'end_date' => '2025-01-15']);
        StaffLeave::factory()->create(['start_date' => '2025-02-01', 'end_date' => '2025-02-10']);

        $response = actingAs($this->admin)->get(route('admin.staff-leaves.index', [
            'filter' => [
                'from_date' => '2025-01-05',
                'to_date' => '2025-01-20',
            ],
        ]));

        $response->assertSuccessful();
        $response->assertInertia(
            fn ($page) => $page->where('leaves.total', 1)
        );
    });
});

describe('Staff Leave Model Scopes', function () {
    it('uses current scope for ongoing leaves', function () {
        // Past leave
        StaffLeave::factory()->approved()->create([
            'start_date' => now()->subDays(10),
            'end_date' => now()->subDays(5),
        ]);

        // Current leave
        StaffLeave::factory()->approved()->create([
            'start_date' => now()->subDays(2),
            'end_date' => now()->addDays(2),
        ]);

        // Future leave
        StaffLeave::factory()->approved()->create([
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(10),
        ]);

        $currentLeaves = StaffLeave::query()->current()->count();
        expect($currentLeaves)->toBe(1);
    });

    it('uses upcoming scope for future leaves', function () {
        // Current leave
        StaffLeave::factory()->approved()->create([
            'start_date' => now()->subDays(2),
            'end_date' => now()->addDays(2),
        ]);

        // Future leaves
        StaffLeave::factory()->approved()->create([
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(10),
        ]);
        StaffLeave::factory()->approved()->create([
            'start_date' => now()->addDays(15),
            'end_date' => now()->addDays(20),
        ]);

        $upcomingLeaves = StaffLeave::query()->upcoming()->count();
        expect($upcomingLeaves)->toBe(2);
    });
});
