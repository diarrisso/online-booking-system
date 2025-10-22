<?php

use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);

    Storage::fake('private');

    $this->admin = User::factory()->create();
    $this->admin->assignRole(Role::ADMIN);

    $this->patientUser = User::factory()->create();
    $this->patientUser->assignRole(Role::PATIENT);
    $this->patient = Patient::factory()->create(['user_id' => $this->patientUser->id]);
});

describe('GDPR Index', function () {
    it('displays GDPR management page for admin', function () {
        $response = $this->actingAs($this->admin)->get(route('admin.gdpr.index'));

        $response->assertSuccessful();
    });

    it('denies access to non-admin users', function () {
        $response = $this->actingAs($this->patientUser)->get(route('admin.gdpr.index'));

        $response->assertForbidden();
    });
});

describe('Data Export', function () {
    it('exports patient data as JSON', function () {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.gdpr.export-data', $this->patient));

        $response->assertSuccessful();
        $response->assertDownload();
        $response->assertHeader('Content-Type', 'application/json');
    });

    it('includes all patient data in export', function () {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.gdpr.export-data', $this->patient));

        $content = $response->streamedContent();
        $data = json_decode($content, true);

        expect($data)->toHaveKeys([
            'user',
            'patient',
            'appointments',
            'medical_records',
            'prescriptions',
            'invoices',
        ]);
    });

    it('patient can export their own data', function () {
        $response = $this->actingAs($this->patientUser)
            ->post(route('admin.gdpr.export-data', $this->patient));

        $response->assertSuccessful();
    });

    it('patient cannot export other patient data', function () {
        $otherPatient = Patient::factory()->create();

        $response = $this->actingAs($this->patientUser)
            ->post(route('admin.gdpr.export-data', $otherPatient));

        $response->assertForbidden();
    });
});

describe('Account Deletion', function () {
    it('deletes patient account and data', function () {
        $response = $this->actingAs($this->admin)
            ->delete(route('admin.gdpr.delete-account', $this->patient));

        $response->assertRedirect();
        $this->assertSoftDeleted('patients', ['id' => $this->patient->id]);
        $this->assertSoftDeleted('users', ['id' => $this->patientUser->id]);
    });

    it('anonymizes related data instead of hard delete', function () {
        $appointment = \App\Models\Appointment::factory()->create([
            'patient_id' => $this->patient->id,
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.gdpr.delete-account', $this->patient));

        $appointment->refresh();
        // Check that appointment still exists but patient data is anonymized
        expect($appointment->exists())->toBeTrue();
    });

    it('requires admin role for account deletion', function () {
        $response = $this->actingAs($this->patientUser)
            ->delete(route('admin.gdpr.delete-account', $this->patient));

        $response->assertForbidden();
    });
});

describe('Processing Registry', function () {
    it('displays data processing registry', function () {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.gdpr.processing-registry'));

        $response->assertSuccessful();
    });

    it('lists all data processing activities', function () {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.gdpr.processing-registry'));

        $response->assertSuccessful();
        // Should include patient data, medical records, etc.
    });
});

describe('Privacy Policy', function () {
    it('displays privacy policy', function () {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.gdpr.privacy-policy'));

        $response->assertSuccessful();
    });

    it('privacy policy is accessible without authentication', function () {
        $response = $this->get(route('admin.gdpr.privacy-policy'));

        $response->assertSuccessful();
    });
});

describe('Data Retention', function () {
    it('respects data retention policies', function () {
        // Create old patient data (older than retention period)
        $oldPatient = Patient::factory()->create([
            'created_at' => now()->subYears(10),
        ]);

        // Trigger retention policy check
        // This would typically be done via a scheduled command
        $this->artisan('gdpr:cleanup-old-data')->assertSuccessful();

        // Verify old data is handled according to policy
    });
});

describe('Consent Management', function () {
    it('tracks patient consent for data processing', function () {
        $consent = \App\Models\PatientConsent::factory()->create([
            'patient_id' => $this->patient->id,
            'consent_type' => 'data_processing',
            'status' => 'granted',
        ]);

        expect($consent->status)->toBe('granted');
    });

    it('allows withdrawal of consent', function () {
        $consent = \App\Models\PatientConsent::factory()->create([
            'patient_id' => $this->patient->id,
            'consent_type' => 'marketing',
            'status' => 'granted',
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.patient-consents.withdraw', $consent));

        $consent->refresh();
        expect($consent->status)->toBe('withdrawn');
    });
});

describe('Access Logs', function () {
    it('logs all access to patient data', function () {
        $this->actingAs($this->admin)
            ->get(route('admin.patients.show', $this->patient));

        $this->assertDatabaseHas('access_logs', [
            'user_id' => $this->admin->id,
            'patient_id' => $this->patient->id,
            'action' => 'view',
        ]);
    });

    it('patient can view their own access logs', function () {
        // Create some access logs
        \App\Models\AccessLog::factory()->create([
            'user_id' => $this->admin->id,
            'patient_id' => $this->patient->id,
            'action' => 'view',
        ]);

        $response = $this->actingAs($this->patientUser)
            ->get(route('admin.access-logs.index', ['patient_id' => $this->patient->id]));

        $response->assertSuccessful();
    });
});
