<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class MedicalIntakeFormSeeder extends Seeder
{
    public function run(): void
    {
        $forms = [
            [
                'first_name' => 'Marie',
                'last_name' => 'Dubois',
                'date_of_birth' => '1990-03-15',
                'gender' => 'female',
                'email' => 'marie.dubois@example.com',
                'phone' => '+41 79 123 45 67',
                'address' => 'Rue de Lausanne 45',
                'city' => 'Genève',
                'postal_code' => '1202',
                'blood_type' => 'A+',
                'allergies' => 'Pénicilline, Pollen',
                'current_medications' => 'Aspirine 100mg (1x/jour)',
                'chronic_conditions' => 'Asthme léger',
                'medical_history' => json_encode([
                    ['condition' => 'Appendicite', 'year' => 2015],
                    ['condition' => 'Pneumonie', 'year' => 2018],
                ]),
                'chief_complaint' => 'Douleurs abdominales récurrentes',
                'symptoms' => 'Douleurs dans le bas-ventre depuis 3 jours, nausées occasionnelles',
                'symptoms_start_date' => now()->subDays(3),
                'smoking_status' => 'never',
                'alcohol_consumption' => 'occasional',
                'occupation' => 'Enseignante',
                'emergency_contact_name' => 'Pierre Dubois',
                'emergency_contact_phone' => '+41 79 987 65 43',
                'emergency_contact_relationship' => 'Conjoint',
                'gdpr_consent' => true,
                'data_sharing_consent' => true,
                'is_completed' => true,
                'status' => 'pending',
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_0 like Mac OS X)',
            ],
            [
                'first_name' => 'Jean',
                'last_name' => 'Martin',
                'date_of_birth' => '1985-07-22',
                'gender' => 'male',
                'email' => 'jean.martin@example.com',
                'phone' => '+41 76 555 12 34',
                'address' => 'Avenue du Léman 12',
                'city' => 'Lausanne',
                'postal_code' => '1005',
                'blood_type' => 'O-',
                'allergies' => 'Aucune allergie connue',
                'current_medications' => 'Aucun',
                'surgical_history' => json_encode([
                    ['procedure' => 'Opération du genou', 'year' => 2020],
                ]),
                'chief_complaint' => 'Bilan de santé annuel',
                'symptoms' => 'Aucun symptôme particulier, visite de contrôle',
                'smoking_status' => 'former',
                'alcohol_consumption' => 'regular',
                'occupation' => 'Ingénieur',
                'emergency_contact_name' => 'Sophie Martin',
                'emergency_contact_phone' => '+41 76 555 98 76',
                'emergency_contact_relationship' => 'Épouse',
                'gdpr_consent' => true,
                'data_sharing_consent' => false,
                'is_completed' => true,
                'status' => 'approved',
                'ip_address' => '192.168.1.101',
                'user_agent' => 'Mozilla/5.0 (Android 13; Mobile)',
            ],
            [
                'first_name' => 'Sophie',
                'last_name' => 'Leroux',
                'date_of_birth' => '1995-11-08',
                'gender' => 'female',
                'email' => null,
                'phone' => '+41 78 999 88 77',
                'address' => 'Chemin des Fleurs 8',
                'city' => 'Vevey',
                'postal_code' => '1800',
                'blood_type' => 'B+',
                'allergies' => 'Lactose',
                'current_medications' => 'Contraceptif oral',
                'family_history' => json_encode([
                    ['relation' => 'Mère', 'condition' => 'Diabète type 2'],
                    ['relation' => 'Père', 'condition' => 'Hypertension'],
                ]),
                'chief_complaint' => 'Migraines fréquentes',
                'symptoms' => 'Maux de tête intenses 2-3 fois par semaine',
                'symptoms_start_date' => now()->subMonths(2),
                'smoking_status' => 'current',
                'alcohol_consumption' => 'never',
                'occupation' => 'Graphiste',
                'emergency_contact_name' => 'Anne Leroux',
                'emergency_contact_phone' => '+41 78 111 22 33',
                'emergency_contact_relationship' => 'Mère',
                'gdpr_consent' => true,
                'data_sharing_consent' => true,
                'is_completed' => true,
                'status' => 'pending',
                'ip_address' => '192.168.1.102',
                'user_agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7)',
            ],
            [
                'first_name' => 'Thomas',
                'last_name' => 'Berger',
                'date_of_birth' => '2000-01-30',
                'gender' => 'male',
                'email' => 'thomas.berger@example.com',
                'phone' => '+41 77 444 55 66',
                'date_of_birth' => '2000-01-30',
                'allergies' => 'Arachides, Fruits de mer',
                'current_medications' => 'EpiPen (en cas d\'urgence)',
                'chief_complaint' => 'Certificat médical pour sport',
                'smoking_status' => 'never',
                'alcohol_consumption' => 'occasional',
                'occupation' => 'Étudiant',
                'gdpr_consent' => true,
                'is_completed' => false, // Pas encore complété
                'status' => 'pending',
                'ip_address' => '192.168.1.103',
            ],
            [
                'first_name' => 'Claire',
                'last_name' => 'Fontaine',
                'date_of_birth' => '1978-05-14',
                'gender' => 'female',
                'email' => 'claire.fontaine@example.com',
                'phone' => '+41 79 888 77 66',
                'allergies' => 'Aspirine',
                'chronic_conditions' => 'Hypertension artérielle',
                'current_medications' => 'Lisinopril 10mg (1x/jour)',
                'medical_history' => json_encode([
                    ['condition' => 'Cholécystectomie', 'year' => 2019],
                ]),
                'chief_complaint' => 'Contrôle de la tension artérielle',
                'smoking_status' => 'never',
                'alcohol_consumption' => 'never',
                'occupation' => 'Comptable',
                'gdpr_consent' => true,
                'is_completed' => true,
                'status' => 'rejected',
                'reviewer_notes' => 'Informations incomplètes concernant les antécédents familiaux',
                'ip_address' => '192.168.1.104',
            ],
        ];

        foreach ($forms as $formData) {
            \App\Models\MedicalIntakeForm::create($formData);
        }

        $this->command->info('✅ 5 formulaires d\'admission créés avec succès!');
        $this->command->info('   - 2 en attente de révision (pending)');
        $this->command->info('   - 1 approuvé (approved)');
        $this->command->info('   - 1 rejeté (rejected)');
        $this->command->info('   - 1 non complété (incomplete)');
    }
}
