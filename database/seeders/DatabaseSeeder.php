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
            // ========================================
            // PHASE 1: Base Models (No Dependencies)
            // ========================================
            RolesAndPermissionsSeeder::class,
            SpecializationSeeder::class,
            InsuranceSeeder::class,
            AppointmentTypeSeeder::class,
            SupplierSeeder::class,
            // DataRetentionPolicySeeder::class, // Skip for now - factory incomplete

            // ========================================
            // PHASE 2: Users
            // ========================================
            AdminUserSeeder::class,
            UserSeeder::class,

            // ========================================
            // PHASE 3: Doctors & Patients (depends on Users)
            // ========================================
            DoctorSeeder::class,
            PatientSeeder::class,

            // ========================================
            // PHASE 4: Relationships
            // ========================================
            PatientInsuranceSeeder::class,
            DoctorPatientSeeder::class,
            FamilyPatientSeeder::class,

            // ========================================
            // PHASE 5: Scheduling (depends on Doctors)
            // ========================================
            TimeSlotSeeder::class,

            // ========================================
            // PHASE 6: Appointments (depends on Patients, Doctors, TimeSlots)
            // ========================================
            AppointmentSeeder::class,
            InsuranceAppointmentTypeSeeder::class,
            WaitingRoomSeeder::class,

            // ========================================
            // PHASE 7: Communication (depends on Users, Patients, Appointments)
            // ========================================
            MessageSeeder::class,
            VideoConferenceSeeder::class,

            // ========================================
            // PHASE 8: Medical Records (depends on Patients, Doctors, Appointments)
            // ========================================
            // MedicalRecordSeeder::class, // Temporarily disabled - factory issues
            TreatmentSeeder::class,
            // PrescriptionTemplateSeeder::class, // Temporarily disabled - factory issues
            // PrescriptionSeeder::class, // Temporarily disabled - factory issues
            // MedicalCertificateSeeder::class, // Temporarily disabled - factory issues

            // ========================================
            // PHASE 9: Financial (depends on Appointments, Patients)
            // ========================================
            // InvoiceSeeder::class, // Temporarily disabled - factory issues
            // PaymentSeeder::class, // Temporarily disabled - factory issues

            // ========================================
            // PHASE 10: Documents & Consents (depends on Patients)
            // ========================================
            // PatientDocumentSeeder::class, // Temporarily disabled - factory issues
            // PatientConsentSeeder::class, // Temporarily disabled - factory issues

            // ========================================
            // PHASE 11: Inventory (depends on Suppliers)
            // ========================================
            // MedicalInventorySeeder::class, // Temporarily disabled - factory issues

            // ========================================
            // PHASE 12: Security/Audit (depends on Users, Patients)
            // ========================================
            // AccessLogSeeder::class, // Temporarily disabled - factory issues

            // ========================================
            // PHASE 13: Data Retention (Optional - GDPR)
            // ========================================
            // DataRetentionPolicySeeder::class, // Temporarily disabled - factory issues
        ]);
    }
}
