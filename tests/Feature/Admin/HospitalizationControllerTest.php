<?php

use App\Models\Hospitalization;
use App\Models\User;

use function Pest\Laravel\actingAs;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);

    $this->admin = User::factory()->create();
    $this->admin->assignRole('admin');
});

describe('Hospitalization Index', function () {
    it('displays hospitalizations list for admin', function () {
        Hospitalization::factory()->count(5)->create();

        $response = actingAs($this->admin)->get(route('admin.hospitalizations.index'));

        $response->assertSuccessful();
        $response->assertInertia(
            fn ($page) => $page
                ->component('Admin/Hospitalizations/Index', false)
                ->has('hospitalizations')
                ->has('stats')
                ->has('availableRooms')
        );
    });

    it('paginates hospitalizations', function () {
        Hospitalization::factory()->count(25)->create();

        $response = actingAs($this->admin)->get(route('admin.hospitalizations.index'));

        $response->assertSuccessful();
        $response->assertInertia(
            fn ($page) => $page
                ->where('hospitalizations.per_page', 20)
                ->where('hospitalizations.total', 25)
        );
    });

    it('filters hospitalizations by status', function () {
        Hospitalization::factory()->count(3)->active()->create();
        Hospitalization::factory()->count(2)->discharged()->create();

        $response = actingAs($this->admin)->get(route('admin.hospitalizations.index', [
            'filter' => ['status' => 'admitted'],
        ]));

        $response->assertSuccessful();
        $response->assertInertia(
            fn ($page) => $page->where('hospitalizations.total', 3)
        );
    });

    it('filters hospitalizations by admission type', function () {
        Hospitalization::factory()->count(4)->emergency()->create();
        Hospitalization::factory()->count(2)->scheduled()->create();

        $response = actingAs($this->admin)->get(route('admin.hospitalizations.index', [
            'filter' => ['admission_type' => 'emergency'],
        ]));

        $response->assertSuccessful();
        $response->assertInertia(
            fn ($page) => $page->where('hospitalizations.total', 4)
        );
    });

    it('returns correct statistics', function () {
        Hospitalization::factory()->count(3)->active()->admittedToday()->create();
        Hospitalization::factory()->count(2)->dischargedToday()->create([
            'admission_datetime' => now()->subDays(3),
        ]);

        $response = actingAs($this->admin)->get(route('admin.hospitalizations.index'));

        $response->assertSuccessful();
        $response->assertInertia(function ($page) {
            $stats = $page->toArray()['props']['stats'];
            expect($stats['total_active'])->toBe(3);
            expect($stats['admissions_today'])->toBe(3);
            expect($stats['discharges_today'])->toBe(2);
        });
    });

    it('sorts hospitalizations by admission date', function () {
        Hospitalization::factory()->create(['admission_datetime' => now()->subDays(2)]);
        Hospitalization::factory()->create(['admission_datetime' => now()]);
        Hospitalization::factory()->create(['admission_datetime' => now()->subDays(1)]);

        $response = actingAs($this->admin)->get(route('admin.hospitalizations.index', [
            'sort' => 'admission_datetime',
        ]));

        $response->assertSuccessful();
    });

    it('denies access to non-admin users', function () {
        $user = User::factory()->create();

        $response = actingAs($user)->get(route('admin.hospitalizations.index'));

        $response->assertForbidden();
    });
});
