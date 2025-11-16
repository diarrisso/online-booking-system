<?php

use App\Models\Staff;
use App\Models\User;

use function Pest\Laravel\actingAs;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);

    $this->admin = User::factory()->create();
    $this->admin->assignRole('admin');
});

describe('Staff Index', function () {
    it('displays staff list for admin', function () {
        Staff::factory()->count(5)->create();

        $response = actingAs($this->admin)->get(route('admin.staff.index'));

        $response->assertSuccessful();
        $response->assertInertia(
            fn ($page) => $page
                ->component('Admin/Staff/Index', false)
                ->has('staff')
                ->has('stats')
        );
    });

    it('paginates staff list', function () {
        Staff::factory()->count(25)->create();

        $response = actingAs($this->admin)->get(route('admin.staff.index'));

        $response->assertSuccessful();
        $response->assertInertia(
            fn ($page) => $page
                ->where('staff.per_page', 20)
                ->where('staff.total', 25)
        );
    });

    it('filters staff by search term', function () {
        Staff::factory()->create(['first_name' => 'John', 'last_name' => 'Doe']);
        Staff::factory()->create(['first_name' => 'Jane', 'last_name' => 'Smith']);

        $response = actingAs($this->admin)->get(route('admin.staff.index', [
            'filter' => ['search' => 'John'],
        ]));

        $response->assertSuccessful();
        $response->assertInertia(
            fn ($page) => $page->where('staff.total', 1)
        );
    });

    it('filters staff by position', function () {
        Staff::factory()->count(3)->nurse()->create();
        Staff::factory()->count(2)->receptionist()->create();

        $response = actingAs($this->admin)->get(route('admin.staff.index', [
            'filter' => ['position' => 'nurse'],
        ]));

        $response->assertSuccessful();
        $response->assertInertia(
            fn ($page) => $page->where('staff.total', 3)
        );
    });

    it('filters staff by status', function () {
        Staff::factory()->count(4)->active()->create();
        Staff::factory()->count(2)->onLeave()->create();

        $response = actingAs($this->admin)->get(route('admin.staff.index', [
            'filter' => ['status' => 'active'],
        ]));

        $response->assertSuccessful();
        $response->assertInertia(
            fn ($page) => $page->where('staff.total', 4)
        );
    });

    it('filters staff by employment type', function () {
        Staff::factory()->count(3)->fullTime()->create();
        Staff::factory()->count(2)->partTime()->create();

        $response = actingAs($this->admin)->get(route('admin.staff.index', [
            'filter' => ['employment_type' => 'full_time'],
        ]));

        $response->assertSuccessful();
        $response->assertInertia(
            fn ($page) => $page->where('staff.total', 3)
        );
    });

    it('sorts staff by first name', function () {
        Staff::factory()->create(['first_name' => 'Zoe']);
        Staff::factory()->create(['first_name' => 'Alice']);
        Staff::factory()->create(['first_name' => 'Mike']);

        $response = actingAs($this->admin)->get(route('admin.staff.index', [
            'sort' => 'first_name',
        ]));

        $response->assertSuccessful();
        $response->assertInertia(function ($page) {
            $data = $page->toArray()['props']['staff']['data'];
            expect($data[0]['first_name'])->toBe('Alice');
            expect($data[1]['first_name'])->toBe('Mike');
            expect($data[2]['first_name'])->toBe('Zoe');
        });
    });

    it('returns correct statistics', function () {
        Staff::factory()->count(3)->active()->create();
        Staff::factory()->count(2)->onLeave()->create();
        Staff::factory()->count(4)->fullTime()->create();

        $response = actingAs($this->admin)->get(route('admin.staff.index'));

        $response->assertSuccessful();
        $response->assertInertia(function ($page) {
            $stats = $page->toArray()['props']['stats'];
            expect($stats['total'])->toBe(9);
            expect($stats['active'])->toBeGreaterThanOrEqual(3);
            expect($stats['on_leave'])->toBe(2);
            expect($stats['full_time'])->toBeGreaterThanOrEqual(4);
        });
    });

    it('denies access to non-admin users', function () {
        $user = User::factory()->create();

        $response = actingAs($user)->get(route('admin.staff.index'));

        $response->assertForbidden();
    });
});
