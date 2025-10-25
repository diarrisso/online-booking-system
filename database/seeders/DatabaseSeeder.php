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
        $this->command->info('🌱 Démarrage du seeding complet de la base de données...');
        $this->command->newLine();

        $this->call([
            // ========================================
            // PHASE 1: Base Models (No Dependencies)
            // ========================================
            RolesAndPermissionsSeeder::class,
            SpecializationSeeder::class,
            InsuranceSeeder::class,
            AppointmentTypeSeeder::class,
            SupplierSeeder::class,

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
            DoctorAvailabilitySeeder::class,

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
            MedicalRecordSeeder::class,
            ConsultationSeeder::class,
            TreatmentSeeder::class,
            PrescriptionTemplateSeeder::class,
            PrescriptionSeeder::class,
            MedicalCertificateSeeder::class,

            // ========================================
            // PHASE 9: Financial (depends on Appointments, Patients)
            // ========================================
            InvoiceSeeder::class,
            PaymentSeeder::class,
            RecurringInvoiceSeeder::class,

            // ========================================
            // PHASE 10: Documents & Consents (depends on Patients)
            // ========================================
            PatientDocumentsSeeder::class,  // Comprehensive seeder with 50+ documents
            PatientConsentsSeeder::class,   // Comprehensive seeder with 30+ consents

            // ========================================
            // PHASE 11: Inventory (depends on Suppliers)
            // ========================================
            MedicalInventorySeeder::class,

            // ========================================
            // PHASE 12: Security/Audit (depends on Users, Patients)
            // ========================================
            AccessLogSeeder::class,

            // ========================================
            // PHASE 13: Data Retention & GDPR
            // ========================================
            DataRetentionPoliciesSeeder::class,  // Comprehensive seeder with 15+ policies

            // ========================================
            // PHASE 14: Complete Scenarios (⚠️ Ces seeders créent des parcours complets)
            // NOTE: Décommenter si vous voulez des scénarios de bout en bout
            // ========================================
            // CompletePatientJourneySeeder::class,
            // EmergencyScenarioSeeder::class,
            // GdprComplianceScenarioSeeder::class,
        ]);

        $this->command->newLine();
        $this->command->info('✅ Seeding terminé avec succès!');
        $this->command->info('📊 Base de données remplie avec tous les scénarios du cabinet médical');
    }
}
