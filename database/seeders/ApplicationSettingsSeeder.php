<?php

namespace Database\Seeders;

use App\Models\ApplicationSettings;
use Illuminate\Database\Seeder;

class ApplicationSettingsSeeder extends Seeder
{
    /**
     * Run the database seeder.
     * Crée les settings par défaut selon le pays
     */
    public function run(): void
    {
        // Déterminer le pays depuis l'environnement (par défaut Allemagne)
        $countryCode = env('APP_COUNTRY', 'DE');

        // Configuration pour l'Allemagne (Cabinet médical)
        if ($countryCode === 'DE') {
            ApplicationSettings::create([
                'facility_type' => 'private_practice',
                'facility_name' => env('APP_NAME', 'Cabinet Médical'),
                'country_code' => 'DE',
                'currency' => 'EUR',
                'timezone' => 'Europe/Berlin',
                'language' => 'de',
                'enabled_languages' => ['de', 'fr', 'en'],
                'default_vat_rate' => 19.00, // TVA allemande
                'vat_rates' => [
                    'default' => 19.00,
                    'reduced' => 7.00, // Taux réduit pour certains services médicaux
                    'medical_devices' => 19.00,
                    'medications' => 7.00,
                ],
                'enable_hospitalizations' => false,
                'enable_operating_rooms' => false,
                'enable_delivery_rooms' => false,
                'enable_emergency_rooms' => false,
                'enable_german_insurance' => true, // Activer pour l'Allemagne
                'enable_inventory' => false,
                'auto_invoice_generation' => true,
                'require_payment_before_consultation' => false,
                'appointment_duration_default' => 30,
                'max_appointments_per_day' => 40,
                'business_hours' => [
                    'monday' => ['is_open' => true, 'start' => '08:00', 'end' => '18:00'],
                    'tuesday' => ['is_open' => true, 'start' => '08:00', 'end' => '18:00'],
                    'wednesday' => ['is_open' => true, 'start' => '08:00', 'end' => '13:00'],
                    'thursday' => ['is_open' => true, 'start' => '08:00', 'end' => '18:00'],
                    'friday' => ['is_open' => true, 'start' => '08:00', 'end' => '16:00'],
                    'saturday' => ['is_open' => false],
                    'sunday' => ['is_open' => false],
                ],
                'metadata' => [
                    'setup_country' => 'Germany',
                    'setup_type' => 'private_practice',
                    'setup_date' => now()->toIso8601String(),
                ],
            ]);
        }
        // Configuration pour la Guinée (Clinique)
        elseif ($countryCode === 'GN') {
            ApplicationSettings::create([
                'facility_type' => 'clinic',
                'facility_name' => env('APP_NAME', 'Clinique Médicale'),
                'country_code' => 'GN',
                'currency' => 'GNF', // Franc guinéen
                'timezone' => 'Africa/Conakry',
                'language' => 'fr',
                'enabled_languages' => ['fr', 'en'],
                'default_vat_rate' => 18.00, // TVA guinéenne
                'vat_rates' => [
                    'default' => 18.00,
                    'medical_services' => 0.00, // Services médicaux souvent exonérés
                ],
                'enable_hospitalizations' => true,
                'enable_operating_rooms' => true,
                'enable_delivery_rooms' => true,
                'enable_emergency_rooms' => true,
                'enable_german_insurance' => false,
                'enable_inventory' => true,
                'auto_invoice_generation' => true,
                'require_payment_before_consultation' => true, // Prépaiement en Guinée
                'appointment_duration_default' => 30,
                'max_appointments_per_day' => null, // Pas de limite
                'business_hours' => [
                    'monday' => ['is_open' => true, 'start' => '07:00', 'end' => '20:00'],
                    'tuesday' => ['is_open' => true, 'start' => '07:00', 'end' => '20:00'],
                    'wednesday' => ['is_open' => true, 'start' => '07:00', 'end' => '20:00'],
                    'thursday' => ['is_open' => true, 'start' => '07:00', 'end' => '20:00'],
                    'friday' => ['is_open' => true, 'start' => '07:00', 'end' => '20:00'],
                    'saturday' => ['is_open' => true, 'start' => '08:00', 'end' => '14:00'],
                    'sunday' => ['is_open' => false],
                ],
                'metadata' => [
                    'setup_country' => 'Guinea',
                    'setup_type' => 'clinic',
                    'setup_date' => now()->toIso8601String(),
                    'emergency_24_7' => true,
                ],
            ]);
        }
        // Configuration pour la France (Cabinet médical)
        elseif ($countryCode === 'FR') {
            ApplicationSettings::create([
                'facility_type' => 'private_practice',
                'facility_name' => env('APP_NAME', 'Cabinet Médical'),
                'country_code' => 'FR',
                'currency' => 'EUR',
                'timezone' => 'Europe/Paris',
                'language' => 'fr',
                'enabled_languages' => ['fr', 'en'],
                'default_vat_rate' => 20.00, // TVA française
                'vat_rates' => [
                    'default' => 20.00,
                    'reduced' => 5.50, // Taux réduit
                    'medications' => 2.10, // Médicaments remboursables
                ],
                'enable_hospitalizations' => false,
                'enable_operating_rooms' => false,
                'enable_delivery_rooms' => false,
                'enable_emergency_rooms' => false,
                'enable_german_insurance' => false,
                'enable_inventory' => false,
                'auto_invoice_generation' => true,
                'require_payment_before_consultation' => false,
                'appointment_duration_default' => 30,
                'max_appointments_per_day' => 35,
                'business_hours' => [
                    'monday' => ['is_open' => true, 'start' => '09:00', 'end' => '19:00'],
                    'tuesday' => ['is_open' => true, 'start' => '09:00', 'end' => '19:00'],
                    'wednesday' => ['is_open' => true, 'start' => '09:00', 'end' => '12:00'],
                    'thursday' => ['is_open' => true, 'start' => '09:00', 'end' => '19:00'],
                    'friday' => ['is_open' => true, 'start' => '09:00', 'end' => '18:00'],
                    'saturday' => ['is_open' => false],
                    'sunday' => ['is_open' => false],
                ],
                'metadata' => [
                    'setup_country' => 'France',
                    'setup_type' => 'private_practice',
                    'setup_date' => now()->toIso8601String(),
                ],
            ]);
        }

        $this->command->info('✅ Application settings created for '.$countryCode);
    }
}
