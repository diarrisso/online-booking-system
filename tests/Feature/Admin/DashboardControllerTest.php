<?php

use App\Models\AccessLog;
use App\Models\Appointment;
use App\Models\AppointmentType;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\MedicalCertificate;
use App\Models\MedicalInventoryItem;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\PatientDocument;
use App\Models\Prescription;
use App\Models\Role;
use App\Models\TimeSlot;
use App\Models\User;
use App\Models\WaitingRoom;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/**
 * Helper function to create appointments with unique time slots
 */
function createAppointmentsWithUniqueTimeSlots(int $count, array $attributes = []): void
{
    for ($i = 0; $i < $count; $i++) {
        $timeSlot = TimeSlot::factory()->create();
        Appointment::factory()->create(array_merge($attributes, [
            'time_slot_id' => $timeSlot->id,
        ]));
    }
}

beforeEach(function () {
    // Seed roles and permissions
    $this->seed(RolesAndPermissionsSeeder::class);

    // Create admin user
    $this->admin = User::factory()->create();
    $this->admin->assignRole(Role::ADMIN);

    // Create regular patient user
    $this->patientUser = User::factory()->create();
    $this->patientUser->assignRole(Role::PATIENT);
});

describe('Dashboard Index', function () {
    it('displays dashboard page for admin', function () {
        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Dashboard')
            ->has('stats')
            ->has('recentAppointments')
            ->has('appointmentsByDay')
            ->has('revenueByMonth')
            ->has('recentPatients')
            ->has('todayAppointments')
            ->has('waitingRoom')
            ->has('recentAccessLogs')
            ->has('recentDocuments')
            ->has('appointmentsByStatus')
            ->has('topAppointmentTypes')
            ->has('lowStockItemsList')
        );
    })->skip('Inertia page check disabled for API-first testing');

    it('requires authentication', function () {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('login'));
    });

    it('requires admin role', function () {
        $response = $this->actingAs($this->patientUser)->get(route('admin.dashboard'));

        $response->assertForbidden();
    });

    it('displays correct patient statistics', function () {
        // Create patients
        Patient::factory()->count(5)->create(['created_at' => now()]);
        Patient::factory()->count(3)->create(['created_at' => now()->subWeek()]);
        Patient::factory()->count(2)->create(['created_at' => now()->subMonth()]);

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->where('stats.total_patients', 10)
            ->where('stats.new_patients_this_month', 8)
            ->where('stats.new_patients_this_week', 8)
        );
    });

    it('displays correct appointment statistics', function () {
        $patient = Patient::factory()->create();
        $appointmentType = AppointmentType::factory()->create();

        // Create appointments with different statuses using unique time slots
        createAppointmentsWithUniqueTimeSlots(3, [
            'status' => 'pending',
            'patient_id' => $patient->id,
            'appointment_type_id' => $appointmentType->id,
        ]);

        createAppointmentsWithUniqueTimeSlots(5, [
            'status' => 'confirmed',
            'patient_id' => $patient->id,
            'appointment_type_id' => $appointmentType->id,
        ]);

        createAppointmentsWithUniqueTimeSlots(2, [
            'status' => 'completed',
            'patient_id' => $patient->id,
            'appointment_type_id' => $appointmentType->id,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->where('stats.total_appointments', 10)
            ->where('stats.pending_appointments', 3)
            ->where('stats.confirmed_appointments', 5)
            ->where('stats.completed_appointments', 2)
        );
    });

    it('displays correct revenue statistics', function () {
        $patient = Patient::factory()->create();

        // Create invoices with different amounts
        Invoice::factory()->create([
            'patient_id' => $patient->id,
            'total' => 100.00,
            'balance' => 0.00,
            'payment_status' => 'paid',
            'created_at' => now(),
        ]);

        Invoice::factory()->create([
            'patient_id' => $patient->id,
            'total' => 200.00,
            'balance' => 0.00,
            'payment_status' => 'paid',
            'created_at' => now(),
        ]);

        Invoice::factory()->create([
            'patient_id' => $patient->id,
            'total' => 150.00,
            'balance' => 150.00,
            'payment_status' => 'pending',
            'created_at' => now(),
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->where('stats.total_revenue', 450.00)
            ->where('stats.revenue_this_month', 450.00)
            ->where('stats.pending_payments', 150.00)
            ->where('stats.paid_invoices', 2)
        );
    });

    it('displays correct doctor statistics', function () {
        // Create verified doctors
        $verifiedDoctor1 = User::factory()->create(['email_verified_at' => now()]);
        Doctor::factory()->create(['user_id' => $verifiedDoctor1->id]);

        $verifiedDoctor2 = User::factory()->create(['email_verified_at' => now()]);
        Doctor::factory()->create(['user_id' => $verifiedDoctor2->id]);

        // Create unverified doctor
        $unverifiedDoctor = User::factory()->create(['email_verified_at' => null]);
        Doctor::factory()->create(['user_id' => $unverifiedDoctor->id]);

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->where('stats.total_doctors', 3)
            ->where('stats.active_doctors', 2)
        );
    });

    it('displays today appointments', function () {
        $patient = Patient::factory()->create();
        $appointmentType = AppointmentType::factory()->create();
        $timeSlot = TimeSlot::factory()->create();

        // Create today's appointments
        Appointment::factory()->count(3)->create([
            'patient_id' => $patient->id,
            'appointment_type_id' => $appointmentType->id,
            'time_slot_id' => $timeSlot->id,
            'appointment_date' => today(),
        ]);

        // Create tomorrow's appointments (should not be counted)
        Appointment::factory()->count(2)->create([
            'patient_id' => $patient->id,
            'appointment_type_id' => $appointmentType->id,
            'time_slot_id' => $timeSlot->id,
            'appointment_date' => today()->addDay(),
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->where('stats.today_appointments', 3)
            ->has('todayAppointments', 3)
        );
    });

    it('displays low stock inventory alerts', function () {
        // Create low stock items
        MedicalInventoryItem::factory()->create([
            'quantity' => 5,
            'minimum_stock' => 10,
        ]);

        MedicalInventoryItem::factory()->create([
            'quantity' => 2,
            'minimum_stock' => 5,
        ]);

        // Create item with adequate stock (should not be counted)
        MedicalInventoryItem::factory()->create([
            'quantity' => 50,
            'minimum_stock' => 10,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->where('stats.low_stock_items', 2)
            ->has('lowStockItemsList', 2)
        );
    });

    it('displays expired inventory items', function () {
        // Create expired items
        MedicalInventoryItem::factory()->create([
            'expiration_date' => now()->subDay(),
        ]);

        MedicalInventoryItem::factory()->create([
            'expiration_date' => now()->subWeek(),
        ]);

        // Create non-expired item (should not be counted)
        MedicalInventoryItem::factory()->create([
            'expiration_date' => now()->addMonth(),
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->where('stats.expired_items', 2)
        );
    });

    it('displays waiting room statistics', function () {
        $patient = Patient::factory()->create();
        $doctor = Doctor::factory()->create();
        $appointmentType = AppointmentType::factory()->create();
        $timeSlot = TimeSlot::factory()->create();

        $appointment1 = Appointment::factory()->create([
            'patient_id' => $patient->id,
            'appointment_type_id' => $appointmentType->id,
            'time_slot_id' => $timeSlot->id,
            'appointment_date' => today(),
            'status' => 'checked_in',
        ]);

        $appointment2 = Appointment::factory()->create([
            'patient_id' => $patient->id,
            'appointment_type_id' => $appointmentType->id,
            'time_slot_id' => $timeSlot->id,
            'appointment_date' => today(),
            'status' => 'in_consultation',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->where('stats.waiting_patients', 1)
            ->where('stats.in_consultation', 1)
        );
    });

    it('calculates attendance rate correctly', function () {
        $patient = Patient::factory()->create();
        $appointmentType = AppointmentType::factory()->create();
        $timeSlot = TimeSlot::factory()->create();

        // Create 10 appointments (8 completed, 2 confirmed) this month
        Appointment::factory()->count(8)->create([
            'patient_id' => $patient->id,
            'appointment_type_id' => $appointmentType->id,
            'time_slot_id' => $timeSlot->id,
            'status' => 'completed',
            'appointment_date' => now(),
        ]);

        Appointment::factory()->count(2)->create([
            'patient_id' => $patient->id,
            'appointment_type_id' => $appointmentType->id,
            'time_slot_id' => $timeSlot->id,
            'status' => 'confirmed',
            'appointment_date' => now(),
        ]);

        // Create cancelled appointments (should not affect attendance)
        Appointment::factory()->create([
            'patient_id' => $patient->id,
            'appointment_type_id' => $appointmentType->id,
            'time_slot_id' => $timeSlot->id,
            'status' => 'cancelled',
            'appointment_date' => now(),
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertSuccessful();
        // Attendance rate = 8 completed / 10 scheduled = 80%
        $response->assertInertia(fn ($page) => $page
            ->where('stats.attendance_rate', 80.0)
        );
    });

    it('calculates month-over-month trends correctly', function () {
        $patient = Patient::factory()->create();

        // Create patients last month
        Patient::factory()->count(10)->create([
            'created_at' => now()->subMonth(),
        ]);

        // Create patients this month (20 total)
        Patient::factory()->count(20)->create([
            'created_at' => now(),
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertSuccessful();
        // Trend = ((20 - 10) / 10) * 100 = 100% increase
        $response->assertInertia(fn ($page) => $page
            ->where('stats.patients_trend', 100.0)
        );
    });

    it('displays recent appointments', function () {
        $patient = Patient::factory()->create();
        $appointmentType = AppointmentType::factory()->create();
        $timeSlot = TimeSlot::factory()->create();

        // Create 15 appointments (should only show 10 most recent)
        Appointment::factory()->count(15)->create([
            'patient_id' => $patient->id,
            'appointment_type_id' => $appointmentType->id,
            'time_slot_id' => $timeSlot->id,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->has('recentAppointments', 10)
        );
    });

    it('displays recent patients', function () {
        // Create 10 patients
        Patient::factory()->count(10)->create();

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->has('recentPatients', 5)
        );
    });

    it('displays appointments by day for last 30 days', function () {
        $patient = Patient::factory()->create();
        $appointmentType = AppointmentType::factory()->create();
        $timeSlot = TimeSlot::factory()->create();

        // Create appointments over different days
        Appointment::factory()->count(5)->create([
            'patient_id' => $patient->id,
            'appointment_type_id' => $appointmentType->id,
            'time_slot_id' => $timeSlot->id,
            'appointment_date' => now(),
        ]);

        Appointment::factory()->count(3)->create([
            'patient_id' => $patient->id,
            'appointment_type_id' => $appointmentType->id,
            'time_slot_id' => $timeSlot->id,
            'appointment_date' => now()->subDays(5),
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->has('appointmentsByDay')
        );
    });

    it('displays revenue by month for last 12 months', function () {
        $patient = Patient::factory()->create();

        // Create invoices over different months
        Invoice::factory()->create([
            'patient_id' => $patient->id,
            'total' => 100.00,
            'created_at' => now(),
        ]);

        Invoice::factory()->create([
            'patient_id' => $patient->id,
            'total' => 200.00,
            'created_at' => now()->subMonths(3),
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->has('revenueByMonth')
        );
    });

    it('displays medical statistics', function () {
        $patient = Patient::factory()->create();

        // Create medical records
        MedicalRecord::factory()->count(5)->create([
            'patient_id' => $patient->id,
            'created_at' => now(),
        ]);

        MedicalRecord::factory()->count(3)->create([
            'patient_id' => $patient->id,
            'created_at' => now()->subMonth(),
        ]);

        // Create prescriptions
        Prescription::factory()->count(7)->create([
            'patient_id' => $patient->id,
            'status' => 'active',
            'created_at' => now(),
        ]);

        // Create medical certificates
        MedicalCertificate::factory()->count(4)->create([
            'patient_id' => $patient->id,
            'issue_date' => now(),
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->where('stats.total_medical_records', 8)
            ->where('stats.medical_records_this_month', 5)
            ->where('stats.total_prescriptions', 7)
            ->where('stats.prescriptions_this_month', 7)
            ->where('stats.active_prescriptions', 7)
            ->where('stats.total_certificates', 4)
            ->where('stats.certificates_this_month', 4)
        );
    });
});

describe('Dashboard Statistics API', function () {
    it('returns statistics via api endpoint', function () {
        // Create test data
        Patient::factory()->count(10)->create();
        Doctor::factory()->count(3)->create();

        $patient = Patient::factory()->create();
        $appointmentType = AppointmentType::factory()->create();
        $timeSlot = TimeSlot::factory()->create();

        Appointment::factory()->count(5)->create([
            'patient_id' => $patient->id,
            'appointment_type_id' => $appointmentType->id,
            'time_slot_id' => $timeSlot->id,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.statistics'));

        $response->assertSuccessful();
        $response->assertJson([
            'success' => true,
            'statistics' => [
                'total_patients' => 11,
                'total_appointments' => 5,
                'total_doctors' => 3,
            ],
        ]);
    });

    it('requires authentication for statistics endpoint', function () {
        $response = $this->get(route('admin.statistics'));

        $response->assertRedirect(route('login'));
    });

    it('requires admin role for statistics endpoint', function () {
        $response = $this->actingAs($this->patientUser)->get(route('admin.statistics'));

        $response->assertForbidden();
    });
});
