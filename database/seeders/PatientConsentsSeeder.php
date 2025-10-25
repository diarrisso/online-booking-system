<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\PatientConsent;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

/**
 * Comprehensive Patient Consents Seeder
 * Creates 30+ consent records covering all statuses, GDPR scenarios, and edge cases
 */
class PatientConsentsSeeder extends Seeder
{
    private $faker;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->faker = Faker::create('fr_FR');

        $this->command->info('📋 Starting PatientConsentsSeeder...');

        $patients = Patient::all();
        $users = User::all();

        if ($patients->isEmpty()) {
            $this->command->warn('⚠️  No patients found. Skipping PatientConsent seeding.');

            return;
        }

        if ($users->isEmpty()) {
            $this->command->warn('⚠️  No users found. Skipping PatientConsent seeding.');

            return;
        }

        $consentCounts = [
            'granted' => 0,
            'denied' => 0,
            'revoked' => 0,
            'expired' => 0,
            'permanent' => 0,
        ];

        // Consent type configurations
        $consentTypes = [
            'medical_treatment' => [
                'titles' => [
                    'Consentement pour traitement médical',
                    'Autorisation de soins',
                    'Accord pour intervention chirurgicale',
                    'Consentement anesthésie',
                ],
                'count' => 8,
            ],
            'data_sharing' => [
                'titles' => [
                    'Partage de données médicales',
                    'Transmission dossier médical',
                    'Échange avec spécialistes',
                    'Partage avec pharmacie',
                ],
                'count' => 6,
            ],
            'research' => [
                'titles' => [
                    'Participation à étude clinique',
                    'Recherche médicale',
                    'Étude épidémiologique',
                    'Essai thérapeutique',
                ],
                'count' => 5,
            ],
            'marketing' => [
                'titles' => [
                    'Communication marketing',
                    'Newsletter santé',
                    'Offres partenaires',
                    'Enquêtes satisfaction',
                ],
                'count' => 4,
            ],
            'photography' => [
                'titles' => [
                    'Photographie médicale',
                    'Images cliniques',
                    'Documentation visuelle',
                ],
                'count' => 3,
            ],
            'telehealth' => [
                'titles' => [
                    'Téléconsultation',
                    'Suivi à distance',
                    'Télésurveillance',
                ],
                'count' => 3,
            ],
            'emergency_contact' => [
                'titles' => [
                    'Contact urgence',
                    'Notification famille',
                    'Appel proche en urgence',
                ],
                'count' => 2,
            ],
        ];

        // Create consents for each type
        foreach ($consentTypes as $type => $config) {
            for ($i = 0; $i < $config['count']; $i++) {
                $patient = $patients->random();
                $createdBy = $users->random();

                $status = $this->getRandomStatus($type);
                $title = $this->faker->randomElement($config['titles']);

                $consent = $this->createConsent($patient, $createdBy, $type, $title, $status);

                // Track statistics
                if ($status === 'granted') {
                    $consentCounts['granted']++;
                    if ($consent->is_permanent) {
                        $consentCounts['permanent']++;
                    }
                } elseif ($status === 'denied') {
                    $consentCounts['denied']++;
                } elseif ($status === 'revoked') {
                    $consentCounts['revoked']++;
                }

                if ($consent->expires_at && $consent->expires_at->isPast()) {
                    $consentCounts['expired']++;
                }
            }
        }

        // Create special edge-case consents
        $this->createSpecialConsents($patients, $users);

        $total = array_sum($consentCounts);
        $this->command->info("✅ Created {$total} patient consents");
        $this->command->info("   ✓ Granted: {$consentCounts['granted']}");
        $this->command->info("   ✓ Denied: {$consentCounts['denied']}");
        $this->command->info("   ✓ Revoked: {$consentCounts['revoked']}");
        $this->command->info("   ✓ Expired: {$consentCounts['expired']}");
        $this->command->info("   ✓ Permanent: {$consentCounts['permanent']}");
    }

    /**
     * Get random status based on consent type
     */
    private function getRandomStatus(string $type): string
    {
        // Different consent types have different approval rates
        $weights = match ($type) {
            'medical_treatment', 'emergency_contact' => ['granted' => 85, 'denied' => 5, 'revoked' => 10],
            'data_sharing', 'telehealth' => ['granted' => 70, 'denied' => 15, 'revoked' => 15],
            'research' => ['granted' => 50, 'denied' => 30, 'revoked' => 20],
            'marketing' => ['granted' => 30, 'denied' => 60, 'revoked' => 10],
            'photography' => ['granted' => 60, 'denied' => 25, 'revoked' => 15],
            default => ['granted' => 70, 'denied' => 15, 'revoked' => 15],
        };

        $rand = $this->faker->numberBetween(1, 100);
        $cumulative = 0;

        foreach ($weights as $status => $weight) {
            $cumulative += $weight;
            if ($rand <= $cumulative) {
                return $status;
            }
        }

        return 'granted';
    }

    /**
     * Create a consent record
     */
    private function createConsent(
        Patient $patient,
        User $createdBy,
        string $type,
        string $title,
        string $status
    ): PatientConsent {
        $isPermanent = $this->faker->boolean(40);
        $hasWitness = $this->faker->boolean(30);
        $requiresRenewal = ! $isPermanent && $this->faker->boolean(40);

        $data = [
            'patient_id' => $patient->id,
            'consent_type' => $type,
            'custom_type' => null,
            'title' => $title,
            'description' => $this->generateDescription($type),
            'full_text' => $this->generateFullText($type, $title),
            'status' => $status,
            'granted_at' => null,
            'denied_at' => null,
            'revoked_at' => null,
            'expires_at' => null,
            'is_permanent' => $isPermanent,
            'authorized_users' => $this->getAuthorizedUsers($type),
            'authorized_roles' => $this->getAuthorizedRoles($type),
            'authorized_organizations' => null,
            'limitations' => $this->getLimitations($type),
            'excluded_data_types' => $this->getExcludedDataTypes($type),
            'signature_method' => $this->faker->randomElement(['electronic', 'written', 'verbal', 'implied']),
            'signature_path' => null,
            'ip_address' => $this->faker->ipv4(),
            'user_agent' => $this->faker->userAgent(),
            'witness_id' => $hasWitness ? User::query()->inRandomOrder()->first()?->id : null,
            'witness_signature_path' => null,
            'witnessed_at' => $hasWitness ? $this->faker->dateTimeBetween('-1 year', 'now') : null,
            'revocation_reason' => null,
            'revoked_by' => null,
            'gdpr_compliant' => true,
            'gdpr_notes' => $this->getGdprNotes($type),
            'patient_informed' => true,
            'patient_informed_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'document_version' => $this->faker->randomElement(['1.0', '1.1', '2.0', '2.1']),
            'previous_consent_id' => null,
            'requires_renewal' => $requiresRenewal,
            'renewal_months' => $requiresRenewal ? $this->faker->randomElement([6, 12, 24, 36]) : null,
            'renewal_reminder_sent_at' => null,
            'created_by' => $createdBy->id,
        ];

        // Set status-specific fields
        if ($status === 'granted') {
            $grantedDate = $this->faker->dateTimeBetween('-2 years', 'now');
            $data['granted_at'] = $grantedDate;

            if (! $isPermanent) {
                // Some are expired, some are active
                if ($this->faker->boolean(30)) {
                    // Expired
                    $data['expires_at'] = $this->faker->dateTimeBetween($grantedDate, 'now');
                } else {
                    // Active
                    $data['expires_at'] = $this->faker->dateTimeBetween('now', '+2 years');
                }
            }
        } elseif ($status === 'denied') {
            $data['denied_at'] = $this->faker->dateTimeBetween('-1 year', 'now');
        } elseif ($status === 'revoked') {
            $grantedDate = $this->faker->dateTimeBetween('-2 years', '-3 months');
            $data['granted_at'] = $grantedDate;
            $data['revoked_at'] = $this->faker->dateTimeBetween($grantedDate, 'now');
            $data['revocation_reason'] = $this->getRevocationReason();
            $data['revoked_by'] = User::query()->inRandomOrder()->first()?->id;
        }

        return PatientConsent::create($data);
    }

    /**
     * Generate description based on consent type
     */
    private function generateDescription(string $type): string
    {
        return match ($type) {
            'medical_treatment' => 'Consentement éclairé pour recevoir un traitement médical. Le patient a été informé des risques et bénéfices.',
            'data_sharing' => 'Autorisation de partager les données médicales avec d\'autres professionnels de santé dans le cadre du parcours de soins.',
            'research' => 'Consentement pour participer à une étude de recherche médicale. Participation volontaire et révocable à tout moment.',
            'marketing' => 'Autorisation pour recevoir des communications marketing concernant des services de santé et bien-être.',
            'photography' => 'Consentement pour la prise de photographies médicales à des fins de documentation clinique.',
            'telehealth' => 'Accord pour utiliser les services de téléconsultation et de suivi médical à distance.',
            'emergency_contact' => 'Autorisation de contacter une personne désignée en cas d\'urgence médicale.',
            default => $this->faker->paragraph(),
        };
    }

    /**
     * Generate full consent text
     */
    private function generateFullText(string $type, string $title): string
    {
        return <<<TEXT
FORMULAIRE DE CONSENTEMENT
{$title}

Je, soussigné(e), déclare avoir été informé(e) de manière claire et complète concernant :
- La nature et l'objectif de ce consentement
- Les données concernées et leur utilisation
- Mes droits en tant que patient
- La possibilité de retirer mon consentement à tout moment

Je confirme avoir eu l'opportunité de poser toutes mes questions et avoir reçu des réponses satisfaisantes.

En toute connaissance de cause, je donne mon consentement libre et éclairé.

Date: {$this->faker->date()}
Signature: [Signature électronique]

---
Conforme au RGPD (Règlement Général sur la Protection des Données)
Articles 6 et 7 du RGPD
TEXT;
    }

    /**
     * Get authorized users for consent type
     */
    private function getAuthorizedUsers(string $type): ?array
    {
        if ($type === 'marketing' || $this->faker->boolean(30)) {
            return null;
        }

        $userIds = User::query()->inRandomOrder()->limit($this->faker->numberBetween(1, 3))->pluck('id')->toArray();

        return ! empty($userIds) ? $userIds : null;
    }

    /**
     * Get authorized roles for consent type
     */
    private function getAuthorizedRoles(string $type): ?array
    {
        return match ($type) {
            'medical_treatment' => ['doctor', 'secretary'],
            'data_sharing' => ['doctor'],
            'research' => ['doctor', 'admin'],
            'telehealth' => ['doctor'],
            'emergency_contact' => ['doctor', 'secretary', 'admin'],
            default => $this->faker->boolean(50) ? ['doctor'] : null,
        };
    }

    /**
     * Get limitations for consent
     */
    private function getLimitations(string $type): ?string
    {
        if ($this->faker->boolean(60)) {
            return null;
        }

        return match ($type) {
            'data_sharing' => 'Limité aux professionnels de santé impliqués dans le parcours de soins',
            'research' => 'Données anonymisées uniquement. Pas de partage avec des tiers commerciaux',
            'marketing' => 'Maximum 2 communications par mois. Possibilité de se désabonner à tout moment',
            'photography' => 'Usage strictement médical. Pas de publication sans autorisation supplémentaire',
            default => $this->faker->optional()->sentence(),
        };
    }

    /**
     * Get excluded data types
     */
    private function getExcludedDataTypes(string $type): ?array
    {
        if ($this->faker->boolean(70)) {
            return null;
        }

        $possibleExclusions = [
            'financial_data',
            'genetic_data',
            'mental_health',
            'sexual_health',
            'family_history',
        ];

        $count = $this->faker->numberBetween(1, 3);

        return $this->faker->randomElements($possibleExclusions, $count);
    }

    /**
     * Get GDPR compliance notes
     */
    private function getGdprNotes(string $type): ?string
    {
        if ($this->faker->boolean(40)) {
            return null;
        }

        return match ($type) {
            'medical_treatment' => 'Base légale: Intérêt légitime (Art. 6.1.f RGPD). Données de santé (Art. 9.2.h)',
            'data_sharing' => 'Base légale: Consentement explicite (Art. 6.1.a et Art. 9.2.a RGPD)',
            'research' => 'Base légale: Consentement pour recherche scientifique (Art. 9.2.j RGPD)',
            'marketing' => 'Base légale: Consentement marketing (Art. 6.1.a RGPD)',
            default => 'Conforme au RGPD. Durée de conservation définie par politique de rétention.',
        };
    }

    /**
     * Get revocation reason
     */
    private function getRevocationReason(): string
    {
        $reasons = [
            'Demande du patient',
            'Fin du traitement',
            'Changement de praticien',
            'Retrait du consentement selon Art. 7.3 RGPD',
            'Non-conformité détectée',
            'Expiration de l\'objectif initial',
            'Changement de politique de confidentialité',
            'Demande familiale',
        ];

        return $this->faker->randomElement($reasons);
    }

    /**
     * Create special edge-case consents for comprehensive testing
     */
    private function createSpecialConsents($patients, $users): void
    {
        // 1. Consent with previous version (renewal scenario)
        $renewalPatient = $patients->random();
        $oldConsent = PatientConsent::create([
            'patient_id' => $renewalPatient->id,
            'consent_type' => 'medical_treatment',
            'title' => 'Consentement traitement (version 1.0)',
            'description' => 'Ancienne version du consentement',
            'full_text' => 'Texte de l\'ancienne version...',
            'status' => 'revoked',
            'granted_at' => now()->subYears(2),
            'revoked_at' => now()->subMonths(1),
            'revocation_reason' => 'Renouvellement - nouvelle version',
            'is_permanent' => false,
            'gdpr_compliant' => true,
            'patient_informed' => true,
            'patient_informed_at' => now()->subYears(2),
            'document_version' => '1.0',
            'signature_method' => 'electronic',
            'ip_address' => $this->faker->ipv4(),
            'user_agent' => $this->faker->userAgent(),
            'created_by' => $users->random()->id,
        ]);

        PatientConsent::create([
            'patient_id' => $renewalPatient->id,
            'consent_type' => 'medical_treatment',
            'title' => 'Consentement traitement (version 2.0)',
            'description' => 'Version renouvelée du consentement',
            'full_text' => 'Texte de la nouvelle version avec clauses RGPD mises à jour...',
            'status' => 'granted',
            'granted_at' => now()->subMonths(1),
            'expires_at' => now()->addYears(2),
            'is_permanent' => false,
            'gdpr_compliant' => true,
            'patient_informed' => true,
            'patient_informed_at' => now()->subMonths(1),
            'document_version' => '2.0',
            'previous_consent_id' => $oldConsent->id,
            'signature_method' => 'electronic',
            'ip_address' => $this->faker->ipv4(),
            'user_agent' => $this->faker->userAgent(),
            'created_by' => $users->random()->id,
        ]);

        // 2. Consent expiring soon (needs renewal reminder)
        PatientConsent::create([
            'patient_id' => $patients->random()->id,
            'consent_type' => 'data_sharing',
            'title' => 'Partage données - Expire bientôt',
            'description' => 'Consentement arrivant à expiration',
            'full_text' => 'Texte du consentement...',
            'status' => 'granted',
            'granted_at' => now()->subMonths(22),
            'expires_at' => now()->addDays(20), // Expires in 20 days
            'is_permanent' => false,
            'requires_renewal' => true,
            'renewal_months' => 24,
            'gdpr_compliant' => true,
            'patient_informed' => true,
            'patient_informed_at' => now()->subMonths(22),
            'document_version' => '1.0',
            'signature_method' => 'electronic',
            'ip_address' => $this->faker->ipv4(),
            'user_agent' => $this->faker->userAgent(),
            'created_by' => $users->random()->id,
        ]);

        // 3. Permanent consent (no expiration)
        PatientConsent::create([
            'patient_id' => $patients->random()->id,
            'consent_type' => 'emergency_contact',
            'title' => 'Contact d\'urgence permanent',
            'description' => 'Autorisation permanente de contact en cas d\'urgence',
            'full_text' => 'Consentement permanent sans date d\'expiration...',
            'status' => 'granted',
            'granted_at' => now()->subYears(1),
            'expires_at' => null,
            'is_permanent' => true,
            'requires_renewal' => false,
            'authorized_roles' => ['doctor', 'secretary', 'admin'],
            'gdpr_compliant' => true,
            'patient_informed' => true,
            'patient_informed_at' => now()->subYears(1),
            'document_version' => '1.0',
            'signature_method' => 'written',
            'ip_address' => $this->faker->ipv4(),
            'user_agent' => $this->faker->userAgent(),
            'created_by' => $users->random()->id,
        ]);

        // 4. Consent with witness (important legal case)
        $witness = $users->random();
        PatientConsent::create([
            'patient_id' => $patients->random()->id,
            'consent_type' => 'medical_treatment',
            'title' => 'Consentement chirurgie majeure',
            'description' => 'Consentement avec témoin pour intervention majeure',
            'full_text' => 'Consentement éclairé pour chirurgie avec témoin présent...',
            'status' => 'granted',
            'granted_at' => now()->subMonths(3),
            'is_permanent' => false,
            'expires_at' => now()->addMonths(9),
            'witness_id' => $witness->id,
            'witnessed_at' => now()->subMonths(3),
            'gdpr_compliant' => true,
            'patient_informed' => true,
            'patient_informed_at' => now()->subMonths(3),
            'document_version' => '1.1',
            'signature_method' => 'written',
            'ip_address' => $this->faker->ipv4(),
            'user_agent' => $this->faker->userAgent(),
            'created_by' => $users->random()->id,
        ]);

        // 5. Marketing consent (denied)
        PatientConsent::create([
            'patient_id' => $patients->random()->id,
            'consent_type' => 'marketing',
            'title' => 'Communications marketing - Refusé',
            'description' => 'Patient a refusé les communications marketing',
            'full_text' => 'Formulaire de consentement marketing...',
            'status' => 'denied',
            'denied_at' => now()->subMonths(6),
            'is_permanent' => false,
            'gdpr_compliant' => true,
            'patient_informed' => true,
            'patient_informed_at' => now()->subMonths(6),
            'document_version' => '1.0',
            'signature_method' => 'electronic',
            'ip_address' => $this->faker->ipv4(),
            'user_agent' => $this->faker->userAgent(),
            'created_by' => $users->random()->id,
        ]);

        // 6. Research consent with excluded data types
        PatientConsent::create([
            'patient_id' => $patients->random()->id,
            'consent_type' => 'research',
            'title' => 'Étude clinique - Données limitées',
            'description' => 'Participation à recherche avec exclusion de certaines données',
            'full_text' => 'Consentement recherche avec limitations...',
            'status' => 'granted',
            'granted_at' => now()->subMonths(4),
            'expires_at' => now()->addMonths(8),
            'is_permanent' => false,
            'excluded_data_types' => ['genetic_data', 'mental_health', 'family_history'],
            'limitations' => 'Données anonymisées uniquement. Exclusion des données génétiques et psychiatriques.',
            'authorized_roles' => ['doctor', 'admin'],
            'gdpr_compliant' => true,
            'gdpr_notes' => 'Art. 9.2.j RGPD - Recherche scientifique avec pseudonymisation',
            'patient_informed' => true,
            'patient_informed_at' => now()->subMonths(4),
            'document_version' => '2.0',
            'signature_method' => 'electronic',
            'ip_address' => $this->faker->ipv4(),
            'user_agent' => $this->faker->userAgent(),
            'created_by' => $users->random()->id,
        ]);

        $this->command->info('📌 Created 6 special edge-case consents for comprehensive testing');
    }
}
