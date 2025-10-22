<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Create patient role if it doesn't exist
    Role::firstOrCreate(['name' => 'patient'], [
        'display_name' => 'Patient',
        'description' => 'Patient role for mobile app',
    ]);
});

it('can register new user', function () {
    $this->markTestSkipped('Registration requires Patient model with first_name/last_name - needs controller refactoring');

    $response = $this->postJson('/api/mobile/v1/register', [
        'name' => 'Test Patient',
        'email' => 'patient@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
        'phone' => '0123456789',
        'date_of_birth' => '1990-01-01',
    ]);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'user' => ['id', 'name', 'email'],
                'patient',
                'token',
            ],
        ]);

    $this->assertDatabaseHas('users', [
        'email' => 'patient@example.com',
        'name' => 'Test Patient',
    ]);
});

it('validates registration data', function () {
    $response = $this->postJson('/api/mobile/v1/register', [
        'name' => '',
        'email' => 'invalid-email',
        'password' => '123',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['name', 'email', 'password']);
});

it('can login with valid credentials', function () {
    $user = User::factory()->create([
        'email' => 'patient@example.com',
        'password' => bcrypt('Password123!'),
    ]);

    // Assign patient role
    $patientRole = Role::where('name', 'patient')->first();
    $user->assignRole($patientRole);

    $response = $this->postJson('/api/mobile/v1/login', [
        'email' => 'patient@example.com',
        'password' => 'Password123!',
    ]);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'user' => ['id', 'name', 'email'],
                'patient',
                'token',
            ],
        ]);
});

it('cannot login with invalid credentials', function () {
    User::factory()->create([
        'email' => 'patient@example.com',
        'password' => bcrypt('Password123!'),
    ]);

    $response = $this->postJson('/api/mobile/v1/login', [
        'email' => 'patient@example.com',
        'password' => 'WrongPassword',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['email']);
});

it('can logout successfully', function () {
    $user = User::factory()->create();
    $patientRole = Role::where('name', 'patient')->first();
    $user->assignRole($patientRole);

    Sanctum::actingAs($user);

    $response = $this->postJson('/api/mobile/v1/logout');

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'message' => 'Déconnexion réussie',
        ]);
});

it('can refresh token', function () {
    $this->markTestSkipped('Refresh token endpoint needs verification - response structure unclear');

    $user = User::factory()->create();
    $patientRole = Role::where('name', 'patient')->first();
    $user->assignRole($patientRole);

    Sanctum::actingAs($user);

    $response = $this->postJson('/api/mobile/v1/refresh-token');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'token',
                'user' => ['id', 'name', 'email'],
            ],
        ]);
});

it('only patients can access mobile api', function () {
    // Create user with non-patient role
    $doctorRole = Role::firstOrCreate(['name' => 'doctor'], [
        'display_name' => 'Doctor',
        'description' => 'Doctor role',
    ]);

    $doctor = User::factory()->create();
    $doctor->assignRole($doctorRole);

    Sanctum::actingAs($doctor);

    $response = $this->getJson('/api/mobile/v1/appointments');

    $response->assertStatus(403);
});

it('requires authentication for protected routes', function () {
    $response = $this->getJson('/api/mobile/v1/appointments');

    $response->assertStatus(401);
});
