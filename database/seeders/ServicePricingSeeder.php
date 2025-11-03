<?php

namespace Database\Seeders;

use App\Models\ApplicationSettings;
use App\Models\ServicePricing;
use Illuminate\Database\Seeder;

class ServicePricingSeeder extends Seeder
{
    /**
     * Run the database seeder.
     * Crée la tarification par défaut selon le pays
     */
    public function run(): void
    {
        $settings = ApplicationSettings::first();

        if (! $settings) {
            $this->command->error('⚠️  Please run ApplicationSettingsSeeder first');

            return;
        }

        $countryCode = $settings->country_code;
        $vatRate = $settings->default_vat_rate;
        $currency = $settings->currency;

        // Tarifs pour l'Allemagne (GOÄ)
        if ($countryCode === 'DE') {
            $this->createGermanPricing($vatRate, $currency);
        }
        // Tarifs pour la Guinée (Clinique)
        elseif ($countryCode === 'GN') {
            $this->createGuineaPricing($vatRate, $currency);
        }
        // Tarifs pour la France
        elseif ($countryCode === 'FR') {
            $this->createFrenchPricing($vatRate, $currency);
        }

        $this->command->info('✅ Service pricing created for '.$countryCode);
    }

    private function createGermanPricing(float $vatRate, string $currency): void
    {
        $services = [
            [
                'service_code' => 'CONS-001',
                'service_name' => 'Consultation générale',
                'service_category' => 'consultation',
                'base_price' => 45.00,
                'duration_minutes' => 30,
                'goe_code' => '1', // GOÄ Nr. 1
            ],
            [
                'service_code' => 'CONS-002',
                'service_name' => 'Consultation spécialisée',
                'service_category' => 'consultation',
                'base_price' => 75.00,
                'duration_minutes' => 45,
                'goe_code' => '5',
            ],
            [
                'service_code' => 'PROC-001',
                'service_name' => 'Petite chirurgie',
                'service_category' => 'procedure',
                'base_price' => 150.00,
                'duration_minutes' => 60,
                'requires_room' => true,
                'goe_code' => '2000',
            ],
            [
                'service_code' => 'IMG-001',
                'service_name' => 'Échographie',
                'service_category' => 'imaging',
                'base_price' => 85.00,
                'duration_minutes' => 20,
                'goe_code' => '410',
            ],
            [
                'service_code' => 'LAB-001',
                'service_name' => 'Bilan sanguin complet',
                'service_category' => 'laboratory',
                'base_price' => 125.00,
                'duration_minutes' => 15,
            ],
        ];

        foreach ($services as $service) {
            ServicePricing::create(array_merge($service, [
                'vat_rate' => $vatRate,
                'currency' => $currency,
                'is_active' => true,
            ]));
        }
    }

    private function createGuineaPricing(float $vatRate, string $currency): void
    {
        $services = [
            // Consultations
            [
                'service_code' => 'CONS-001',
                'service_name' => 'Consultation générale',
                'service_category' => 'consultation',
                'base_price' => 50000, // 50,000 GNF
                'duration_minutes' => 30,
            ],
            [
                'service_code' => 'CONS-URG',
                'service_name' => 'Consultation urgence',
                'service_category' => 'emergency',
                'base_price' => 100000, // 100,000 GNF
                'duration_minutes' => 20,
            ],
            // Chirurgies
            [
                'service_code' => 'SURG-001',
                'service_name' => 'Chirurgie mineure',
                'service_category' => 'surgery',
                'base_price' => 500000, // 500,000 GNF
                'duration_minutes' => 120,
                'requires_room' => true,
                'requires_anesthesia' => false,
            ],
            [
                'service_code' => 'SURG-002',
                'service_name' => 'Chirurgie majeure',
                'service_category' => 'surgery',
                'base_price' => 2000000, // 2,000,000 GNF
                'duration_minutes' => 240,
                'requires_room' => true,
                'requires_anesthesia' => true,
            ],
            // Accouchements
            [
                'service_code' => 'DEL-001',
                'service_name' => 'Accouchement naturel',
                'service_category' => 'delivery',
                'base_price' => 800000, // 800,000 GNF
                'duration_minutes' => 360,
                'requires_room' => true,
            ],
            [
                'service_code' => 'DEL-002',
                'service_name' => 'Césarienne',
                'service_category' => 'delivery',
                'base_price' => 1500000, // 1,500,000 GNF
                'duration_minutes' => 180,
                'requires_room' => true,
                'requires_anesthesia' => true,
            ],
            // Hospitalisation
            [
                'service_code' => 'HOSP-001',
                'service_name' => 'Hospitalisation chambre standard (par jour)',
                'service_category' => 'hospitalization',
                'base_price' => 150000, // 150,000 GNF
            ],
            [
                'service_code' => 'HOSP-002',
                'service_name' => 'Hospitalisation chambre VIP (par jour)',
                'service_category' => 'hospitalization',
                'base_price' => 300000, // 300,000 GNF
            ],
            // Imagerie
            [
                'service_code' => 'IMG-001',
                'service_name' => 'Radiographie',
                'service_category' => 'imaging',
                'base_price' => 75000, // 75,000 GNF
                'duration_minutes' => 15,
            ],
            [
                'service_code' => 'IMG-002',
                'service_name' => 'Échographie',
                'service_category' => 'imaging',
                'base_price' => 100000, // 100,000 GNF
                'duration_minutes' => 20,
            ],
            // Laboratoire
            [
                'service_code' => 'LAB-001',
                'service_name' => 'Bilan sanguin complet',
                'service_category' => 'laboratory',
                'base_price' => 150000, // 150,000 GNF
                'duration_minutes' => 15,
            ],
            [
                'service_code' => 'LAB-002',
                'service_name' => 'Test paludisme',
                'service_category' => 'laboratory',
                'base_price' => 25000, // 25,000 GNF
                'duration_minutes' => 10,
            ],
        ];

        foreach ($services as $service) {
            ServicePricing::create(array_merge($service, [
                'vat_rate' => 0.00, // Services médicaux exonérés en Guinée
                'currency' => $currency,
                'is_active' => true,
            ]));
        }
    }

    private function createFrenchPricing(float $vatRate, string $currency): void
    {
        $services = [
            [
                'service_code' => 'CONS-G',
                'service_name' => 'Consultation généraliste (Secteur 1)',
                'service_category' => 'consultation',
                'base_price' => 25.00,
                'duration_minutes' => 30,
                'insurance_reimbursement_rate' => 70.00,
            ],
            [
                'service_code' => 'CONS-SP',
                'service_name' => 'Consultation spécialiste (Secteur 1)',
                'service_category' => 'consultation',
                'base_price' => 30.00,
                'duration_minutes' => 30,
                'insurance_reimbursement_rate' => 70.00,
            ],
            [
                'service_code' => 'PROC-001',
                'service_name' => 'Petite intervention',
                'service_category' => 'procedure',
                'base_price' => 120.00,
                'duration_minutes' => 45,
                'requires_room' => true,
                'insurance_reimbursement_rate' => 60.00,
            ],
            [
                'service_code' => 'IMG-ECH',
                'service_name' => 'Échographie',
                'service_category' => 'imaging',
                'base_price' => 80.00,
                'duration_minutes' => 20,
                'insurance_reimbursement_rate' => 70.00,
            ],
        ];

        foreach ($services as $service) {
            ServicePricing::create(array_merge($service, [
                'vat_rate' => $vatRate,
                'currency' => $currency,
                'is_active' => true,
            ]));
        }
    }
}
