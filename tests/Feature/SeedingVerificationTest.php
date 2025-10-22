<?php

namespace Tests\Feature;

use App\Models\AccessLog;
use App\Models\Appointment;
use App\Models\AppointmentType;
use App\Models\Consultation;
use App\Models\DataRetentionPolicy;
use App\Models\Doctor;
use App\Models\Insurance;
use App\Models\Invoice;
use App\Models\MedicalCertificate;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\PatientConsent;
use App\Models\PatientDocument;
use App\Models\Payment;
use App\Models\Prescription;
use App\Models\RecurringInvoice;
use App\Models\Supplier;
use App\Models\TimeSlot;
use App\Models\User;
use App\Models\WaitingRoom;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Test de vérification que le seeding fonctionne correctement
 *
 * Ce test vérifie que toutes les données nécessaires sont créées
 * par les seeders pour que les pages admin fonctionnent.
 */
class SeedingVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed la base de données
        $this->seed();
    }

    /** @test */
    public function it_seeds_basic_data_successfully(): void
    {
        // Vérifier que les données de base sont créées
        $this->assertDatabaseCount('users', '>=', 10);
        $this->assertDatabaseCount('roles', 4);
        $this->assertDatabaseCount('permissions', '>=', 20);
    }

    /** @test */
    public function it_seeds_admin_user(): void
    {
        $admin = User::where('email', 'admin@cabinet.com')->first();

        $this->assertNotNull($admin);
        $this->assertEquals('admin', $admin->role);
        $this->assertTrue($admin->is_admin);
    }

    /** @test */
    public function it_seeds_doctors_with_specializations(): void
    {
        $this->assertGreaterThan(5, Doctor::count());

        $doctor = Doctor::with('specialization')->first();
        $this->assertNotNull($doctor);
        $this->assertNotNull($doctor->specialization);
    }

    /** @test */
    public function it_seeds_patients_with_insurances(): void
    {
        $this->assertGreaterThan(20, Patient::count());

        $patient = Patient::with('primaryInsurance')->first();
        $this->assertNotNull($patient);
        $this->assertNotNull($patient->primaryInsurance);
    }

    /** @test */
    public function it_seeds_appointments_with_relationships(): void
    {
        $this->assertGreaterThan(50, Appointment::count());

        $appointment = Appointment::with(['patient', 'timeSlot.doctor', 'appointmentType'])
            ->first();

        $this->assertNotNull($appointment);
        $this->assertNotNull($appointment->patient);
        $this->assertNotNull($appointment->timeSlot);
        $this->assertNotNull($appointment->appointmentType);
    }

    /** @test */
    public function it_seeds_consultations(): void
    {
        $this->assertGreaterThan(20, Consultation::count());

        $consultation = Consultation::with(['patient', 'doctor', 'appointment'])
            ->first();

        $this->assertNotNull($consultation);
        $this->assertNotNull($consultation->diagnosis);
        $this->assertNotEmpty($consultation->vital_signs);
    }

    /** @test */
    public function it_seeds_medical_records(): void
    {
        $this->assertGreaterThan(20, MedicalRecord::count());

        $record = MedicalRecord::with(['patient', 'doctor'])->first();

        $this->assertNotNull($record);
        $this->assertNotNull($record->patient);
        $this->assertNotNull($record->doctor);
    }

    /** @test */
    public function it_seeds_prescriptions(): void
    {
        $this->assertGreaterThan(30, Prescription::count());

        $prescription = Prescription::with(['patient', 'doctor'])->first();

        $this->assertNotNull($prescription);
        $this->assertNotEmpty($prescription->medications);
        $this->assertNotNull($prescription->prescription_number);
    }

    /** @test */
    public function it_seeds_medical_certificates(): void
    {
        $this->assertGreaterThan(10, MedicalCertificate::count());

        $certificate = MedicalCertificate::with(['patient', 'doctor'])->first();

        $this->assertNotNull($certificate);
        $this->assertNotNull($certificate->certificate_number);
        $this->assertNotNull($certificate->verification_code);
    }

    /** @test */
    public function it_seeds_invoices_with_payments(): void
    {
        $this->assertGreaterThan(30, Invoice::count());
        $this->assertGreaterThan(20, Payment::count());

        $invoice = Invoice::with(['patient', 'payments'])->first();

        $this->assertNotNull($invoice);
        $this->assertNotNull($invoice->invoice_number);
        $this->assertNotNull($invoice->total);
    }

    /** @test */
    public function it_seeds_recurring_invoices(): void
    {
        $this->assertGreaterThan(10, RecurringInvoice::count());

        $recurringInvoice = RecurringInvoice::with(['patient', 'doctor', 'generatedInvoices'])->first();

        $this->assertNotNull($recurringInvoice);
        $this->assertNotNull($recurringInvoice->recurring_number);
        $this->assertNotNull($recurringInvoice->frequency);
        $this->assertNotNull($recurringInvoice->status);
    }

    /** @test */
    public function it_seeds_recurring_invoices_with_different_statuses(): void
    {
        // Vérifier qu'il y a des factures avec différents statuts
        $this->assertGreaterThan(0, RecurringInvoice::where('status', 'active')->count());

        // Vérifier qu'il y a au moins une facture en pause, complétée ou annulée
        $nonActiveCount = RecurringInvoice::whereIn('status', ['paused', 'completed', 'cancelled'])->count();
        $this->assertGreaterThan(0, $nonActiveCount);
    }

    /** @test */
    public function it_generates_historical_invoices_from_recurring(): void
    {
        // Vérifier qu'il y a des factures générées à partir de factures récurrentes
        $recurringInvoice = RecurringInvoice::where('status', 'active')
            ->where('generated_count', '>', 0)
            ->first();

        $this->assertNotNull($recurringInvoice);
        $this->assertGreaterThan(0, $recurringInvoice->generated_count);
        $this->assertNotNull($recurringInvoice->last_generated_at);

        // Vérifier que les factures générées existent
        $generatedInvoices = $recurringInvoice->generatedInvoices;
        $this->assertGreaterThan(0, $generatedInvoices->count());
    }

    /** @test */
    public function it_seeds_patient_documents(): void
    {
        $this->assertGreaterThan(10, PatientDocument::count());

        $document = PatientDocument::with('patient')->first();

        $this->assertNotNull($document);
        $this->assertNotNull($document->file_path);
    }

    /** @test */
    public function it_seeds_gdpr_compliance_data(): void
    {
        // Patient Consents
        $this->assertGreaterThan(50, PatientConsent::count());

        // Access Logs
        $this->assertGreaterThan(50, AccessLog::count());

        // Data Retention Policies
        $this->assertGreaterThan(3, DataRetentionPolicy::count());

        $consent = PatientConsent::first();
        $this->assertNotNull($consent->consent_type);
        $this->assertNotNull($consent->status);
        $this->assertTrue($consent->gdpr_compliant);
    }

    /** @test */
    public function it_seeds_waiting_room_data(): void
    {
        $this->assertGreaterThan(5, WaitingRoom::count());

        $waitingRoom = WaitingRoom::with(['patient', 'doctor', 'appointment'])->first();

        $this->assertNotNull($waitingRoom);
        $this->assertNotNull($waitingRoom->status);
    }

    /** @test */
    public function it_seeds_time_slots(): void
    {
        $this->assertGreaterThan(100, TimeSlot::count());

        $timeSlot = TimeSlot::with('doctor')->first();

        $this->assertNotNull($timeSlot);
        $this->assertNotNull($timeSlot->doctor);
    }

    /** @test */
    public function it_seeds_insurances_and_appointment_types(): void
    {
        $this->assertGreaterThan(5, Insurance::count());
        $this->assertGreaterThan(5, AppointmentType::count());
    }

    /** @test */
    public function it_seeds_suppliers(): void
    {
        $this->assertGreaterThan(3, Supplier::count());

        $supplier = Supplier::first();

        $this->assertNotNull($supplier);
        $this->assertNotNull($supplier->name);
    }

    /** @test */
    public function dashboard_can_load_with_seeded_data(): void
    {
        $admin = User::where('email', 'admin@cabinet.com')->first();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Dashboard')
        );
    }

    /** @test */
    public function appointments_index_can_load_with_seeded_data(): void
    {
        $admin = User::where('email', 'admin@cabinet.com')->first();

        $response = $this->actingAs($admin)->get(route('admin.appointments.index'));

        $response->assertSuccessful();
    }

    /** @test */
    public function patients_index_can_load_with_seeded_data(): void
    {
        $admin = User::where('email', 'admin@cabinet.com')->first();

        $response = $this->actingAs($admin)->get(route('admin.patients.index'));

        $response->assertSuccessful();
    }

    /** @test */
    public function doctors_index_can_load_with_seeded_data(): void
    {
        $admin = User::where('email', 'admin@cabinet.com')->first();

        $response = $this->actingAs($admin)->get(route('admin.doctors.index'));

        $response->assertSuccessful();
    }

    /** @test */
    public function invoices_index_can_load_with_seeded_data(): void
    {
        $admin = User::where('email', 'admin@cabinet.com')->first();

        $response = $this->actingAs($admin)->get(route('admin.invoices.index'));

        $response->assertSuccessful();
    }
}
