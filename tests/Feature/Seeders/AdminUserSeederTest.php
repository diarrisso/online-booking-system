<?php

use App\Models\Role;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\seed;

uses(RefreshDatabase::class);

it('seeds default users with expected roles', function (): void {
    // Ensure roles exist first
    seed(RolesAndPermissionsSeeder::class);

    // Run the specific seeder under test
    seed(AdminUserSeeder::class);

    // Admin assertions
    $admin = User::where('email', 'admin@cabinet.com')->first();
    expect($admin)->not->toBeNull()
        ->and($admin->is_admin)->toBeTrue()
        ->and($admin->hasRole(Role::ADMIN))->toBeTrue();

    // Doctor assertions
    $doctor = User::where('email', 'docteur@cabinet.com')->first();
    expect($doctor)->not->toBeNull()
        ->and($doctor->is_admin)->toBeFalse()
        ->and($doctor->hasRole(Role::DOCTOR))->toBeTrue();

    // Secretary assertions
    $secretary = User::where('email', 'secretaire@cabinet.com')->first();
    expect($secretary)->not->toBeNull()
        ->and($secretary->is_admin)->toBeFalse()
        ->and($secretary->hasRole(Role::SECRETARY))->toBeTrue();
});
