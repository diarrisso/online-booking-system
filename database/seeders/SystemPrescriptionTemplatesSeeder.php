<?php

namespace Database\Seeders;

use App\Models\PrescriptionTemplate;
use Illuminate\Database\Seeder;

class SystemPrescriptionTemplatesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Creating system prescription templates...');

        // Templates pour l'Allemagne
        $this->createGermanTemplates();

        // Templates pour la France
        $this->createFrenchTemplates();

        // Templates pour la Guinée et Afrique de l'Ouest
        $this->createGuineaTemplates();

        $this->command->info('System prescription templates created successfully!');
    }

    /**
     * Templates pour l'Allemagne
     */
    private function createGermanTemplates(): void
    {
        $templates = [
            [
                'template_code' => 'DE_ANTIBIO_001',
                'name' => 'Antibiothérapie Standard (Allemagne)',
                'description' => 'Template standard pour prescription d\'antibiotiques en Allemagne',
                'country' => 'DE',
                'region' => 'Europe',
                'language' => 'de',
                'category' => 'Infectiologie',
                'prescription_type' => 'medication',
                'medications' => [
                    [
                        'name' => 'Amoxicillin',
                        'dosage' => '500mg',
                        'frequency' => '3x täglich',
                        'duration' => '7 Tage',
                        'instructions' => 'Mit oder nach den Mahlzeiten einnehmen',
                    ],
                ],
                'general_instructions' => 'Die gesamte Kur muss beendet werden, auch wenn sich die Symptome verbessern.',
                'warnings' => 'Bei Allergie gegen Penicillin sofort absetzen und Arzt kontaktieren.',
                'is_renewable' => false,
                'requires_id_verification' => false,
                'is_narcotic' => false,
                'layout_config' => [
                    'header_style' => 'professional',
                    'show_doctor_credentials' => true,
                    'show_practice_stamp' => true,
                    'show_barcode' => true,
                    'font_size' => 'medium',
                ],
            ],
            [
                'template_code' => 'DE_CHRONIC_001',
                'name' => 'Traitement Chronique (Allemagne)',
                'description' => 'Template pour maladies chroniques avec renouvellements',
                'country' => 'DE',
                'region' => 'Europe',
                'language' => 'de',
                'category' => 'Chronique',
                'prescription_type' => 'medication',
                'medications' => [
                    [
                        'name' => 'Metformin',
                        'dosage' => '850mg',
                        'frequency' => '2x täglich',
                        'duration' => '3 Monate',
                        'instructions' => 'Morgens und abends mit den Mahlzeiten',
                    ],
                ],
                'general_instructions' => 'Regelmäßige Blutzuckerkontrolle erforderlich. Verschreibung kann alle 3 Monate erneuert werden.',
                'warnings' => 'Bei Übelkeit oder Bauchschmerzen Arzt konsultieren.',
                'is_renewable' => true,
                'requires_id_verification' => false,
                'is_narcotic' => false,
                'layout_config' => [
                    'header_style' => 'professional',
                    'show_doctor_credentials' => true,
                    'show_renewal_info' => true,
                ],
            ],
            [
                'template_code' => 'DE_PAIN_001',
                'name' => 'Antalgiques (Allemagne)',
                'description' => 'Template pour analgésiques standard',
                'country' => 'DE',
                'region' => 'Europe',
                'language' => 'de',
                'category' => 'Douleur',
                'prescription_type' => 'medication',
                'medications' => [
                    [
                        'name' => 'Ibuprofen',
                        'dosage' => '400mg',
                        'frequency' => 'Bei Bedarf, max. 3x täglich',
                        'duration' => '14 Tage',
                        'instructions' => 'Nach den Mahlzeiten einnehmen',
                    ],
                ],
                'general_instructions' => 'Nicht länger als 14 Tage ohne ärztliche Rücksprache einnehmen.',
                'warnings' => 'Nicht bei Magengeschwüren. Max. 1200mg pro Tag.',
                'is_renewable' => false,
                'requires_id_verification' => false,
                'is_narcotic' => false,
            ],
        ];

        foreach ($templates as $template) {
            PrescriptionTemplate::updateOrCreate(
                ['template_code' => $template['template_code']],
                array_merge($template, [
                    'is_system_template' => true,
                    'is_public' => true,
                    'is_active' => true,
                ])
            );
        }

        $this->command->info('✓ German templates created');
    }

    /**
     * Templates pour la France
     */
    private function createFrenchTemplates(): void
    {
        $templates = [
            [
                'template_code' => 'FR_ANTIBIO_001',
                'name' => 'Antibiothérapie Standard (France)',
                'description' => 'Template standard pour prescription d\'antibiotiques en France',
                'country' => 'FR',
                'region' => 'Europe',
                'language' => 'fr',
                'category' => 'Infectiologie',
                'prescription_type' => 'medication',
                'medications' => [
                    [
                        'name' => 'Amoxicilline',
                        'dosage' => '1g',
                        'frequency' => '3 fois par jour',
                        'duration' => '7 jours',
                        'instructions' => 'À prendre au milieu des repas',
                    ],
                ],
                'general_instructions' => 'Terminer le traitement même en cas d\'amélioration des symptômes.',
                'warnings' => 'En cas d\'allergie à la pénicilline, arrêter immédiatement et consulter.',
                'is_renewable' => false,
                'requires_id_verification' => false,
                'is_narcotic' => false,
                'layout_config' => [
                    'header_style' => 'elegant',
                    'show_doctor_rpps' => true,
                    'show_practice_stamp' => true,
                    'show_barcode' => true,
                ],
            ],
            [
                'template_code' => 'FR_CHRONIC_001',
                'name' => 'ALD - Affection Longue Durée (France)',
                'description' => 'Template pour ALD avec prise en charge 100%',
                'country' => 'FR',
                'region' => 'Europe',
                'language' => 'fr',
                'category' => 'ALD',
                'prescription_type' => 'medication',
                'medications' => [
                    [
                        'name' => 'Metformine',
                        'dosage' => '850mg',
                        'frequency' => '2 fois par jour',
                        'duration' => '3 mois',
                        'instructions' => 'Matin et soir, pendant les repas',
                    ],
                ],
                'general_instructions' => 'Prescription renouvelable pendant 12 mois. Contrôle glycémique régulier obligatoire.',
                'warnings' => 'Surveillance de la fonction rénale tous les 6 mois.',
                'is_renewable' => true,
                'requires_id_verification' => false,
                'is_narcotic' => false,
                'layout_config' => [
                    'show_ald_mention' => true,
                    'show_renewal_info' => true,
                ],
            ],
            [
                'template_code' => 'FR_PEDIATRIE_001',
                'name' => 'Pédiatrie Standard (France)',
                'description' => 'Template pour prescriptions pédiatriques',
                'country' => 'FR',
                'region' => 'Europe',
                'language' => 'fr',
                'category' => 'Pédiatrie',
                'prescription_type' => 'medication',
                'medications' => [
                    [
                        'name' => 'Paracétamol sirop',
                        'dosage' => '15mg/kg',
                        'frequency' => 'Toutes les 6 heures si nécessaire',
                        'duration' => '5 jours',
                        'instructions' => 'Utiliser la seringue doseuse fournie',
                    ],
                ],
                'general_instructions' => 'Dose maximale : 60mg/kg/jour. Respecter l\'intervalle de 6h minimum entre chaque prise.',
                'warnings' => 'Consulter si fièvre persistante au-delà de 3 jours.',
                'is_renewable' => false,
                'requires_id_verification' => false,
                'is_narcotic' => false,
            ],
        ];

        foreach ($templates as $template) {
            PrescriptionTemplate::updateOrCreate(
                ['template_code' => $template['template_code']],
                array_merge($template, [
                    'is_system_template' => true,
                    'is_public' => true,
                    'is_active' => true,
                ])
            );
        }

        $this->command->info('✓ French templates created');
    }

    /**
     * Templates pour la Guinée et Afrique de l'Ouest
     */
    private function createGuineaTemplates(): void
    {
        $templates = [
            [
                'template_code' => 'GN_PALUDISME_001',
                'name' => 'Traitement Paludisme Simple (Guinée)',
                'description' => 'Template pour traitement du paludisme simple',
                'country' => 'GN',
                'region' => 'Afrique de l\'Ouest',
                'language' => 'fr',
                'category' => 'Maladies Tropicales',
                'prescription_type' => 'medication',
                'medications' => [
                    [
                        'name' => 'Artéméther + Luméfantrine (Coartem)',
                        'dosage' => '4 comprimés',
                        'frequency' => '2 fois par jour',
                        'duration' => '3 jours',
                        'instructions' => 'À prendre avec un repas gras (lait, huile) pour meilleure absorption',
                    ],
                ],
                'general_instructions' => 'Terminer le traitement complet même en cas d\'amélioration rapide. Test de diagnostic rapide (TDR) avant traitement.',
                'warnings' => 'Consulter immédiatement si vomissements, convulsions ou état de conscience altéré.',
                'is_renewable' => false,
                'requires_id_verification' => false,
                'is_narcotic' => false,
                'layout_config' => [
                    'header_style' => 'simple',
                    'show_practice_address' => true,
                    'show_phone_number' => true,
                ],
            ],
            [
                'template_code' => 'GN_ANTIBIO_001',
                'name' => 'Antibiothérapie Première Intention (Guinée)',
                'description' => 'Template pour infections courantes en Guinée',
                'country' => 'GN',
                'region' => 'Afrique de l\'Ouest',
                'language' => 'fr',
                'category' => 'Infectiologie',
                'prescription_type' => 'medication',
                'medications' => [
                    [
                        'name' => 'Amoxicilline + Acide Clavulanique',
                        'dosage' => '1g',
                        'frequency' => '2 fois par jour',
                        'duration' => '7 jours',
                        'instructions' => 'Matin et soir, après les repas',
                    ],
                ],
                'general_instructions' => 'Bien terminer le traitement. Boire beaucoup d\'eau.',
                'warnings' => 'Arrêter et consulter en cas d\'éruption cutanée ou diarrhée importante.',
                'is_renewable' => false,
                'requires_id_verification' => false,
                'is_narcotic' => false,
            ],
            [
                'template_code' => 'GN_DIARRHEE_001',
                'name' => 'Traitement Diarrhée Aiguë (Guinée)',
                'description' => 'Template pour diarrhée aiguë avec réhydratation',
                'country' => 'GN',
                'region' => 'Afrique de l\'Ouest',
                'language' => 'fr',
                'category' => 'Gastro-entérologie',
                'prescription_type' => 'medication',
                'medications' => [
                    [
                        'name' => 'Sels de Réhydratation Orale (SRO)',
                        'dosage' => '1 sachet',
                        'frequency' => 'Après chaque selle liquide',
                        'duration' => 'Jusqu\'à amélioration',
                        'instructions' => 'Diluer dans 1 litre d\'eau propre',
                    ],
                    [
                        'name' => 'Zinc',
                        'dosage' => '20mg',
                        'frequency' => '1 fois par jour',
                        'duration' => '10 jours',
                        'instructions' => 'Comprimé dispersible dans un peu d\'eau',
                    ],
                ],
                'general_instructions' => 'Continuer l\'alimentation normale. Allaitement maternel maintenu pour les nourrissons.',
                'warnings' => 'Consultation urgente si : déshydratation sévère, sang dans les selles, fièvre élevée, vomissements persistants.',
                'is_renewable' => false,
                'requires_id_verification' => false,
                'is_narcotic' => false,
            ],
            [
                'template_code' => 'GN_PEDIATRIE_001',
                'name' => 'Pédiatrie Courante (Guinée)',
                'description' => 'Template pour soins pédiatriques courants',
                'country' => 'GN',
                'region' => 'Afrique de l\'Ouest',
                'language' => 'fr',
                'category' => 'Pédiatrie',
                'prescription_type' => 'medication',
                'medications' => [
                    [
                        'name' => 'Paracétamol sirop',
                        'dosage' => '15mg/kg',
                        'frequency' => 'Toutes les 8 heures',
                        'duration' => '3-5 jours',
                        'instructions' => 'Calculer selon le poids de l\'enfant',
                    ],
                ],
                'general_instructions' => 'Dose max : 60mg/kg/jour. Surveiller la température. Donner beaucoup de liquides.',
                'warnings' => 'Consulter si fièvre > 3 jours, difficulté à respirer, refus de boire/manger, léthargie.',
                'is_renewable' => false,
                'requires_id_verification' => false,
                'is_narcotic' => false,
            ],
            [
                'template_code' => 'GN_HYPERTENSION_001',
                'name' => 'Hypertension Artérielle (Guinée)',
                'description' => 'Template pour traitement de l\'HTA',
                'country' => 'GN',
                'region' => 'Afrique de l\'Ouest',
                'language' => 'fr',
                'category' => 'Cardiologie',
                'prescription_type' => 'medication',
                'medications' => [
                    [
                        'name' => 'Amlodipine',
                        'dosage' => '5mg',
                        'frequency' => '1 fois par jour',
                        'duration' => '3 mois',
                        'instructions' => 'À prendre le matin, à la même heure',
                    ],
                ],
                'general_instructions' => 'Réduire le sel, faire de l\'exercice, contrôler régulièrement la tension. Prescription renouvelable.',
                'warnings' => 'Ne pas arrêter brutalement. Consulter si gonflement des jambes, essoufflement, douleur thoracique.',
                'is_renewable' => true,
                'requires_id_verification' => false,
                'is_narcotic' => false,
            ],
        ];

        foreach ($templates as $template) {
            PrescriptionTemplate::updateOrCreate(
                ['template_code' => $template['template_code']],
                array_merge($template, [
                    'is_system_template' => true,
                    'is_public' => true,
                    'is_active' => true,
                ])
            );
        }

        $this->command->info('✓ Guinea templates created');
    }
}
