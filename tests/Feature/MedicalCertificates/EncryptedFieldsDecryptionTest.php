<?php

use App\Models\Doctor;
use App\Models\MedicalCertificate;
use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;
use function Pest\Laravel\seed;

uses(RefreshDatabase::class);

it('decrypts legacy encrypted medical certificate fields on show page', function (): void {
    seed(RolesAndPermissionsSeeder::class);

    // Create admin user and assign role
    $admin = User::factory()->create([
        'is_admin' => true,
        'email_verified_at' => now(),
    ]);
    $admin->assignRole(Role::ADMIN);

    // Create doctor and patient
    $doctor = Doctor::factory()->create();
    $patient = Patient::factory()->create();

    // Create a certificate using factory first (will encrypt with encryptString via model)
    $certificate = MedicalCertificate::factory()->create([
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'diagnosis_summary' => 'placeholder',
        'recommendations' => 'placeholder',
        'status' => 'active',
    ]);

    // Simulate legacy encryption format by directly writing Crypt::encrypt payloads
    $legacyDiagnosis = 'Fatigue aiguë avec besoin de repos';
    $legacyRecs = 'Repos strict de 3 jours et hydratation';

    DB::table('medical_certificates')
        ->where('id', $certificate->id)
        ->update([
            'diagnosis_summary' => Crypt::encrypt($legacyDiagnosis),
            'recommendations' => Crypt::encrypt($legacyRecs),
        ]);

    actingAs($admin);

    $response = get(route('admin.medical-certificates.show', $certificate->id));

    $response->assertSuccessful();
    $response->assertInertia(fn ($page) => $page
        ->component('Admin/MedicalCertificates/Show')
        ->where('certificate.diagnosis_summary', $legacyDiagnosis)
        ->where('certificate.recommendations', $legacyRecs)
    );
});
