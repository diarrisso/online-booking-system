<?php

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Seed roles and permissions
    $this->seed(RolesAndPermissionsSeeder::class);

    // Create admin user
    $this->admin = User::factory()->create();
    $this->admin->assignRole(Role::ADMIN);

    // Create doctor user
    $this->doctorUser = User::factory()->create();
    $this->doctorUser->assignRole(Role::DOCTOR);
    $this->doctor = Doctor::factory()->create(['user_id' => $this->doctorUser->id]);

    // Create patient
    $this->patient = Patient::factory()->create();

    // Create prescription
    $this->prescription = Prescription::factory()->create([
        'patient_id' => $this->patient->id,
        'doctor_id' => $this->doctor->id,
    ]);
});

describe('Prescription Index', function () {
    it('displays prescriptions list for admin', function () {
        $response = $this->actingAs($this->admin)->get(route('admin.prescriptions.index'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page->component('Admin/Prescriptions/Index'));
    });

    it('displays prescriptions list for doctor', function () {
        $response = $this->actingAs($this->doctorUser)->get(route('admin.prescriptions.index'));

        $response->assertSuccessful();
    });

    it('requires authentication', function () {
        $response = $this->get(route('admin.prescriptions.index'));

        $response->assertRedirect(route('login'));
    });
});

describe('Prescription Show', function () {
    it('displays single prescription for admin', function () {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.prescriptions.show', $this->prescription));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Prescriptions/Show')
            ->has('prescription')
        );
    });

    it('allows doctor to view their own prescription', function () {
        $response = $this->actingAs($this->doctorUser)
            ->get(route('admin.prescriptions.show', $this->prescription));

        $response->assertSuccessful();
    });
});

describe('Prescription Create', function () {
    it('displays create prescription form', function () {
        $response = $this->actingAs($this->admin)->get(route('admin.prescriptions.create'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page->component('Admin/Prescriptions/Create'));
    });

    it('creates new prescription with valid data', function () {
        $prescriptionData = [
            'patient_id' => $this->patient->id,
            'doctor_id' => $this->doctor->id,
            'prescription_date' => now()->toDateString(),
            'status' => 'active',
            'medications' => [
                [
                    'name' => 'Paracetamol',
                    'dosage' => '500mg',
                    'frequency' => '3 times daily',
                    'duration' => '7 days',
                    'instructions' => 'Take with food',
                ],
            ],
            'diagnosis' => 'Common cold',
            'notes' => 'Follow up in 1 week',
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.prescriptions.store'), $prescriptionData);

        $response->assertRedirect();
        $this->assertDatabaseHas('prescriptions', [
            'patient_id' => $this->patient->id,
            'doctor_id' => $this->doctor->id,
            'diagnosis' => 'Common cold',
        ]);
    });

    it('validates required fields', function ($field) {
        $prescriptionData = [
            'patient_id' => $this->patient->id,
            'doctor_id' => $this->doctor->id,
            'prescription_date' => now()->toDateString(),
            'status' => 'active',
        ];

        unset($prescriptionData[$field]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.prescriptions.store'), $prescriptionData);

        $response->assertSessionHasErrors($field);
    })->with(['patient_id', 'doctor_id', 'prescription_date']);
});

describe('Prescription Update', function () {
    it('updates prescription with valid data', function () {
        $updateData = [
            'status' => 'completed',
            'notes' => 'Treatment completed successfully',
        ];

        $response = $this->actingAs($this->admin)
            ->put(route('admin.prescriptions.update', $this->prescription), $updateData);

        $response->assertRedirect();
        $this->prescription->refresh();
        expect($this->prescription->status)->toBe('completed');
    });
});

describe('Prescription Delete', function () {
    it('deletes prescription', function () {
        $response = $this->actingAs($this->admin)
            ->delete(route('admin.prescriptions.destroy', $this->prescription));

        $response->assertRedirect();
        $this->assertSoftDeleted('prescriptions', ['id' => $this->prescription->id]);
    });
});

describe('Prescription PDF Download', function () {
    it('generates PDF for prescription', function () {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.prescriptions.download', $this->prescription));

        $response->assertSuccessful();
        $response->assertHeader('Content-Type', 'application/pdf');
    });
});

describe('Prescription Mark as Dispensed', function () {
    it('marks prescription as dispensed', function () {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.prescriptions.dispensed', $this->prescription));

        $response->assertRedirect();
        $this->prescription->refresh();
        expect($this->prescription->status)->toBe('dispensed');
    });
});

describe('Prescription Renewal', function () {
    it('creates renewed prescription from existing one', function () {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.prescriptions.renew', $this->prescription));

        $response->assertRedirect();

        // Check that a new prescription was created
        $renewedPrescription = Prescription::where('patient_id', $this->prescription->patient_id)
            ->where('id', '!=', $this->prescription->id)
            ->latest()
            ->first();

        expect($renewedPrescription)->not->toBeNull();
        expect($renewedPrescription->patient_id)->toBe($this->prescription->patient_id);
    });
});
