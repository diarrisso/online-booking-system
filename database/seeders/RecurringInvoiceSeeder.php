<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Insurance;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\RecurringInvoice;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * RecurringInvoiceSeeder
 *
 * Crée des factures récurrentes réalistes pour le système de cabinet médical.
 * Couvre différents types de récurrence (quotidien, hebdomadaire, mensuel, trimestriel, annuel)
 * et différents scénarios médicaux.
 *
 * Scénarios créés:
 * 1. Traitement chronique mensuel (diabète)
 * 2. Thérapie hebdomadaire (kinésithérapie)
 * 3. Consultation trimestrielle (suivi spécialisé)
 * 4. Bilan de santé annuel (check-up complet)
 * 5. Soins quotidiens (pansements domicile)
 * 6. Psychothérapie bi-hebdomadaire
 * 7. Consultation mensuelle pédiatrique
 * 8. Soins dentaires trimestriels
 * 9. Vaccination annuelle (seniors)
 * 10. Contrôle mensuel (hypertension)
 */
class RecurringInvoiceSeeder extends Seeder
{
    private array $adminUser;

    private array $doctors;

    private array $patients;

    private array $insurances;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🔄 Seeding Recurring Invoices...');

        // Désactiver temporairement les contraintes de clés étrangères
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Nettoyer les données existantes
        DB::table('recurring_invoice_generated')->truncate();
        RecurringInvoice::query()->forceDelete();

        // Réactiver les contraintes
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Charger les données nécessaires
        $this->loadDependencies();

        // Créer les différents scénarios
        $this->createMonthlyChronicTreatment(); // 1. Traitement chronique mensuel
        $this->createWeeklyTherapy(); // 2. Thérapie hebdomadaire
        $this->createQuarterlySpecialistConsultation(); // 3. Consultation trimestrielle
        $this->createAnnualHealthCheckup(); // 4. Bilan annuel
        $this->createDailyHomeCare(); // 5. Soins quotidiens
        $this->createBiweeklyPsychotherapy(); // 6. Psychothérapie bi-hebdomadaire
        $this->createMonthlyPediatricConsultation(); // 7. Consultation pédiatrique mensuelle
        $this->createQuarterlyDentalCare(); // 8. Soins dentaires trimestriels
        $this->createAnnualVaccination(); // 9. Vaccination annuelle
        $this->createMonthlyHypertensionControl(); // 10. Contrôle mensuel hypertension

        // Créer des scénarios avec différents statuts
        $this->createPausedRecurringInvoice(); // Facture en pause
        $this->createCompletedRecurringInvoice(); // Facture complétée
        $this->createCancelledRecurringInvoice(); // Facture annulée

        // Générer quelques factures pour les factures récurrentes actives
        $this->generateHistoricalInvoices();

        $recurringCount = RecurringInvoice::count();
        $generatedCount = DB::table('recurring_invoice_generated')->count();

        $this->command->info("✅ {$recurringCount} factures récurrentes créées");
        $this->command->info("✅ {$generatedCount} factures historiques générées");
    }

    /**
     * Charger les dépendances nécessaires
     */
    private function loadDependencies(): void
    {
        $this->adminUser = User::where('email', 'admin@cabinet.com')->first()->toArray();

        $this->doctors = Doctor::with('user')
            ->limit(5)
            ->get()
            ->toArray();

        $this->patients = Patient::with('user')
            ->limit(15)
            ->get()
            ->toArray();

        $this->insurances = Insurance::limit(5)->get()->toArray();

        if (empty($this->doctors) || empty($this->patients)) {
            $this->command->error('⚠️ Impossible de créer des factures récurrentes: pas de docteurs ou patients');
            exit;
        }
    }

    /**
     * 1. Traitement chronique mensuel (Diabète)
     */
    private function createMonthlyChronicTreatment(): void
    {
        $patient = $this->patients[0];
        $doctor = $this->doctors[0];
        $insurance = $this->insurances[0] ?? null;

        RecurringInvoice::create([
            'patient_id' => $patient['id'],
            'doctor_id' => $doctor['id'],
            'frequency' => 'monthly',
            'interval' => 1,
            'subtotal' => 150.00,
            'tax_rate' => 20.00,
            'discount' => 0,
            'insurance_id' => $insurance['id'] ?? null,
            'insurance_coverage' => $insurance ? 120.00 : 0,
            'description' => 'Traitement mensuel du diabète - Consultation + analyses',
            'notes' => 'Suivi mensuel obligatoire pour diabète de type 2. Inclut consultation et analyses de glycémie.',
            'start_date' => now()->subMonths(6),
            'end_date' => now()->addYear(),
            'next_generation_date' => now()->addMonth(),
            'status' => 'active',
            'max_occurrences' => 18, // 18 mois de traitement
            'generated_count' => 0,
            'auto_send_email' => true,
            'auto_send_sms' => false,
            'created_by' => $this->adminUser['id'],
        ]);
    }

    /**
     * 2. Thérapie hebdomadaire (Kinésithérapie)
     */
    private function createWeeklyTherapy(): void
    {
        $patient = $this->patients[1];
        $doctor = $this->doctors[1] ?? $this->doctors[0];
        $insurance = $this->insurances[1] ?? null;

        RecurringInvoice::create([
            'patient_id' => $patient['id'],
            'doctor_id' => $doctor['id'],
            'frequency' => 'weekly',
            'interval' => 1,
            'subtotal' => 60.00,
            'tax_rate' => 20.00,
            'discount' => 5.00,
            'insurance_id' => $insurance['id'] ?? null,
            'insurance_coverage' => $insurance ? 50.00 : 0,
            'description' => 'Séance de kinésithérapie hebdomadaire',
            'notes' => 'Programme de rééducation suite à chirurgie du genou. 12 séances prescrites.',
            'start_date' => now()->subWeeks(4),
            'end_date' => now()->addWeeks(8),
            'next_generation_date' => now()->addWeek(),
            'status' => 'active',
            'max_occurrences' => 12,
            'generated_count' => 0,
            'auto_send_email' => true,
            'auto_send_sms' => true,
            'created_by' => $this->adminUser['id'],
        ]);
    }

    /**
     * 3. Consultation trimestrielle spécialisée (Cardiologie)
     */
    private function createQuarterlySpecialistConsultation(): void
    {
        $patient = $this->patients[2];
        $doctor = $this->doctors[2] ?? $this->doctors[0];
        $insurance = $this->insurances[2] ?? null;

        RecurringInvoice::create([
            'patient_id' => $patient['id'],
            'doctor_id' => $doctor['id'],
            'frequency' => 'quarterly',
            'interval' => 1,
            'subtotal' => 200.00,
            'tax_rate' => 20.00,
            'discount' => 0,
            'insurance_id' => $insurance['id'] ?? null,
            'insurance_coverage' => $insurance ? 150.00 : 0,
            'description' => 'Consultation cardiologique trimestrielle',
            'notes' => 'Suivi trimestriel post-infarctus. Inclut ECG et consultation spécialisée.',
            'start_date' => now()->subMonths(3),
            'end_date' => now()->addYears(2),
            'next_generation_date' => now()->addMonths(3),
            'status' => 'active',
            'max_occurrences' => 8, // 2 ans de suivi
            'generated_count' => 0,
            'auto_send_email' => true,
            'auto_send_sms' => false,
            'created_by' => $this->adminUser['id'],
        ]);
    }

    /**
     * 4. Bilan de santé annuel (Check-up complet)
     */
    private function createAnnualHealthCheckup(): void
    {
        $patient = $this->patients[3];
        $doctor = $this->doctors[0];
        $insurance = $this->insurances[0] ?? null;

        RecurringInvoice::create([
            'patient_id' => $patient['id'],
            'doctor_id' => $doctor['id'],
            'frequency' => 'yearly',
            'interval' => 1,
            'subtotal' => 500.00,
            'tax_rate' => 20.00,
            'discount' => 50.00,
            'insurance_id' => $insurance['id'] ?? null,
            'insurance_coverage' => $insurance ? 350.00 : 0,
            'description' => 'Bilan de santé annuel complet',
            'notes' => 'Check-up annuel incluant: analyses sanguines complètes, ECG, échographie abdominale, consultation approfondie.',
            'start_date' => now()->subYear(),
            'end_date' => null, // Pas de date de fin
            'next_generation_date' => now()->addYear(),
            'status' => 'active',
            'max_occurrences' => null, // Illimité
            'generated_count' => 0,
            'auto_send_email' => true,
            'auto_send_sms' => true,
            'created_by' => $this->adminUser['id'],
        ]);
    }

    /**
     * 5. Soins quotidiens à domicile (Pansements)
     */
    private function createDailyHomeCare(): void
    {
        $patient = $this->patients[4];
        $doctor = $this->doctors[1] ?? $this->doctors[0];
        $insurance = $this->insurances[1] ?? null;

        RecurringInvoice::create([
            'patient_id' => $patient['id'],
            'doctor_id' => $doctor['id'],
            'frequency' => 'daily',
            'interval' => 1,
            'subtotal' => 35.00,
            'tax_rate' => 20.00,
            'discount' => 0,
            'insurance_id' => $insurance['id'] ?? null,
            'insurance_coverage' => $insurance ? 30.00 : 0,
            'description' => 'Soins infirmiers quotidiens à domicile',
            'notes' => 'Pansement quotidien pour plaie post-opératoire. Durée estimée: 14 jours.',
            'start_date' => now()->subDays(3),
            'end_date' => now()->addDays(11),
            'next_generation_date' => now()->addDay(),
            'status' => 'active',
            'max_occurrences' => 14,
            'generated_count' => 0,
            'auto_send_email' => false,
            'auto_send_sms' => false,
            'created_by' => $this->adminUser['id'],
        ]);
    }

    /**
     * 6. Psychothérapie bi-hebdomadaire
     */
    private function createBiweeklyPsychotherapy(): void
    {
        $patient = $this->patients[5];
        $doctor = $this->doctors[2] ?? $this->doctors[0];
        $insurance = $this->insurances[2] ?? null;

        RecurringInvoice::create([
            'patient_id' => $patient['id'],
            'doctor_id' => $doctor['id'],
            'frequency' => 'biweekly',
            'interval' => 1,
            'subtotal' => 80.00,
            'tax_rate' => 20.00,
            'discount' => 0,
            'insurance_id' => $insurance['id'] ?? null,
            'insurance_coverage' => $insurance ? 40.00 : 0,
            'description' => 'Séance de psychothérapie (2 fois par semaine)',
            'notes' => 'Thérapie cognitivo-comportementale. Programme de 6 mois recommandé.',
            'start_date' => now()->subMonths(2),
            'end_date' => now()->addMonths(4),
            'next_generation_date' => now()->addWeeks(2),
            'status' => 'active',
            'max_occurrences' => 48, // 6 mois x 8 séances/mois
            'generated_count' => 0,
            'auto_send_email' => true,
            'auto_send_sms' => false,
            'created_by' => $this->adminUser['id'],
        ]);
    }

    /**
     * 7. Consultation pédiatrique mensuelle
     */
    private function createMonthlyPediatricConsultation(): void
    {
        $patient = $this->patients[6];
        $doctor = $this->doctors[0];
        $insurance = $this->insurances[0] ?? null;

        RecurringInvoice::create([
            'patient_id' => $patient['id'],
            'doctor_id' => $doctor['id'],
            'frequency' => 'monthly',
            'interval' => 1,
            'subtotal' => 70.00,
            'tax_rate' => 20.00,
            'discount' => 0,
            'insurance_id' => $insurance['id'] ?? null,
            'insurance_coverage' => $insurance ? 60.00 : 0,
            'description' => 'Suivi pédiatrique mensuel (nourrisson)',
            'notes' => 'Suivi de croissance et développement pour bébé de 0-12 mois.',
            'start_date' => now()->subMonths(3),
            'end_date' => now()->addMonths(9),
            'next_generation_date' => now()->addMonth(),
            'status' => 'active',
            'max_occurrences' => 12,
            'generated_count' => 0,
            'auto_send_email' => true,
            'auto_send_sms' => true,
            'created_by' => $this->adminUser['id'],
        ]);
    }

    /**
     * 8. Soins dentaires trimestriels
     */
    private function createQuarterlyDentalCare(): void
    {
        $patient = $this->patients[7];
        $doctor = $this->doctors[1] ?? $this->doctors[0];
        $insurance = $this->insurances[1] ?? null;

        RecurringInvoice::create([
            'patient_id' => $patient['id'],
            'doctor_id' => $doctor['id'],
            'frequency' => 'quarterly',
            'interval' => 1,
            'subtotal' => 120.00,
            'tax_rate' => 20.00,
            'discount' => 10.00,
            'insurance_id' => $insurance['id'] ?? null,
            'insurance_coverage' => $insurance ? 80.00 : 0,
            'description' => 'Contrôle dentaire trimestriel',
            'notes' => 'Détartrage et contrôle dentaire. Programme de prévention.',
            'start_date' => now()->subMonths(6),
            'end_date' => now()->addYears(3),
            'next_generation_date' => now()->addMonths(3),
            'status' => 'active',
            'max_occurrences' => null,
            'generated_count' => 0,
            'auto_send_email' => true,
            'auto_send_sms' => false,
            'created_by' => $this->adminUser['id'],
        ]);
    }

    /**
     * 9. Vaccination annuelle (Seniors)
     */
    private function createAnnualVaccination(): void
    {
        $patient = $this->patients[8];
        $doctor = $this->doctors[0];
        $insurance = $this->insurances[0] ?? null;

        RecurringInvoice::create([
            'patient_id' => $patient['id'],
            'doctor_id' => $doctor['id'],
            'frequency' => 'yearly',
            'interval' => 1,
            'subtotal' => 45.00,
            'tax_rate' => 20.00,
            'discount' => 0,
            'insurance_id' => $insurance['id'] ?? null,
            'insurance_coverage' => $insurance ? 45.00 : 0, // Remboursé à 100%
            'description' => 'Vaccination antigrippale annuelle',
            'notes' => 'Vaccination recommandée pour les personnes de plus de 65 ans.',
            'start_date' => now()->subYear(),
            'end_date' => null,
            'next_generation_date' => now()->addYear(),
            'status' => 'active',
            'max_occurrences' => null,
            'generated_count' => 0,
            'auto_send_email' => true,
            'auto_send_sms' => true,
            'created_by' => $this->adminUser['id'],
        ]);
    }

    /**
     * 10. Contrôle mensuel hypertension
     */
    private function createMonthlyHypertensionControl(): void
    {
        $patient = $this->patients[9];
        $doctor = $this->doctors[2] ?? $this->doctors[0];
        $insurance = $this->insurances[2] ?? null;

        RecurringInvoice::create([
            'patient_id' => $patient['id'],
            'doctor_id' => $doctor['id'],
            'frequency' => 'monthly',
            'interval' => 1,
            'subtotal' => 90.00,
            'tax_rate' => 20.00,
            'discount' => 0,
            'insurance_id' => $insurance['id'] ?? null,
            'insurance_coverage' => $insurance ? 70.00 : 0,
            'description' => 'Contrôle mensuel de la tension artérielle',
            'notes' => 'Suivi de l\'hypertension artérielle avec ajustement du traitement si nécessaire.',
            'start_date' => now()->subMonths(4),
            'end_date' => now()->addMonths(8),
            'next_generation_date' => now()->addMonth(),
            'status' => 'active',
            'max_occurrences' => 12,
            'generated_count' => 0,
            'auto_send_email' => true,
            'auto_send_sms' => false,
            'created_by' => $this->adminUser['id'],
        ]);
    }

    /**
     * Créer une facture récurrente en pause
     */
    private function createPausedRecurringInvoice(): void
    {
        $patient = $this->patients[10] ?? $this->patients[0];
        $doctor = $this->doctors[0];
        $insurance = $this->insurances[0] ?? null;

        RecurringInvoice::create([
            'patient_id' => $patient['id'],
            'doctor_id' => $doctor['id'],
            'frequency' => 'monthly',
            'interval' => 1,
            'subtotal' => 100.00,
            'tax_rate' => 20.00,
            'discount' => 0,
            'insurance_id' => $insurance['id'] ?? null,
            'insurance_coverage' => $insurance ? 80.00 : 0,
            'description' => 'Consultation de suivi mensuelle (EN PAUSE)',
            'notes' => 'Facture mise en pause temporairement à la demande du patient.',
            'start_date' => now()->subMonths(8),
            'end_date' => now()->addYear(),
            'next_generation_date' => now()->addMonth(),
            'status' => 'paused',
            'max_occurrences' => 12,
            'generated_count' => 3, // 3 factures déjà générées avant la pause
            'auto_send_email' => true,
            'auto_send_sms' => false,
            'created_by' => $this->adminUser['id'],
        ]);
    }

    /**
     * Créer une facture récurrente complétée
     */
    private function createCompletedRecurringInvoice(): void
    {
        $patient = $this->patients[11] ?? $this->patients[1];
        $doctor = $this->doctors[1] ?? $this->doctors[0];
        $insurance = $this->insurances[1] ?? null;

        RecurringInvoice::create([
            'patient_id' => $patient['id'],
            'doctor_id' => $doctor['id'],
            'frequency' => 'weekly',
            'interval' => 1,
            'subtotal' => 75.00,
            'tax_rate' => 20.00,
            'discount' => 0,
            'insurance_id' => $insurance['id'] ?? null,
            'insurance_coverage' => $insurance ? 60.00 : 0,
            'description' => 'Programme de rééducation (TERMINÉ)',
            'notes' => 'Programme de 10 séances complété avec succès.',
            'start_date' => now()->subMonths(3),
            'end_date' => now()->subWeek(),
            'next_generation_date' => now()->subWeek(),
            'last_generated_at' => now()->subWeek(),
            'status' => 'completed',
            'max_occurrences' => 10,
            'generated_count' => 10, // Toutes les factures générées
            'auto_send_email' => true,
            'auto_send_sms' => true,
            'created_by' => $this->adminUser['id'],
        ]);
    }

    /**
     * Créer une facture récurrente annulée
     */
    private function createCancelledRecurringInvoice(): void
    {
        $patient = $this->patients[12] ?? $this->patients[2];
        $doctor = $this->doctors[2] ?? $this->doctors[0];
        $insurance = $this->insurances[2] ?? null;

        RecurringInvoice::create([
            'patient_id' => $patient['id'],
            'doctor_id' => $doctor['id'],
            'frequency' => 'monthly',
            'interval' => 2, // Tous les 2 mois
            'subtotal' => 180.00,
            'tax_rate' => 20.00,
            'discount' => 0,
            'insurance_id' => $insurance['id'] ?? null,
            'insurance_coverage' => $insurance ? 120.00 : 0,
            'description' => 'Suivi spécialisé bi-mensuel (ANNULÉ)',
            'notes' => 'Facture annulée suite au déménagement du patient.',
            'start_date' => now()->subMonths(5),
            'end_date' => now()->addMonths(7),
            'next_generation_date' => now()->addMonths(2),
            'last_generated_at' => now()->subMonth(),
            'status' => 'cancelled',
            'max_occurrences' => 6,
            'generated_count' => 2, // Seulement 2 factures générées avant annulation
            'auto_send_email' => true,
            'auto_send_sms' => false,
            'created_by' => $this->adminUser['id'],
        ]);
    }

    /**
     * Générer des factures historiques pour simuler l'utilisation passée
     */
    private function generateHistoricalInvoices(): void
    {
        $this->command->info('📄 Génération des factures historiques...');

        // Récupérer toutes les factures récurrentes actives
        $activeRecurring = RecurringInvoice::where('status', 'active')
            ->whereNotNull('start_date')
            ->where('start_date', '<=', now())
            ->get();

        foreach ($activeRecurring as $recurring) {
            // Générer 1 à 3 factures historiques selon la fréquence
            $numToGenerate = match ($recurring->frequency) {
                'daily' => 3, // 3 derniers jours
                'weekly' => 2, // 2 dernières semaines
                'biweekly' => 2, // 2 dernières bi-semaines
                'monthly' => 3, // 3 derniers mois
                'quarterly' => 1, // 1 dernier trimestre
                'yearly' => 1, // 1 dernière année
                default => 2,
            };

            for ($i = 0; $i < $numToGenerate; $i++) {
                // Calculer la date de génération (dans le passé)
                $generationDate = match ($recurring->frequency) {
                    'daily' => now()->subDays($numToGenerate - $i),
                    'weekly' => now()->subWeeks($numToGenerate - $i),
                    'biweekly' => now()->subWeeks(($numToGenerate - $i) * 2),
                    'monthly' => now()->subMonths($numToGenerate - $i),
                    'quarterly' => now()->subMonths(($numToGenerate - $i) * 3),
                    'yearly' => now()->subYears($numToGenerate - $i),
                    default => now()->subMonths($numToGenerate - $i),
                };

                // Ne pas générer si avant la date de début
                if ($generationDate->lt($recurring->start_date)) {
                    continue;
                }

                // Créer la facture
                $invoice = Invoice::create([
                    'patient_id' => $recurring->patient_id,
                    'doctor_id' => $recurring->doctor_id,
                    'subtotal' => $recurring->subtotal,
                    'tax_rate' => $recurring->tax_rate,
                    'discount' => $recurring->discount,
                    'insurance_id' => $recurring->insurance_id,
                    'insurance_coverage' => $recurring->insurance_coverage,
                    'issue_date' => $generationDate,
                    'due_date' => $generationDate->copy()->addDays(30),
                    'payment_status' => fake()->randomElement(['paid', 'pending', 'overdue']),
                    'notes' => $recurring->notes."\n\n(Facture récurrente: {$recurring->recurring_number})",
                    'created_by' => $recurring->created_by,
                ]);

                // Lier à la facture récurrente
                DB::table('recurring_invoice_generated')->insert([
                    'recurring_invoice_id' => $recurring->id,
                    'invoice_id' => $invoice->id,
                    'generation_date' => $generationDate,
                    'created_at' => $generationDate,
                    'updated_at' => $generationDate,
                ]);

                // Incrémenter le compteur
                $recurring->increment('generated_count');
            }

            // Mettre à jour la date de dernière génération
            $recurring->update([
                'last_generated_at' => now()->subDays(1),
            ]);
        }

        // Générer également quelques factures pour la facture complétée
        $completedRecurring = RecurringInvoice::where('status', 'completed')->first();
        if ($completedRecurring) {
            for ($i = 0; $i < $completedRecurring->max_occurrences; $i++) {
                $generationDate = $completedRecurring->start_date->copy()->addWeeks($i);

                $invoice = Invoice::create([
                    'patient_id' => $completedRecurring->patient_id,
                    'doctor_id' => $completedRecurring->doctor_id,
                    'subtotal' => $completedRecurring->subtotal,
                    'tax_rate' => $completedRecurring->tax_rate,
                    'discount' => $completedRecurring->discount,
                    'insurance_id' => $completedRecurring->insurance_id,
                    'insurance_coverage' => $completedRecurring->insurance_coverage,
                    'issue_date' => $generationDate,
                    'due_date' => $generationDate->copy()->addDays(30),
                    'payment_status' => 'paid', // Toutes payées car complété
                    'notes' => $completedRecurring->notes."\n\n(Facture récurrente: {$completedRecurring->recurring_number})",
                    'created_by' => $completedRecurring->created_by,
                ]);

                DB::table('recurring_invoice_generated')->insert([
                    'recurring_invoice_id' => $completedRecurring->id,
                    'invoice_id' => $invoice->id,
                    'generation_date' => $generationDate,
                    'created_at' => $generationDate,
                    'updated_at' => $generationDate,
                ]);
            }
        }

        // Générer quelques factures pour la facture annulée (avant annulation)
        $cancelledRecurring = RecurringInvoice::where('status', 'cancelled')->first();
        if ($cancelledRecurring && $cancelledRecurring->generated_count > 0) {
            for ($i = 0; $i < $cancelledRecurring->generated_count; $i++) {
                $generationDate = $cancelledRecurring->start_date->copy()->addMonths($i * 2);

                $invoice = Invoice::create([
                    'patient_id' => $cancelledRecurring->patient_id,
                    'doctor_id' => $cancelledRecurring->doctor_id,
                    'subtotal' => $cancelledRecurring->subtotal,
                    'tax_rate' => $cancelledRecurring->tax_rate,
                    'discount' => $cancelledRecurring->discount,
                    'insurance_id' => $cancelledRecurring->insurance_id,
                    'insurance_coverage' => $cancelledRecurring->insurance_coverage,
                    'issue_date' => $generationDate,
                    'due_date' => $generationDate->copy()->addDays(30),
                    'payment_status' => 'paid',
                    'notes' => $cancelledRecurring->notes."\n\n(Facture récurrente: {$cancelledRecurring->recurring_number})",
                    'created_by' => $cancelledRecurring->created_by,
                ]);

                DB::table('recurring_invoice_generated')->insert([
                    'recurring_invoice_id' => $cancelledRecurring->id,
                    'invoice_id' => $invoice->id,
                    'generation_date' => $generationDate,
                    'created_at' => $generationDate,
                    'updated_at' => $generationDate,
                ]);
            }
        }
    }
}
