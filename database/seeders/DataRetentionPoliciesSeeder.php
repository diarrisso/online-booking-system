<?php

namespace Database\Seeders;

use App\Models\DataRetentionPolicy;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

/**
 * Comprehensive Data Retention Policies Seeder
 * Creates 15+ retention policies for different data types with GDPR compliance
 */
class DataRetentionPoliciesSeeder extends Seeder
{
    private $faker;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->faker = Faker::create('fr_FR');

        $this->command->info('📜 Starting DataRetentionPoliciesSeeder...');

        $users = User::all();

        if ($users->isEmpty()) {
            $this->command->warn('⚠️  No users found. Creating policies without approval.');
        }

        $policyCount = 0;
        $activeCount = 0;
        $autoDeleteCount = 0;

        // Define comprehensive retention policies for medical practice
        $policies = [
            // Medical Records - 10 years (legal requirement)
            [
                'data_type' => 'medical_records',
                'name' => 'Dossiers médicaux - Conservation standard',
                'description' => 'Conservation des dossiers médicaux selon les exigences légales françaises. Durée minimale de 10 ans après la dernière consultation.',
                'retention_period_months' => 120, // 10 years
                'legal_basis' => 'legal_obligation',
                'legal_reference' => 'Dossiers patients conservés 10 ans minimum selon CSP',
                'expiry_action' => 'archive',
                'applies_to_minors' => true,
                'applies_to_deceased' => true,
                'deceased_retention_extension_months' => 120, // 10 more years
                'exceptions' => 'Dossiers avec contentieux juridique conservés indéfiniment',
                'legal_hold_override' => true,
                'auto_delete_enabled' => false,
                'auto_anonymize_enabled' => false,
                'warning_days_before_expiry' => 90,
                'notify_patient' => false,
                'notify_admin' => true,
                'archive_location' => 'archives/medical-records',
                'archive_format' => 'encrypted_files',
                'gdpr_compliant' => true,
                'gdpr_notes' => 'Art. 9.2.h RGPD - Données de santé pour soins médicaux',
                'requires_dpo_approval' => true,
                'is_active' => true,
                'effective_from' => now()->subYears(2),
            ],

            // Prescriptions - 3 years
            [
                'data_type' => 'prescriptions',
                'name' => 'Ordonnances médicales',
                'description' => 'Conservation des ordonnances et prescriptions médicales.',
                'retention_period_months' => 36, // 3 years
                'legal_basis' => 'legal_obligation',
                'legal_reference' => 'Ordonnances conservées 3 ans minimum',
                'expiry_action' => 'archive',
                'applies_to_minors' => true,
                'applies_to_deceased' => true,
                'deceased_retention_extension_months' => 24,
                'auto_delete_enabled' => false,
                'auto_anonymize_enabled' => false,
                'warning_days_before_expiry' => 60,
                'notify_patient' => false,
                'notify_admin' => true,
                'archive_location' => 'archives/prescriptions',
                'archive_format' => 'encrypted_files',
                'gdpr_compliant' => true,
                'gdpr_notes' => 'Conservation pour traçabilité médicale',
                'requires_dpo_approval' => false,
                'is_active' => true,
                'effective_from' => now()->subYear(),
            ],

            // Lab Results - 5 years
            [
                'data_type' => 'lab_results',
                'name' => 'Résultats d\'analyses et examens',
                'description' => 'Résultats de laboratoire, imagerie médicale, et autres examens diagnostiques.',
                'retention_period_months' => 60, // 5 years
                'legal_basis' => 'legal_obligation',
                'legal_reference' => 'Examens médicaux conservés 5 ans',
                'expiry_action' => 'archive',
                'applies_to_minors' => true,
                'applies_to_deceased' => true,
                'deceased_retention_extension_months' => 60,
                'auto_delete_enabled' => false,
                'auto_anonymize_enabled' => false,
                'warning_days_before_expiry' => 90,
                'notify_patient' => false,
                'notify_admin' => true,
                'archive_location' => 'archives/lab-results',
                'archive_format' => 'encrypted_files',
                'gdpr_compliant' => true,
                'requires_dpo_approval' => false,
                'is_active' => true,
                'effective_from' => now()->subYear(),
            ],

            // Images - 7 years
            [
                'data_type' => 'images',
                'name' => 'Imagerie médicale',
                'description' => 'IRM, scanners, radiographies et autres imageries médicales.',
                'retention_period_months' => 84, // 7 years
                'legal_basis' => 'legal_obligation',
                'legal_reference' => 'Imagerie médicale conservée 7 ans selon bonnes pratiques',
                'expiry_action' => 'archive',
                'applies_to_minors' => true,
                'applies_to_deceased' => true,
                'deceased_retention_extension_months' => 84,
                'auto_delete_enabled' => false,
                'auto_anonymize_enabled' => false,
                'warning_days_before_expiry' => 120,
                'notify_patient' => false,
                'notify_admin' => true,
                'archive_location' => 'archives/imaging',
                'archive_format' => 'encrypted_files',
                'gdpr_compliant' => true,
                'requires_dpo_approval' => true,
                'is_active' => true,
                'effective_from' => now()->subMonths(6),
            ],

            // Invoices - 10 years (accounting requirement)
            [
                'data_type' => 'invoices',
                'name' => 'Factures et documents comptables',
                'description' => 'Conservation des factures conformément aux obligations comptables et fiscales.',
                'retention_period_months' => 120, // 10 years
                'legal_basis' => 'legal_obligation',
                'legal_reference' => 'Documents comptables conservés 10 ans',
                'expiry_action' => 'archive',
                'applies_to_minors' => true,
                'applies_to_deceased' => true,
                'deceased_retention_extension_months' => 0,
                'auto_delete_enabled' => false,
                'auto_anonymize_enabled' => true,
                'warning_days_before_expiry' => 90,
                'notify_patient' => false,
                'notify_admin' => true,
                'archive_location' => 'archives/invoices',
                'archive_format' => 'encrypted_files',
                'gdpr_compliant' => true,
                'gdpr_notes' => 'Art. 6.1.c RGPD - Obligation légale comptable',
                'requires_dpo_approval' => false,
                'is_active' => true,
                'effective_from' => now()->subYears(3),
            ],

            // Consent Forms - 3 years after revocation
            [
                'data_type' => 'consent_forms',
                'name' => 'Consentements patients',
                'description' => 'Conservation des consentements et autorisations RGPD.',
                'retention_period_months' => 36, // 3 years
                'legal_basis' => 'legal_obligation',
                'legal_reference' => 'Preuve du consentement conservée selon RGPD',
                'expiry_action' => 'archive',
                'applies_to_minors' => true,
                'applies_to_deceased' => false,
                'auto_delete_enabled' => false,
                'auto_anonymize_enabled' => false,
                'warning_days_before_expiry' => 60,
                'notify_patient' => true,
                'notify_admin' => true,
                'archive_location' => 'archives/consents',
                'archive_format' => 'encrypted_files',
                'gdpr_compliant' => true,
                'gdpr_notes' => 'Traçabilité des consentements pour responsabilité',
                'requires_dpo_approval' => true,
                'is_active' => true,
                'effective_from' => now()->subYear(),
            ],

            // Appointments - 2 years
            [
                'data_type' => 'appointments',
                'name' => 'Rendez-vous et plannings',
                'description' => 'Historique des rendez-vous, annulations et modifications.',
                'retention_period_months' => 24, // 2 years
                'legal_basis' => 'legitimate_interest',
                'legal_reference' => 'Conservation pour traçabilité et statistiques',
                'expiry_action' => 'anonymize',
                'applies_to_minors' => true,
                'applies_to_deceased' => true,
                'deceased_retention_extension_months' => 12,
                'auto_delete_enabled' => false,
                'auto_anonymize_enabled' => true,
                'warning_days_before_expiry' => 30,
                'notify_patient' => false,
                'notify_admin' => false,
                'gdpr_compliant' => true,
                'gdpr_notes' => 'Anonymisation pour statistiques après 2 ans',
                'requires_dpo_approval' => false,
                'is_active' => true,
                'effective_from' => now()->subMonths(18),
            ],

            // Communications - 1 year
            [
                'data_type' => 'communications',
                'name' => 'Messages et communications',
                'description' => 'Emails, SMS, messages internes entre patients et praticiens.',
                'retention_period_months' => 12, // 1 year
                'legal_basis' => 'legitimate_interest',
                'legal_reference' => 'Conservation limitée pour suivi médical',
                'expiry_action' => 'delete',
                'applies_to_minors' => true,
                'applies_to_deceased' => false,
                'auto_delete_enabled' => true,
                'auto_anonymize_enabled' => false,
                'warning_days_before_expiry' => 30,
                'notify_patient' => false,
                'notify_admin' => true,
                'gdpr_compliant' => true,
                'gdpr_notes' => 'Minimisation des données - suppression après 1 an',
                'requires_dpo_approval' => false,
                'is_active' => true,
                'effective_from' => now()->subMonths(6),
            ],

            // Access Logs - 3 years
            [
                'data_type' => 'access_logs',
                'name' => 'Journaux d\'audit et accès',
                'description' => 'Logs d\'accès aux dossiers patients, modifications, connexions.',
                'retention_period_months' => 36, // 3 years
                'legal_basis' => 'legal_obligation',
                'legal_reference' => 'Mesures de sécurité et traçabilité',
                'expiry_action' => 'archive',
                'applies_to_minors' => true,
                'applies_to_deceased' => true,
                'deceased_retention_extension_months' => 0,
                'auto_delete_enabled' => false,
                'auto_anonymize_enabled' => false,
                'warning_days_before_expiry' => 90,
                'notify_patient' => false,
                'notify_admin' => true,
                'archive_location' => 'archives/audit-logs',
                'archive_format' => 'encrypted_database',
                'gdpr_compliant' => true,
                'gdpr_notes' => 'Sécurité et intégrité des données de santé',
                'requires_dpo_approval' => true,
                'is_active' => true,
                'effective_from' => now()->subYears(2),
            ],

            // Backups - 1 month
            [
                'data_type' => 'custom',
                'custom_data_type' => 'backups',
                'name' => 'Sauvegardes système',
                'description' => 'Sauvegardes complètes de la base de données.',
                'retention_period_months' => 1,
                'legal_basis' => 'legitimate_interest',
                'legal_reference' => 'Continuité d\'activité et récupération',
                'expiry_action' => 'delete',
                'applies_to_minors' => true,
                'applies_to_deceased' => true,
                'deceased_retention_extension_months' => 0,
                'auto_delete_enabled' => true,
                'auto_anonymize_enabled' => false,
                'warning_days_before_expiry' => 7,
                'notify_patient' => false,
                'notify_admin' => true,
                'archive_location' => 'backups/',
                'archive_format' => 'encrypted_database',
                'gdpr_compliant' => true,
                'requires_dpo_approval' => false,
                'is_active' => true,
                'effective_from' => now()->subMonths(12),
            ],

            // Marketing Data - 3 years or until consent withdrawn
            [
                'data_type' => 'custom',
                'custom_data_type' => 'marketing_data',
                'name' => 'Données marketing et prospection',
                'description' => 'Données collectées avec consentement pour communications marketing.',
                'retention_period_months' => 36, // 3 years
                'legal_basis' => 'consent',
                'legal_reference' => 'Durée de consentement marketing',
                'expiry_action' => 'delete',
                'applies_to_minors' => false,
                'applies_to_deceased' => false,
                'auto_delete_enabled' => true,
                'auto_anonymize_enabled' => false,
                'warning_days_before_expiry' => 60,
                'notify_patient' => true,
                'notify_admin' => false,
                'gdpr_compliant' => true,
                'gdpr_notes' => 'Suppression automatique après 3 ans ou retrait consentement',
                'requires_dpo_approval' => true,
                'is_active' => true,
                'effective_from' => now()->subMonths(8),
            ],

            // Videoconference Recordings - 30 days
            [
                'data_type' => 'custom',
                'custom_data_type' => 'videoconference_recordings',
                'name' => 'Enregistrements téléconsultations',
                'description' => 'Enregistrements vidéo des téléconsultations (si autorisés).',
                'retention_period_months' => 1,
                'legal_basis' => 'consent',
                'legal_reference' => 'Conservation limitée pour qualité soins',
                'expiry_action' => 'delete',
                'applies_to_minors' => true,
                'applies_to_deceased' => false,
                'exceptions' => 'Conservation prolongée sur demande patient ou pour litige',
                'auto_delete_enabled' => true,
                'auto_anonymize_enabled' => false,
                'warning_days_before_expiry' => 7,
                'notify_patient' => true,
                'notify_admin' => true,
                'gdpr_compliant' => true,
                'gdpr_notes' => 'Minimisation - suppression rapide après téléconsultation',
                'requires_dpo_approval' => true,
                'is_active' => true,
                'effective_from' => now()->subMonths(3),
            ],

            // Temporary Documents - 6 months
            [
                'data_type' => 'documents',
                'name' => 'Documents temporaires',
                'description' => 'Certificats médicaux temporaires, documents d\'urgence.',
                'retention_period_months' => 6,
                'legal_basis' => 'legitimate_interest',
                'legal_reference' => 'Conservation courte pour documents non critiques',
                'expiry_action' => 'delete',
                'applies_to_minors' => true,
                'applies_to_deceased' => false,
                'auto_delete_enabled' => true,
                'auto_anonymize_enabled' => false,
                'warning_days_before_expiry' => 30,
                'notify_patient' => false,
                'notify_admin' => false,
                'gdpr_compliant' => true,
                'requires_dpo_approval' => false,
                'is_active' => true,
                'effective_from' => now()->subMonths(4),
            ],

            // Inactive Policies for Testing

            // Inactive policy (replaced by newer version)
            [
                'data_type' => 'appointments',
                'name' => 'Rendez-vous - Ancienne politique',
                'description' => 'Ancienne politique de rétention des rendez-vous (remplacée).',
                'retention_period_months' => 12,
                'legal_basis' => 'legitimate_interest',
                'expiry_action' => 'delete',
                'applies_to_minors' => true,
                'applies_to_deceased' => true,
                'auto_delete_enabled' => true,
                'auto_anonymize_enabled' => false,
                'gdpr_compliant' => true,
                'requires_dpo_approval' => false,
                'is_active' => false,
                'effective_from' => now()->subYears(3),
                'effective_until' => now()->subMonths(18),
            ],

            // Pending DPO Approval
            [
                'data_type' => 'custom',
                'custom_data_type' => 'genetic_data',
                'name' => 'Données génétiques - EN ATTENTE APPROBATION',
                'description' => 'Politique pour données génétiques sensibles. En attente validation DPO.',
                'retention_period_months' => 240, // 20 years
                'legal_basis' => 'legal_obligation',
                'legal_reference' => 'Données génétiques - catégorie spéciale',
                'expiry_action' => 'review',
                'applies_to_minors' => true,
                'applies_to_deceased' => true,
                'deceased_retention_extension_months' => 120,
                'exceptions' => 'Suppression impossible sans revue médicale',
                'legal_hold_override' => true,
                'auto_delete_enabled' => false,
                'auto_anonymize_enabled' => false,
                'warning_days_before_expiry' => 180,
                'notify_patient' => true,
                'notify_admin' => true,
                'archive_location' => 'archives/genetic-data',
                'archive_format' => 'encrypted_files',
                'gdpr_compliant' => true,
                'gdpr_notes' => 'Catégorie spéciale Art. 9 RGPD - haute sensibilité',
                'requires_dpo_approval' => true,
                'approved_by' => null,
                'approved_at' => null,
                'is_active' => false,
                'effective_from' => null,
            ],
        ];

        // Create all policies
        foreach ($policies as $policyData) {
            // Get a random admin user for created_by
            $adminUsers = $users->where('role', 'admin');
            if ($adminUsers->isNotEmpty()) {
                $createdBy = $adminUsers->random();
                $policyData['created_by'] = $createdBy->id;
            } else {
                // Fallback to any user
                $createdBy = $users->random();
                $policyData['created_by'] = $createdBy?->id;
            }

            // If requires approval and is active, add approver
            if (
                $policyData['requires_dpo_approval'] &&
                $policyData['is_active'] &&
                ! isset($policyData['approved_by'])
            ) {
                if ($adminUsers->isNotEmpty()) {
                    $approver = $adminUsers->random();
                    $policyData['approved_by'] = $approver->id;
                } else {
                    $approver = $users->random();
                    $policyData['approved_by'] = $approver?->id;
                }
                $policyData['approved_at'] = $this->faker->dateTimeBetween('-1 year', 'now');
            }

            // Add some enforcement statistics for active policies
            if ($policyData['is_active'] && $this->faker->boolean(60)) {
                $policyData['items_affected_count'] = $this->faker->numberBetween(10, 500);
                $policyData['last_enforcement_at'] = $this->faker->dateTimeBetween('-3 months', 'now');

                if ($policyData['expiry_action'] === 'delete' && $policyData['auto_delete_enabled']) {
                    $policyData['items_deleted_count'] = $this->faker->numberBetween(5, 100);
                    $autoDeleteCount++;
                }

                if ($policyData['expiry_action'] === 'anonymize' && $policyData['auto_anonymize_enabled']) {
                    $policyData['items_anonymized_count'] = $this->faker->numberBetween(10, 200);
                }

                if ($policyData['expiry_action'] === 'archive') {
                    $policyData['items_archived_count'] = $this->faker->numberBetween(20, 300);
                }
            }

            DataRetentionPolicy::create($policyData);

            $policyCount++;
            if ($policyData['is_active']) {
                $activeCount++;
            }
        }

        $this->command->info("✅ Created {$policyCount} data retention policies");
        $this->command->info("   ✓ Active policies: {$activeCount}");
        $this->command->info('   ✓ Inactive policies: '.($policyCount - $activeCount));
        $this->command->info("   ✓ Auto-delete enabled: {$autoDeleteCount}");
        $this->command->info("   ✓ GDPR compliant: {$policyCount} (100%)");
    }
}
