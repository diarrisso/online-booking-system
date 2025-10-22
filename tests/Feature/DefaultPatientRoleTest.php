<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Create all required roles
    Role::factory()->create(['name' => Role::ADMIN, 'display_name' => 'Administrator']);
    Role::factory()->create(['name' => Role::DOCTOR, 'display_name' => 'Doctor']);
    Role::factory()->create(['name' => Role::PATIENT, 'display_name' => 'Patient']);
    Role::factory()->create(['name' => Role::SECRETARY, 'display_name' => 'Secretary']);
});

describe('Default Patient Role Assignment', function () {
    it('assigns patient role to new users automatically via Observer', function () {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        // Refresh the user to get updated relationships
        $user->refresh();

        expect($user->roles()->count())->toBe(1)
            ->and($user->hasRole(Role::PATIENT))->toBeTrue();
    });

    it('assigns patient role when user is created via factory', function () {
        $user = User::factory()->create();

        expect($user->roles()->count())->toBeGreaterThanOrEqual(1)
            ->and($user->hasRole(Role::PATIENT))->toBeTrue();
    });

    it('does not override existing roles when user already has a role', function () {
        $adminRole = Role::where('name', Role::ADMIN)->first();

        $user = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        // Manually assign admin role first
        $user->assignRole($adminRole);

        // Refresh to get current state
        $user->refresh();

        // User should have admin role, not patient
        expect($user->hasRole(Role::ADMIN))->toBeTrue();
    });

    it('assigns patient role during user registration', function () {
        // Simulate registration request
        $response = $this->post(route('register'), [
            'name' => 'New Patient',
            'email' => 'newpatient@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        // Get the newly created user
        $user = User::where('email', 'newpatient@example.com')->first();

        expect($user)->not->toBeNull()
            ->and($user->hasRole(Role::PATIENT))->toBeTrue()
            ->and($user->roles()->count())->toBe(1);

        $response->assertRedirect(route('dashboard'));
    });

    it('allows patient to access patient routes after registration', function () {
        // Create a new user (should get patient role automatically)
        $user = User::create([
            'name' => 'Patient User',
            'email' => 'patient@example.com',
            'password' => bcrypt('password'),
        ]);

        $user->refresh();

        // Try to access patient route
        $response = $this->actingAs($user)->get(route('patient.profile'));

        $response->assertSuccessful();
    });

    it('prevents patient from accessing admin routes', function () {
        // Create a new user (should get patient role automatically)
        $user = User::create([
            'name' => 'Patient User',
            'email' => 'patient@example.com',
            'password' => bcrypt('password'),
        ]);

        $user->refresh();

        // Try to access admin route
        $response = $this->actingAs($user)->get(route('admin.dashboard'));

        $response->assertForbidden();
    });

    it('prevents patient from accessing doctor routes', function () {
        // Create a new user (should get patient role automatically)
        $user = User::create([
            'name' => 'Patient User',
            'email' => 'patient@example.com',
            'password' => bcrypt('password'),
        ]);

        $user->refresh();

        // Try to access doctor route
        $response = $this->actingAs($user)->get(route('doctor.dashboard'));

        $response->assertForbidden();
    });

    it('logs when patient role is assigned', function () {
        \Illuminate\Support\Facades\Log::spy();

        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        \Illuminate\Support\Facades\Log::shouldHaveReceived('info')
            ->with('Default patient role assigned to new user', [
                'user_id' => $user->id,
                'email' => $user->email,
            ]);
    });

    it('logs warning when patient role does not exist in database', function () {
        // Delete patient role to simulate missing role
        Role::where('name', Role::PATIENT)->delete();

        \Illuminate\Support\Facades\Log::spy();

        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        \Illuminate\Support\Facades\Log::shouldHaveReceived('warning')
            ->with('Patient role not found in database. Cannot assign default role to user.', [
                'user_id' => $user->id,
            ]);
    });
});
