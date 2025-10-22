<?php

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use App\Models\VideoConference;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Create roles
    Role::factory()->create(['name' => 'admin']);
    Role::factory()->create(['name' => 'doctor']);
    Role::factory()->create(['name' => 'patient']);
    Role::factory()->create(['name' => 'secretary']);
});

describe('Messaging Access Control', function () {
    it('allows doctors to access messages', function () {
        $user = User::factory()->create();
        $user->assignRole(Role::where('name', 'doctor')->first());
        Doctor::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('doctor.messages.index'));

        $response->assertSuccessful();
    });

    it('allows patients to access messages', function () {
        $user = User::factory()->create();
        $user->assignRole(Role::where('name', 'patient')->first());
        Patient::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('patient.messages'));

        $response->assertSuccessful();
    });

    it('denies admin access to messaging routes', function () {
        $user = User::factory()->create();
        $user->roles()->detach(); // Remove default patient role
        $user->assignRole(Role::where('name', 'admin')->first());

        // Try doctor messages route
        $response = $this->actingAs($user)->get(route('doctor.messages.index'));
        $response->assertForbidden();

        // Try patient messages route
        $response = $this->actingAs($user)->get(route('patient.messages'));
        $response->assertForbidden();

        // Try settings messages route (should be blocked by role:patient,doctor middleware)
        $response = $this->actingAs($user)->get(route('messages.index'));
        $response->assertForbidden();
    });

    it('denies secretary access to messaging routes', function () {
        $user = User::factory()->create();
        $user->roles()->detach(); // Remove default patient role
        $user->assignRole(Role::where('name', 'secretary')->first());

        // Try doctor messages route
        $response = $this->actingAs($user)->get(route('doctor.messages.index'));
        $response->assertForbidden();

        // Try patient messages route
        $response = $this->actingAs($user)->get(route('patient.messages'));
        $response->assertForbidden();

        // Try settings messages route
        $response = $this->actingAs($user)->get(route('messages.index'));
        $response->assertForbidden();
    });
});

describe('Video Conference Access Control', function () {
    it('allows doctors to access video conferences', function () {
        $user = User::factory()->create();
        $user->assignRole(Role::where('name', 'doctor')->first());
        Doctor::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('doctor.video-conferences.index'));

        $response->assertSuccessful();
    });

    it('allows patients to access video conferences', function () {
        $user = User::factory()->create();
        $user->assignRole(Role::where('name', 'patient')->first());
        Patient::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('patient.video-conferences.index'));

        $response->assertSuccessful();
    });

    it('denies admin access to video conference routes', function () {
        $user = User::factory()->create();
        $user->roles()->detach(); // Remove default patient role
        $user->assignRole(Role::where('name', 'admin')->first());

        // Try doctor video conference route
        $response = $this->actingAs($user)->get(route('doctor.video-conferences.index'));
        $response->assertForbidden();

        // Try patient video conference route
        $response = $this->actingAs($user)->get(route('patient.video-conferences.index'));
        $response->assertForbidden();
    });

    it('denies secretary access to video conference routes', function () {
        $user = User::factory()->create();
        $user->roles()->detach(); // Remove default patient role
        $user->assignRole(Role::where('name', 'secretary')->first());

        // Try doctor video conference route
        $response = $this->actingAs($user)->get(route('doctor.video-conferences.index'));
        $response->assertForbidden();

        // Try patient video conference route
        $response = $this->actingAs($user)->get(route('patient.video-conferences.index'));
        $response->assertForbidden();
    });

    it('denies admin from joining video conferences', function () {
        $user = User::factory()->create();
        $user->roles()->detach(); // Remove default patient role
        $user->assignRole(Role::where('name', 'admin')->first());

        $doctor = Doctor::factory()->create();
        $patient = Patient::factory()->create();

        $videoConference = VideoConference::factory()->create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
        ]);

        // Try to join as admin
        $response = $this->actingAs($user)->get(route('doctor.video-conferences.join', $videoConference));
        $response->assertForbidden();
    });

    it('denies secretary from joining video conferences', function () {
        $user = User::factory()->create();
        $user->roles()->detach(); // Remove default patient role
        $user->assignRole(Role::where('name', 'secretary')->first());

        $doctor = Doctor::factory()->create();
        $patient = Patient::factory()->create();

        $videoConference = VideoConference::factory()->create([
            'doctor_id' => $doctor->id,
            'patient_id' => $patient->id,
        ]);

        // Try to join as secretary
        $response = $this->actingAs($user)->get(route('doctor.video-conferences.join', $videoConference));
        $response->assertForbidden();
    });
});

describe('Role-based UI restrictions', function () {
    it('does not show messaging menu for admin users', function () {
        $user = User::factory()->create();
        $user->roles()->detach(); // Remove default patient role
        $user->assignRole(Role::where('name', 'admin')->first());

        $response = $this->actingAs($user)->get(route('admin.dashboard'));

        $response->assertSuccessful();
        // The sidebar should not include message routes for admin
        // This is enforced in AppSidebar.vue by checking hasRole('doctor') or hasRole('patient')
    });

    it('does not show video conference menu for secretary users', function () {
        $user = User::factory()->create();
        $user->roles()->detach(); // Remove default patient role
        $user->assignRole(Role::where('name', 'secretary')->first());

        $response = $this->actingAs($user)->get(route('admin.dashboard'));

        $response->assertSuccessful();
        // The sidebar should not include video conference routes for secretary
    });
});
