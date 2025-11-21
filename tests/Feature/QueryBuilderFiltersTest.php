<?php

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\TimeSlot;
use App\Models\User;

use function Pest\Laravel\actingAs;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);

    $this->admin = User::factory()->create();
    $this->admin->assignRole('admin');
});

describe('Patient QueryBuilder Filters', function () {
    it('filters patients by search term in name', function () {
        $patient1 = Patient::factory()->create(['first_name' => 'John', 'last_name' => 'Doe']);
        $patient2 = Patient::factory()->create(['first_name' => 'Jane', 'last_name' => 'Smith']);

        $response = actingAs($this->admin)
            ->get(route('admin.patients.index', ['filter[search]' => 'John']));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Patients/Index', false)
            ->has('patients.data', 1)
            ->where('patients.data.0.first_name', 'John')
        );
    });

    it('filters patients by exact gender', function () {
        Patient::factory()->create(['gender' => 'male']);
        Patient::factory()->create(['gender' => 'female']);
        Patient::factory()->create(['gender' => 'male']);

        $response = actingAs($this->admin)
            ->get(route('admin.patients.index', ['filter[gender]' => 'male']));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->has('patients.data', 2)
        );
    });

    it('filters patients by blood type', function () {
        Patient::factory()->create(['blood_type' => 'A+']);
        Patient::factory()->create(['blood_type' => 'O-']);
        Patient::factory()->create(['blood_type' => 'A+']);

        $response = actingAs($this->admin)
            ->get(route('admin.patients.index', ['filter[blood_type]' => 'A+']));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->has('patients.data', 2)
        );
    });

    it('sorts patients by created_at descending by default', function () {
        $oldPatient = Patient::factory()->create(['created_at' => now()->subDays(10)]);
        $newPatient = Patient::factory()->create(['created_at' => now()]);

        $response = actingAs($this->admin)
            ->get(route('admin.patients.index'));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->where('patients.data.0.id', $newPatient->id)
        );
    });

    it('sorts patients by name ascending', function () {
        Patient::factory()->create(['first_name' => 'Zebra']);
        Patient::factory()->create(['first_name' => 'Alpha']);

        $response = actingAs($this->admin)
            ->get(route('admin.patients.index', ['sort' => 'first_name']));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->where('patients.data.0.first_name', 'Alpha')
        );
    });

    it('sorts patients by name descending', function () {
        Patient::factory()->create(['first_name' => 'Zebra']);
        Patient::factory()->create(['first_name' => 'Alpha']);

        $response = actingAs($this->admin)
            ->get(route('admin.patients.index', ['sort' => '-first_name']));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->where('patients.data.0.first_name', 'Zebra')
        );
    });

    it('paginates patients with custom per_page', function () {
        Patient::factory()->count(30)->create();

        $response = actingAs($this->admin)
            ->get(route('admin.patients.index', ['per_page' => 10]));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->has('patients.data', 10)
            ->where('patients.total', 30)
        );
    });

    it('combines multiple filters', function () {
        Patient::factory()->create(['first_name' => 'John', 'gender' => 'male', 'blood_type' => 'A+']);
        Patient::factory()->create(['first_name' => 'John', 'gender' => 'male', 'blood_type' => 'O-']);
        Patient::factory()->create(['first_name' => 'Jane', 'gender' => 'female', 'blood_type' => 'A+']);

        $response = actingAs($this->admin)
            ->get(route('admin.patients.index', [
                'filter[search]' => 'John',
                'filter[gender]' => 'male',
                'filter[blood_type]' => 'A+',
            ]));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->has('patients.data', 1)
        );
    });
});

describe('Invoice QueryBuilder Filters', function () {
    it('filters invoices by search term', function () {
        $patient = Patient::factory()->create();
        Invoice::factory()->create([
            'patient_id' => $patient->id,
            'invoice_number' => 'INV-2024-001',
            'paid_amount' => 0, // Ensure pending status
        ]);
        Invoice::factory()->create([
            'patient_id' => $patient->id,
            'invoice_number' => 'INV-2024-999',
            'paid_amount' => 0,
        ]);

        $response = actingAs($this->admin)
            ->get(route('admin.invoices.index', ['filter[search]' => '001']));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->has('invoices.data', 1)
        );
    });

    it('filters invoices by payment status', function () {
        $patient = Patient::factory()->create();
        // Use subtotal/paid_amount to control payment_status (calculated by boot method)
        Invoice::factory()->create(['patient_id' => $patient->id, 'subtotal' => 100, 'discount' => 0, 'tax_rate' => 0, 'paid_amount' => 100]); // paid
        Invoice::factory()->create(['patient_id' => $patient->id, 'subtotal' => 100, 'discount' => 0, 'tax_rate' => 0, 'paid_amount' => 0]); // pending
        Invoice::factory()->create(['patient_id' => $patient->id, 'subtotal' => 100, 'discount' => 0, 'tax_rate' => 0, 'paid_amount' => 100]); // paid

        $response = actingAs($this->admin)
            ->get(route('admin.invoices.index', ['filter[status]' => 'paid']));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->has('invoices.data', 2)
        );
    });

    it('sorts invoices by issue date', function () {
        $patient = Patient::factory()->create();
        $oldInvoice = Invoice::factory()->create([
            'patient_id' => $patient->id,
            'issue_date' => now()->subMonth(),
        ]);
        $newInvoice = Invoice::factory()->create([
            'patient_id' => $patient->id,
            'issue_date' => now(),
        ]);

        $response = actingAs($this->admin)
            ->get(route('admin.invoices.index', ['sort' => '-issue_date']));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->where('invoices.data.0.id', $newInvoice->id)
        );
    });

    it('sorts invoices by total amount', function () {
        $patient = Patient::factory()->create();
        Invoice::factory()->create(['patient_id' => $patient->id, 'total' => 100.00]);
        $highInvoice = Invoice::factory()->create(['patient_id' => $patient->id, 'total' => 500.00]);

        $response = actingAs($this->admin)
            ->get(route('admin.invoices.index', ['sort' => '-total']));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->where('invoices.data.0.id', $highInvoice->id)
        );
    });
});

describe('Appointment QueryBuilder Filters', function () {
    it('filters appointments by status', function () {
        $doctor = Doctor::factory()->create();
        $patient = Patient::factory()->create();
        $timeSlot1 = TimeSlot::factory()->create(['doctor_id' => $doctor->id]);
        $timeSlot2 = TimeSlot::factory()->create(['doctor_id' => $doctor->id]);

        Appointment::factory()->create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'time_slot_id' => $timeSlot1->id,
            'status' => 'confirmed',
        ]);
        Appointment::factory()->create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'time_slot_id' => $timeSlot2->id,
            'status' => 'cancelled',
        ]);

        $response = actingAs($this->admin)
            ->get(route('admin.appointments.index', ['filter[status]' => 'confirmed']));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->has('appointments.data', 1)
        );
    });

    it('filters appointments by date range', function () {
        $doctor = Doctor::factory()->create();
        $patient = Patient::factory()->create();
        $timeSlot1 = TimeSlot::factory()->create(['doctor_id' => $doctor->id]);
        $timeSlot2 = TimeSlot::factory()->create(['doctor_id' => $doctor->id]);

        Appointment::factory()->create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'time_slot_id' => $timeSlot1->id,
            'appointment_date' => now()->subDays(5),
        ]);
        Appointment::factory()->create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'time_slot_id' => $timeSlot2->id,
            'appointment_date' => now(),
        ]);

        $response = actingAs($this->admin)
            ->get(route('admin.appointments.index', [
                'filter[from_date]' => now()->subDay()->format('Y-m-d'),
                'filter[to_date]' => now()->addDay()->format('Y-m-d'),
            ]));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->has('appointments.data', 1)
        );
    });

    it('sorts appointments by date descending by default', function () {
        $doctor = Doctor::factory()->create();
        $patient = Patient::factory()->create();
        $timeSlot1 = TimeSlot::factory()->create(['doctor_id' => $doctor->id]);
        $timeSlot2 = TimeSlot::factory()->create(['doctor_id' => $doctor->id]);

        $oldAppointment = Appointment::factory()->create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'time_slot_id' => $timeSlot1->id,
            'appointment_date' => now()->subWeek(),
        ]);
        $newAppointment = Appointment::factory()->create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'time_slot_id' => $timeSlot2->id,
            'appointment_date' => now(),
        ]);

        $response = actingAs($this->admin)
            ->get(route('admin.appointments.index'));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->where('appointments.data.0.id', $newAppointment->id)
        );
    });
});

describe('Security and Edge Cases', function () {
    it('prevents unauthorized access to filtered data', function () {
        $regularUser = User::factory()->create();

        $response = actingAs($regularUser)
            ->get(route('admin.patients.index', ['filter[search]' => 'test']));

        $response->assertStatus(403);
    });

    it('handles empty filter values gracefully', function () {
        Patient::factory()->count(5)->create();

        $response = actingAs($this->admin)
            ->get(route('admin.patients.index', [
                'filter[search]' => '',
                'filter[gender]' => '',
            ]));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->has('patients.data', 5)
        );
    });

    it('rejects invalid filter keys with 400', function () {
        Patient::factory()->count(3)->create();

        $response = actingAs($this->admin)
            ->get(route('admin.patients.index', [
                'filter[invalid_field]' => 'test',
                'filter[another_invalid]' => 'value',
            ]));

        // Spatie QueryBuilder rejects invalid filters
        $response->assertStatus(400);
    });

    it('rejects invalid sort columns with 400', function () {
        Patient::factory()->count(3)->create();

        $response = actingAs($this->admin)
            ->get(route('admin.patients.index', [
                'sort' => 'invalid_column',
            ]));

        // Spatie QueryBuilder rejects invalid sort columns
        $response->assertStatus(400);
    });

    it('handles SQL injection attempts safely', function () {
        Patient::factory()->create(['first_name' => 'Normal']);

        $response = actingAs($this->admin)
            ->get(route('admin.patients.index', [
                'filter[search]' => "'; DROP TABLE patients; --",
            ]));

        $response->assertStatus(200);
        // Table should still exist
        expect(Patient::count())->toBe(1);
    });
});

describe('Pagination', function () {
    it('respects per_page parameter', function () {
        Patient::factory()->count(50)->create();

        $response = actingAs($this->admin)
            ->get(route('admin.patients.index', ['per_page' => 25]));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->has('patients.data', 25)
            ->where('patients.per_page', 25)
        );
    });

    it('defaults to standard per_page when not specified', function () {
        Patient::factory()->count(50)->create();

        $response = actingAs($this->admin)
            ->get(route('admin.patients.index'));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->where('patients.per_page', 15)
        );
    });

    it('includes pagination metadata', function () {
        Patient::factory()->count(50)->create();

        $response = actingAs($this->admin)
            ->get(route('admin.patients.index', ['per_page' => 10]));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->has('patients.total')
            ->has('patients.current_page')
            ->has('patients.last_page')
            ->where('patients.total', 50)
        );
    });
});
