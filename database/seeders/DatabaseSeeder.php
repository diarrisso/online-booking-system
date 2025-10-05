<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // Base models (no dependencies)
            UserSeeder::class,
            InsuranceSeeder::class,
            SupplierSeeder::class,
            DataRetentionPolicySeeder::class,

            // User-dependent models
            DoctorSeeder::class,
            PatientSeeder::class,

            // Relationship tables
            PatientInsuranceSeeder::class,
            DoctorPatientSeeder::class,
            FamilyPatientSeeder::class,

            // Appointment related
            AppointmentTypeSeeder::class,
            TimeSlotSeeder::class,
            AppointmentSeeder::class,
            InsuranceAppointmentTypeSeeder::class,

            // Medical data (depends on Patient, Doctor, Appointment)
            MedicalRecordSeeder::class,
            TreatmentSeeder::class,
            PrescriptionTemplateSeeder::class,
            PrescriptionSeeder::class,
            MedicalCertificateSeeder::class,

            // Financial (depends on Appointment)
            InvoiceSeeder::class,
            PaymentSeeder::class,

            // Documents and consents
            PatientDocumentSeeder::class,
            PatientConsentSeeder::class,

            // Inventory (depends on Supplier)
            MedicalInventorySeeder::class,

            // Operational (depends on Appointment)
            WaitingRoomSeeder::class,

            // Security/Audit (depends on User, Patient)
            AccessLogSeeder::class,
        ]);
    }
}
