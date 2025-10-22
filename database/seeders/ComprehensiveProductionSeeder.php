<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Seeder complet pour tous les scénarios du système médical
 *
 * Ce seeder orchestre tous les scenarios possibles:
 * - Gestion de cabinet médical complète
 * - Workflow patient: inscription → RDV → consultation → prescription → facture → paiement
 * - Workflow docteur: disponibilités → consultations → dossiers médicaux → prescriptions
 * - Workflow admin: gestion utilisateurs → statistiques → GDPR → audit
 * - Scénarios edge cases: annulations, absences, urgences, etc.
 *
 * Usage:
 * php artisan migrate:fresh --seed --seeder=ComprehensiveProductionSeeder
 */
class ComprehensiveProductionSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🚀 Démarrage du seeder complet de production...');

        // ========================================
        // PHASE 1: Fondations (Aucune dépendance)
        // ========================================
        $this->command->info('📦 Phase 1: Création des données de base...');
        $this->call([
            RolesAndPermissionsSeeder::class,
            SpecializationSeeder::class,
            InsuranceSeeder::class,
            AppointmentTypeSeeder::class,
            SupplierSeeder::class,
        ]);

        // ========================================
        // PHASE 2: Utilisateurs et Authentification
        // ========================================
        $this->command->info('👥 Phase 2: Création des utilisateurs...');
        $this->call([
            AdminUserSeeder::class,
            UserSeeder::class,
        ]);

        // ========================================
        // PHASE 3: Acteurs Médicaux (Doctors & Patients)
        // ========================================
        $this->command->info('🏥 Phase 3: Création des docteurs et patients...');
        $this->call([
            DoctorSeeder::class,
            PatientSeeder::class,
        ]);

        // ========================================
        // PHASE 4: Relations & Liens
        // ========================================
        $this->command->info('🔗 Phase 4: Création des relations...');
        $this->call([
            PatientInsuranceSeeder::class,
            DoctorPatientSeeder::class,
            FamilyPatientSeeder::class,
        ]);

        // ========================================
        // PHASE 5: Planning & Disponibilités
        // ========================================
        $this->command->info('📅 Phase 5: Configuration des plannings...');
        $this->call([
            TimeSlotSeeder::class,
            DoctorAvailabilitySeeder::class,
        ]);

        // ========================================
        // PHASE 6: Rendez-vous & Salle d'Attente
        // ========================================
        $this->command->info('📝 Phase 6: Création des rendez-vous...');
        $this->call([
            AppointmentSeeder::class,
            InsuranceAppointmentTypeSeeder::class,
            RecurringAppointmentSeeder::class,
            WaitingRoomSeeder::class,
        ]);

        // ========================================
        // PHASE 7: Communication
        // ========================================
        $this->command->info('💬 Phase 7: Configuration des communications...');
        $this->call([
            MessageSeeder::class,
            InternalMessageSeeder::class,
            VideoConferenceSeeder::class,
        ]);

        // ========================================
        // PHASE 8: Dossiers Médicaux
        // ========================================
        $this->command->info('🩺 Phase 8: Création des dossiers médicaux...');
        $this->call([
            MedicalRecordSeeder::class,
            ConsultationSeeder::class,
            VitalSignTrackingSeeder::class,
            FamilyHistorySeeder::class,
            VaccinationSeeder::class,
            GrowthChartSeeder::class,
        ]);

        // ========================================
        // PHASE 9: Traitements & Prescriptions
        // ========================================
        $this->command->info('💊 Phase 9: Création des prescriptions et traitements...');
        $this->call([
            TreatmentSeeder::class,
            PrescriptionTemplateSeeder::class,
            PrescriptionSeeder::class,
            MedicalCertificateSeeder::class,
        ]);

        // ========================================
        // PHASE 10: Examens & Documents Médicaux
        // ========================================
        $this->command->info('🔬 Phase 10: Création des examens et documents...');
        $this->call([
            LabTestSeeder::class,
            MedicalDocumentSeeder::class,
            PatientDocumentSeeder::class,
        ]);

        // ========================================
        // PHASE 11: Facturation & Paiements
        // ========================================
        $this->command->info('💰 Phase 11: Configuration de la facturation...');
        $this->call([
            InvoiceSeeder::class,
            PaymentSeeder::class,
            RecurringInvoiceSeeder::class,
        ]);

        // ========================================
        // PHASE 12: Inventaire Médical
        // ========================================
        $this->command->info('📦 Phase 12: Gestion de l\'inventaire...');
        $this->call([
            MedicalInventorySeeder::class,
            MedicalInventoryItemSeeder::class,
            InventoryTransactionSeeder::class,
            InventoryMovementSeeder::class,
        ]);

        // ========================================
        // PHASE 13: GDPR & Consentements
        // ========================================
        $this->command->info('🔒 Phase 13: Configuration GDPR et consentements...');
        $this->call([
            PatientConsentSeeder::class,
            DataRetentionPolicySeeder::class,
            AccessLogSeeder::class,
        ]);

        // ========================================
        // PHASE 14: Préférences & Notifications
        // ========================================
        $this->command->info('🔔 Phase 14: Configuration des préférences utilisateurs...');
        $this->call([
            UserNotificationPreferenceSeeder::class,
        ]);

        // ========================================
        // PHASE 15: Scenarios Complets
        // ========================================
        $this->command->info('🎬 Phase 15: Création de scénarios complets...');
        $this->call([
            CompletePatientJourneySeeder::class,
            EmergencyScenarioSeeder::class,
            GdprComplianceScenarioSeeder::class,
        ]);

        $this->command->info('✅ Seeder complet terminé avec succès!');
        $this->command->info('📊 Base de données remplie avec tous les scénarios possibles');
    }
}
