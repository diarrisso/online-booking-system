<?php

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use App\Services\PdfGeneratorService;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\post;
use function Pest\Laravel\seed;

uses(RefreshDatabase::class);

it('allows admin to create a medical certificate (pdf generation mocked)', function (): void {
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

    // Mock PDF generation to avoid external deps
    $this->mock(PdfGeneratorService::class)
        ->shouldReceive('generateCertificatePdf')
        ->andReturn('certificates/DUMMY.pdf');

    actingAs($admin);

    $response = post(route('admin.medical-certificates.store'), [
        'patient_id' => $patient->id,
        'doctor_id' => $doctor->id,
        'certificate_type' => 'sick_leave',
        'issue_date' => now()->toDateString(),
        'patient_consent' => true,
        // optional fields
        'diagnosis_summary' => 'Fatigue aiguë',
    ]);

    $response->assertRedirect();
});
