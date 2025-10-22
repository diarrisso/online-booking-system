<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{Patient, User, PatientConsent, DataRetentionPolicy, AccessLog};

/**
 * Scénarios de conformité GDPR
 *
 * Crée des exemples de:
 * - Consentements patients (traitement données, communication, recherche)
 * - Politiques de rétention de données
 * - Logs d'accès conformes GDPR
 * - Scénarios de révocation de consentement
 * - Demandes d'accès aux données (Article 15)
 * - Demandes de suppression (Article 17 - Droit à l'oubli)
 */
class GdprComplianceScenarioSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🔒 Creating GDPR compliance scenarios...');

        $this->createConsentScenarios();
        $this->createDataRetentionPolicies();
        $this->createAccessLogs();

        $this->command->info('✅ GDPR compliance scenarios created');
    }

    private function createConsentScenarios(): void
    {
        $this->command->info('Creating patient consents...');

        $patients = Patient::limit(10)->get();
        $consentTypes = [
            'data_processing' => 'Traitement des données médicales',
            'communication' => 'Communication par email/SMS',
            'data_sharing' => 'Partage de données avec d\'autres praticiens',
            'research' => 'Utilisation des données pour la recherche médicale',
            'marketing' => 'Communication marketing',
        ];

        foreach ($patients as $patient) {
            foreach ($consentTypes as $type => $title) {
                $status = fake()->randomElement(['granted', 'denied', 'revoked', 'expired']);

                PatientConsent::create([
                    'patient_id' => $patient->id,
                    'consent_type' => $type,
                    'title' => $title,
                    'description' => "Consentement pour: {$title}",
                    'full_text' => $this->getConsentText($type),
                    'status' => $status,
                    'granted_at' => $status === 'granted' ? now()->subMonths(rand(1, 12)) : null,
                    'denied_at' => $status === 'denied' ? now()->subMonths(rand(1, 12)) : null,
                    'revoked_at' => $status === 'revoked' ? now()->subDays(rand(1, 30)) : null,
                    'expires_at' => $status !== 'denied' ? now()->addYears(2) : null,
                    'is_permanent' => false,
                    'signature_method' => 'electronic',
                    'ip_address' => fake()->ipv4(),
                    'user_agent' => fake()->userAgent(),
                    'gdpr_compliant' => true,
                    'gdpr_notes' => 'Conforme RGPD - Articles 6 et 7',
                    'patient_informed' => true,
                    'patient_informed_at' => now()->subMonths(rand(1, 12)),
                    'requires_renewal' => true,
                    'renewal_months' => 24,
                    'created_by' => User::where('role', 'admin')->first()?->id,
                ]);
            }
        }

        $this->command->info('✓ Created patient consents');
    }

    private function createDataRetentionPolicies(): void
    {
        $this->command->info('Creating data retention policies...');

        $policies = [
            [
                'data_type' => 'medical_records',
                'name' => 'Politique de conservation des dossiers médicaux',
                'description' => 'Conservation des dossiers médicaux conformément à la réglementation',
                'retention_period_years' => 20,
                'legal_basis' => 'legal_obligation',
                'legal_reference' => 'Code de la Santé Publique - Article L1111-7',
                'expiry_action' => 'archive',
                'auto_delete_enabled' => false,
                'auto_anonymize_enabled' => false,
                'gdpr_compliant' => true,
                'gdpr_notes' => 'Conforme RGPD - Article 5(1)(e) - Limitation de conservation',
            ],
            [
                'data_type' => 'appointments',
                'name' => 'Politique de conservation des rendez-vous',
                'description' => 'Conservation des données de rendez-vous',
                'retention_period_years' => 5,
                'legal_basis' => 'legitimate_interest',
                'expiry_action' => 'anonymize',
                'auto_delete_enabled' => false,
                'auto_anonymize_enabled' => true,
                'warning_days_before_expiry' => 90,
                'notify_admin' => true,
                'gdpr_compliant' => true,
            ],
            [
                'data_type' => 'invoices',
                'name' => 'Politique de conservation des factures',
                'description' => 'Conservation des factures et documents comptables',
                'retention_period_years' => 10,
                'legal_basis' => 'legal_obligation',
                'legal_reference' => 'Code de Commerce - Article L123-22',
                'expiry_action' => 'archive',
                'auto_delete_enabled' => false,
                'gdpr_compliant' => true,
            ],
            [
                'data_type' => 'access_logs',
                'name' => 'Politique de conservation des logs d\'accès',
                'description' => 'Conservation des journaux d\'accès pour la sécurité',
                'retention_period_months' => 12,
                'legal_basis' => 'legitimate_interest',
                'expiry_action' => 'delete',
                'auto_delete_enabled' => true,
                'gdpr_compliant' => true,
                'gdpr_notes' => 'Logs conservés pour assurer la sécurité et détecter les accès non autorisés',
            ],
        ];

        $admin = User::where('role', 'admin')->first();

        foreach ($policies as $policyData) {
            DataRetentionPolicy::create(array_merge($policyData, [
                'is_active' => true,
                'effective_from' => now()->subMonths(6)->toDateString(),
                'requires_dpo_approval' => true,
                'approved_by' => $admin?->id,
                'approved_at' => now()->subMonths(6),
                'created_by' => $admin?->id,
            ]));
        }

        $this->command->info('✓ Created data retention policies');
    }

    private function createAccessLogs(): void
    {
        $this->command->info('Creating GDPR-compliant access logs...');

        $patients = Patient::with('user')->limit(5)->get();
        $users = User::whereIn('role', ['admin', 'doctor'])->get();

        foreach ($patients as $patient) {
            // Créer des logs d'accès légitimes
            foreach ($users->random(3) as $user) {
                for ($i = 0; $i < rand(2, 5); $i++) {
                    AccessLog::create([
                        'user_id' => $user->id,
                        'user_role' => $user->role,
                        'patient_id' => $patient->id,
                        'resource_type' => fake()->randomElement([
                            'medical_record',
                            'appointment',
                            'prescription',
                            'patient_document',
                        ]),
                        'resource_id' => rand(1, 100),
                        'resource_title' => 'Dossier médical - ' . $patient->first_name,
                        'action' => fake()->randomElement(['view', 'create', 'update']),
                        'description' => 'Consultation du dossier médical pour suivi patient',
                        'ip_address' => fake()->ipv4(),
                        'user_agent' => fake()->userAgent(),
                        'device_type' => 'desktop',
                        'browser' => 'Chrome',
                        'platform' => 'Windows',
                        'accessed_at' => now()->subDays(rand(1, 30)),
                        'duration_seconds' => rand(30, 300),
                        'is_legitimate_access' => true,
                        'justification' => 'Accès médical légitime - Suivi patient',
                        'is_flagged' => false,
                    ]);
                }
            }

            // Créer quelques accès suspects (pour test)
            if (rand(0, 1)) {
                AccessLog::create([
                    'user_id' => $users->random()->id,
                    'user_role' => 'doctor',
                    'patient_id' => $patient->id,
                    'resource_type' => 'medical_record',
                    'resource_id' => rand(1, 100),
                    'action' => 'view',
                    'description' => 'Accès en dehors des heures normales',
                    'ip_address' => fake()->ipv4(),
                    'accessed_at' => now()->subDays(rand(1, 7))->setTime(23, rand(0, 59)),
                    'is_legitimate_access' => false,
                    'is_flagged' => true,
                    'flag_reason' => 'Accès hors horaires - Nécessite justification',
                ]);
            }
        }

        $this->command->info('✓ Created access logs');
    }

    private function getConsentText(string $type): string
    {
        $texts = [
            'data_processing' => 'Je consens au traitement de mes données personnelles de santé conformément au Règlement Général sur la Protection des Données (RGPD). Mes données seront utilisées uniquement dans le cadre de ma prise en charge médicale.',
            'communication' => 'J\'autorise le cabinet médical à me contacter par email et SMS pour les rappels de rendez-vous, les résultats d\'examens et autres communications liées à mon suivi médical.',
            'data_sharing' => 'J\'autorise le partage de mes données médicales avec d\'autres professionnels de santé impliqués dans ma prise en charge, dans le respect du secret médical et de la confidentialité.',
            'research' => 'Je consens à l\'utilisation de mes données de santé anonymisées pour des travaux de recherche médicale, dans le respect de la confidentialité et conformément au RGPD.',
            'marketing' => 'J\'accepte de recevoir des communications marketing concernant les services du cabinet médical. Je peux retirer ce consentement à tout moment.',
        ];

        return $texts[$type] ?? 'Texte de consentement générique.';
    }
}
