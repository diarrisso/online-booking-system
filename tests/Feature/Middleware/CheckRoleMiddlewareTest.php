<?php

use App\Http\Middleware\CheckRole;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Seed roles and permissions
    $this->seed(RolesAndPermissionsSeeder::class);

    // Create test users
    $this->adminUser = User::factory()->create(['is_admin' => true]);
    $this->adminUser->assignRole(Role::ADMIN);

    $this->doctorUser = User::factory()->create();
    $this->doctorUser->assignRole(Role::DOCTOR);

    $this->patientUser = User::factory()->create();
    $this->patientUser->assignRole(Role::PATIENT);

    // Create test route with middleware
    Route::get('/test-admin', fn () => response()->json(['success' => true]))
        ->middleware(['auth', 'role:admin'])
        ->name('test.admin');

    Route::get('/test-doctor', fn () => response()->json(['success' => true]))
        ->middleware(['auth', 'role:doctor'])
        ->name('test.doctor');

    Route::get('/test-multi-role', fn () => response()->json(['success' => true]))
        ->middleware(['auth', 'role:admin,doctor'])
        ->name('test.multi');
});

describe('CheckRole Middleware', function () {
    it('allows admin to access admin-only route', function () {
        $response = $this->actingAs($this->adminUser)->get('/test-admin');

        $response->assertSuccessful();
        $response->assertJson(['success' => true]);
    });

    it('denies non-admin access to admin-only route', function () {
        $response = $this->actingAs($this->doctorUser)->get('/test-admin');

        $response->assertForbidden();
    });

    it('allows doctor to access doctor-only route', function () {
        $response = $this->actingAs($this->doctorUser)->get('/test-doctor');

        $response->assertSuccessful();
    });

    it('denies patient access to doctor-only route', function () {
        $response = $this->actingAs($this->patientUser)->get('/test-doctor');

        $response->assertForbidden();
    });

    it('allows admin to bypass all role checks', function () {
        // Admin should access doctor route even without doctor role
        $response = $this->actingAs($this->adminUser)->get('/test-doctor');

        $response->assertSuccessful();
    });

    it('allows any of multiple roles to access route', function () {
        // Doctor should access multi-role route
        $response = $this->actingAs($this->doctorUser)->get('/test-multi-role');

        $response->assertSuccessful();

        // Admin should also access
        $response = $this->actingAs($this->adminUser)->get('/test-multi-role');

        $response->assertSuccessful();
    });

    it('denies access when user has none of required roles', function () {
        $response = $this->actingAs($this->patientUser)->get('/test-multi-role');

        $response->assertForbidden();
    });

    it('redirects unauthenticated users to login', function () {
        $response = $this->get('/test-admin');

        $response->assertRedirect(route('login'));
    });

    it('returns JSON error for API requests', function () {
        $response = $this->actingAs($this->patientUser)
            ->getJson('/test-admin');

        $response->assertForbidden();
        $response->assertJson([
            'success' => false,
            'message' => 'Accès refusé. Vous n\'avez pas le rôle requis.',
        ]);
    });
});

describe('CheckRole Middleware - Edge Cases', function () {
    it('handles user with multiple roles', function () {
        // Give patient user both patient and doctor roles
        $this->patientUser->assignRole(Role::DOCTOR);

        $response = $this->actingAs($this->patientUser)->get('/test-doctor');

        $response->assertSuccessful();
    });

    it('handles user with no roles', function () {
        $userWithoutRoles = User::factory()->create();

        $response = $this->actingAs($userWithoutRoles)->get('/test-admin');

        $response->assertForbidden();
    });
});
