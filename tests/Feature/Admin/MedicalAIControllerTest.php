<?php

use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Seed roles first
    $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);

    // Create admin user
    $this->admin = User::factory()->create();
    $this->admin->assignRole('admin');

    // Create test patient
    $this->patient = Patient::factory()->create([
        'first_name' => 'John',
        'last_name' => 'Doe',
        'date_of_birth' => now()->subYears(30),
    ]);
});

describe('Medical AI Index Page', function () {
    it('can be accessed by admin users', function () {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.medical-ai.index'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/MedicalAI/Index', false) // Don't verify file exists in tests
            ->has('patients')
            ->has('ai_enabled')
            ->has('ai_provider')
            ->has('ai_model')
        );
    });

    it('cannot be accessed by non-admin users', function () {
        $user = User::factory()->create();
        $user->assignRole('doctor');

        $response = $this->actingAs($user)
            ->get(route('admin.medical-ai.index'));

        $response->assertForbidden();
    });

    it('redirects unauthenticated users to login', function () {
        $response = $this->get(route('admin.medical-ai.index'));

        $response->assertRedirect(route('login'));
    });

    it('returns patients list with correct structure', function () {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.medical-ai.index'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->has('patients.0', fn ($patient) => $patient
                ->has('id')
                ->has('first_name')
                ->has('last_name')
                ->has('email')
                ->has('date_of_birth')
                ->has('age')
            )
        );
    });
});

describe('Patient Analysis', function () {
    it('requires AI to be enabled', function () {
        config(['ai.enabled' => false]);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.medical-ai.analyze-patient'), [
                'patient_id' => $this->patient->id,
            ]);

        $response->assertForbidden();
        $response->assertJson([
            'error' => 'AI features are disabled. Enable them in .env (AI_ENABLED=true)',
        ]);
    });

    it('validates patient_id is required', function () {
        config(['ai.enabled' => true]);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.medical-ai.analyze-patient'), []);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['patient_id']);
    });

    it('validates patient_id exists in database', function () {
        config(['ai.enabled' => true]);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.medical-ai.analyze-patient'), [
                'patient_id' => 99999,
            ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['patient_id']);
    });

    it('requires admin role', function () {
        $doctor = User::factory()->create();
        $doctor->assignRole('doctor');

        $response = $this->actingAs($doctor)
            ->postJson(route('admin.medical-ai.analyze-patient'), [
                'patient_id' => $this->patient->id,
            ]);

        $response->assertForbidden();
    });
});

describe('Medical Report Generation', function () {
    it('requires AI to be enabled', function () {
        config(['ai.enabled' => false]);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.medical-ai.generate-report'), [
                'patient_id' => $this->patient->id,
                'type' => 'comprehensive',
            ]);

        $response->assertForbidden();
    });

    it('validates required fields', function () {
        config(['ai.enabled' => true]);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.medical-ai.generate-report'), []);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['patient_id', 'type']);
    });

    it('validates report type is valid', function () {
        config(['ai.enabled' => true]);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.medical-ai.generate-report'), [
                'patient_id' => $this->patient->id,
                'type' => 'invalid_type',
            ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['type']);
    });

    it('accepts valid report types', function ($type) {
        config(['ai.enabled' => true]);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.medical-ai.generate-report'), [
                'patient_id' => $this->patient->id,
                'type' => $type,
            ]);

        // Will fail without API key, but validation should pass
        expect($response->status())->toBeIn([403, 500, 200]);
    })->with(['comprehensive', 'summary', 'evolution']);

    it('validates date range when provided', function () {
        config(['ai.enabled' => true]);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.medical-ai.generate-report'), [
                'patient_id' => $this->patient->id,
                'type' => 'comprehensive',
                'start_date' => '2024-12-31',
                'end_date' => '2024-01-01', // End before start
            ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['end_date']);
    });
});

describe('Drug Interactions Detection', function () {
    it('requires AI to be enabled', function () {
        config(['ai.enabled' => false]);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.medical-ai.detect-interactions'), [
                'medications' => [
                    ['name' => 'Aspirin'],
                    ['name' => 'Warfarin'],
                ],
            ]);

        $response->assertForbidden();
    });

    it('validates medications array is required', function () {
        config(['ai.enabled' => true]);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.medical-ai.detect-interactions'), []);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['medications']);
    });

    it('validates at least 2 medications are required', function () {
        config(['ai.enabled' => true]);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.medical-ai.detect-interactions'), [
                'medications' => [
                    ['name' => 'Aspirin'],
                ],
            ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['medications']);
    });

    it('validates medication name is required', function () {
        config(['ai.enabled' => true]);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.medical-ai.detect-interactions'), [
                'medications' => [
                    ['name' => 'Aspirin'],
                    ['name' => ''], // Empty name
                ],
            ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['medications.1.name']);
    });
});

describe('Diagnostic Suggestions', function () {
    it('requires AI to be enabled', function () {
        config(['ai.enabled' => false]);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.medical-ai.suggest-diagnostic'), [
                'symptoms' => 'Patient has severe headache and nausea',
            ]);

        $response->assertForbidden();
    });

    it('validates symptoms are required', function () {
        config(['ai.enabled' => true]);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.medical-ai.suggest-diagnostic'), []);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['symptoms']);
    });

    it('validates symptoms minimum length', function () {
        config(['ai.enabled' => true]);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.medical-ai.suggest-diagnostic'), [
                'symptoms' => 'headache', // Too short (< 10 chars)
            ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['symptoms']);
    });

    it('accepts valid symptoms description', function () {
        config(['ai.enabled' => true]);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.medical-ai.suggest-diagnostic'), [
                'symptoms' => 'Patient presents with severe headache, nausea, and photophobia',
            ]);

        // Will fail without API key, but validation should pass
        expect($response->status())->toBeIn([403, 500, 200]);
    });

    it('accepts optional patient history', function () {
        config(['ai.enabled' => true]);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.medical-ai.suggest-diagnostic'), [
                'symptoms' => 'Patient presents with severe headache and nausea',
                'patient_history' => [
                    'allergies' => ['penicillin'],
                    'medications' => ['aspirin'],
                ],
            ]);

        // Will fail without API key, but validation should pass
        expect($response->status())->toBeIn([403, 500, 200]);
    });
});

describe('Handover Summary Generation', function () {
    it('requires AI to be enabled', function () {
        config(['ai.enabled' => false]);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.medical-ai.generate-handover'), [
                'patient_id' => $this->patient->id,
                'purpose' => 'referral',
            ]);

        $response->assertForbidden();
    });

    it('validates required fields', function () {
        config(['ai.enabled' => true]);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.medical-ai.generate-handover'), []);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['patient_id', 'purpose']);
    });

    it('validates purpose is valid', function () {
        config(['ai.enabled' => true]);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.medical-ai.generate-handover'), [
                'patient_id' => $this->patient->id,
                'purpose' => 'invalid_purpose',
            ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['purpose']);
    });

    it('accepts valid purposes', function ($purpose) {
        config(['ai.enabled' => true]);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.medical-ai.generate-handover'), [
                'patient_id' => $this->patient->id,
                'purpose' => $purpose,
            ]);

        // Will fail without API key, but validation should pass
        expect($response->status())->toBeIn([403, 500, 200]);
    })->with(['referral', 'transfer']);
});

describe('Trends Analysis', function () {
    it('requires AI to be enabled', function () {
        config(['ai.enabled' => false]);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.medical-ai.analyze-trends'), [
                'patient_id' => $this->patient->id,
                'parameter' => 'blood_pressure',
            ]);

        $response->assertForbidden();
    });

    it('validates required fields', function () {
        config(['ai.enabled' => true]);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.medical-ai.analyze-trends'), []);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['patient_id', 'parameter']);
    });

    it('accepts valid trend analysis request', function () {
        config(['ai.enabled' => true]);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.medical-ai.analyze-trends'), [
                'patient_id' => $this->patient->id,
                'parameter' => 'blood_pressure',
            ]);

        // Will fail without API key, but validation should pass
        expect($response->status())->toBeIn([403, 500, 200]);
    });
});

describe('AI Statistics', function () {
    it('can be accessed by admin', function () {
        $response = $this->actingAs($this->admin)
            ->getJson(route('admin.medical-ai.statistics'));

        $response->assertSuccessful();
        $response->assertJsonStructure([
            'today' => ['requests', 'analyses', 'reports'],
            'this_week' => ['requests', 'analyses', 'reports'],
            'this_month' => ['requests', 'analyses', 'reports'],
        ]);
    });

    it('cannot be accessed by non-admin', function () {
        $doctor = User::factory()->create();
        $doctor->assignRole('doctor');

        $response = $this->actingAs($doctor)
            ->getJson(route('admin.medical-ai.statistics'));

        $response->assertForbidden();
    });
});
