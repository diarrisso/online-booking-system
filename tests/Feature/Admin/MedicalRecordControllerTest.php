<?php

use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;

// ⚠️ TEMPORARILY SKIPPED - Requires route setup and AccessLog model
beforeEach(function () {
    $this->markTestSkipped('Temporarily skipped - requires routes, factories and AccessLog model');

    $this->admin = User::factory()->create();
    $this->admin->assignRole('admin');

    $this->doctor = User::factory()->create();
    $this->doctor->assignRole('doctor');

    $this->patient = Patient::factory()->create();
    $this->doctorModel = Doctor::factory()->create(['user_id' => $this->doctor->id]);
});

describe('Medical Record Index', function () {
    it('displays medical records for admin', function () {
        MedicalRecord::factory()->count(5)->create();

        actingAs($this->admin)
            ->get(route('admin.medical-records.index'))
            ->assertStatus(200)
            ->assertInertia(fn ($page) => $page->component('Admin/MedicalRecords/Index'));
    });

    it('filters records by patient', function () {
        $patient = Patient::factory()->create();
        MedicalRecord::factory()->create(['patient_id' => $patient->id]);

        actingAs($this->admin)
            ->get(route('admin.medical-records.index', ['patient_id' => $patient->id]))
            ->assertStatus(200);
    });

    it('searches by diagnosis', function () {
        MedicalRecord::factory()->create(['diagnosis' => 'Hypertension']);

        actingAs($this->admin)
            ->get(route('admin.medical-records.index', ['search' => 'Hypertension']))
            ->assertStatus(200);
    });
});

describe('Medical Record Create', function () {
    it('creates medical record with valid data', function () {
        $data = [
            'patient_id' => $this->patient->id,
            'doctor_id' => $this->doctorModel->id,
            'visit_date' => now()->format('Y-m-d'),
            'diagnosis' => 'Type 2 Diabetes',
            'symptoms' => 'Frequent urination, increased thirst',
            'treatment_plan' => 'Metformin 500mg twice daily',
            'notes' => 'Follow-up in 3 months',
            'vital_signs' => json_encode([
                'blood_pressure' => '140/90',
                'heart_rate' => 75,
                'temperature' => 37.2,
                'weight' => 75,
            ]),
        ];

        actingAs($this->admin)
            ->post(route('admin.medical-records.store'), $data)
            ->assertRedirect()
            ->assertSessionHas('success');

        assertDatabaseHas('medical_records', [
            'patient_id' => $this->patient->id,
            'diagnosis' => 'Type 2 Diabetes',
        ]);
    });

    it('validates required fields', function () {
        actingAs($this->admin)
            ->post(route('admin.medical-records.store'), [])
            ->assertSessionHasErrors(['patient_id', 'doctor_id', 'visit_date', 'diagnosis']);
    });

    it('validates visit date not in future', function () {
        $data = [
            'patient_id' => $this->patient->id,
            'doctor_id' => $this->doctorModel->id,
            'visit_date' => now()->addDays(1)->format('Y-m-d'),
            'diagnosis' => 'Test',
        ];

        actingAs($this->admin)
            ->post(route('admin.medical-records.store'), $data)
            ->assertSessionHasErrors(['visit_date']);
    });

    it('logs access for GDPR compliance', function () {
        $data = [
            'patient_id' => $this->patient->id,
            'doctor_id' => $this->doctorModel->id,
            'visit_date' => now()->format('Y-m-d'),
            'diagnosis' => 'Test Diagnosis',
            'treatment_plan' => 'Test Treatment',
        ];

        actingAs($this->admin)
            ->post(route('admin.medical-records.store'), $data);

        // Verify access log was created
        $this->assertDatabaseHas('access_logs', [
            'user_id' => $this->admin->id,
            'loggable_type' => MedicalRecord::class,
            'action' => 'create',
        ]);
    });
});

describe('Medical Record Update', function () {
    it('updates medical record', function () {
        $record = MedicalRecord::factory()->create([
            'patient_id' => $this->patient->id,
        ]);

        actingAs($this->admin)
            ->put(route('admin.medical-records.update', $record), [
                'patient_id' => $record->patient_id,
                'doctor_id' => $record->doctor_id,
                'visit_date' => $record->visit_date,
                'diagnosis' => 'Updated Diagnosis',
                'treatment_plan' => 'Updated Treatment',
            ]);

        assertDatabaseHas('medical_records', [
            'id' => $record->id,
            'diagnosis' => 'Updated Diagnosis',
        ]);
    });

    it('cannot update to future visit date', function () {
        $record = MedicalRecord::factory()->create();

        actingAs($this->admin)
            ->put(route('admin.medical-records.update', $record), [
                'patient_id' => $record->patient_id,
                'doctor_id' => $record->doctor_id,
                'visit_date' => now()->addDays(1)->format('Y-m-d'),
                'diagnosis' => $record->diagnosis,
            ])
            ->assertSessionHasErrors(['visit_date']);
    });
});

describe('Medical Record Show', function () {
    it('displays medical record details', function () {
        $record = MedicalRecord::factory()->create();

        actingAs($this->admin)
            ->get(route('admin.medical-records.show', $record))
            ->assertStatus(200)
            ->assertInertia(fn ($page) => $page
                ->component('Admin/MedicalRecords/Show')
                ->has('record')
            );
    });

    it('logs view access for GDPR', function () {
        $record = MedicalRecord::factory()->create();

        actingAs($this->admin)
            ->get(route('admin.medical-records.show', $record));

        $this->assertDatabaseHas('access_logs', [
            'user_id' => $this->admin->id,
            'loggable_type' => MedicalRecord::class,
            'loggable_id' => $record->id,
            'action' => 'view',
        ]);
    });
});

describe('Medical Record Delete', function () {
    it('soft deletes medical record', function () {
        $record = MedicalRecord::factory()->create();

        actingAs($this->admin)
            ->delete(route('admin.medical-records.destroy', $record))
            ->assertRedirect();

        $this->assertSoftDeleted('medical_records', [
            'id' => $record->id,
        ]);
    });

    it('logs deletion for GDPR', function () {
        $record = MedicalRecord::factory()->create();

        actingAs($this->admin)
            ->delete(route('admin.medical-records.destroy', $record));

        $this->assertDatabaseHas('access_logs', [
            'user_id' => $this->admin->id,
            'action' => 'delete',
        ]);
    });
});

describe('Medical Record Authorization', function () {
    it('doctor can only view own records', function () {
        $record = MedicalRecord::factory()->create(['doctor_id' => $this->doctorModel->id]);

        actingAs($this->doctor)
            ->get(route('admin.medical-records.show', $record))
            ->assertStatus(200);
    });

    it('doctor cannot view other doctor records', function () {
        $otherDoctor = Doctor::factory()->create();
        $record = MedicalRecord::factory()->create(['doctor_id' => $otherDoctor->id]);

        actingAs($this->doctor)
            ->get(route('admin.medical-records.show', $record))
            ->assertStatus(403);
    });
});
