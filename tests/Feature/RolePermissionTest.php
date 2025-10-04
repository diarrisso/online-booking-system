<?php

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Seed roles and permissions for tests
    $this->seed(RolesAndPermissionsSeeder::class);
});

test('user can be assigned a role', function () {
    $user = User::factory()->create();
    $role = Role::where('name', Role::DOCTOR)->first();

    $user->assignRole($role);

    expect($user->hasRole(Role::DOCTOR))->toBeTrue();
    expect($user->roles)->toHaveCount(1);
});

test('user can have multiple roles', function () {
    $user = User::factory()->create();

    $user->assignRole(Role::DOCTOR);
    $user->assignRole(Role::SECRETARY);

    expect($user->hasAnyRole([Role::DOCTOR, Role::SECRETARY]))->toBeTrue();
    expect($user->roles)->toHaveCount(2);
});

test('user can be removed from a role', function () {
    $user = User::factory()->create();
    $user->assignRole(Role::DOCTOR);

    expect($user->hasRole(Role::DOCTOR))->toBeTrue();

    $user->removeRole(Role::DOCTOR);

    expect($user->hasRole(Role::DOCTOR))->toBeFalse();
});

test('role has correct permissions assigned', function () {
    $doctorRole = Role::where('name', Role::DOCTOR)->first();

    expect($doctorRole->hasPermission('view_appointments'))->toBeTrue();
    expect($doctorRole->hasPermission('manage_documents'))->toBeTrue();
    expect($doctorRole->hasPermission('delete_appointments'))->toBeFalse(); // Doctor shouldn't delete
});

test('user has permission through role', function () {
    $user = User::factory()->create();
    $user->assignRole(Role::DOCTOR);

    expect($user->hasPermission('view_appointments'))->toBeTrue();
    expect($user->hasPermission('manage_documents'))->toBeTrue();
});

test('admin can do everything', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    // Admin should have all permissions regardless of roles
    expect($admin->can('any_permission'))->toBeTrue();
});

test('secretary has correct permissions', function () {
    $user = User::factory()->create();
    $user->assignRole(Role::SECRETARY);

    expect($user->hasPermission('manage_appointments'))->toBeTrue();
    expect($user->hasPermission('create_patients'))->toBeTrue();
    expect($user->hasPermission('manage_settings'))->toBeFalse(); // Secretary can't manage settings
});
