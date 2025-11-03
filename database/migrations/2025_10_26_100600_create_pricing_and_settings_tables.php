<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Système de tarification et settings globaux
     */
    public function up(): void
    {
        // Settings globaux de l'application
        Schema::create('application_settings', function (Blueprint $table) {
            $table->id();
            $table->enum('facility_type', ['clinic', 'private_practice'])->default('private_practice');
            $table->string('facility_name');
            $table->string('country_code', 2)->default('DE')->comment('Code pays ISO');
            $table->string('currency', 3)->default('EUR')->comment('Code devise ISO');
            $table->string('timezone')->default('Europe/Berlin');
            $table->string('language', 5)->default('de')->comment('Langue par défaut');
            $table->json('enabled_languages')->nullable()->comment('Langues activées (["de", "fr", "en"])');
            $table->decimal('default_vat_rate', 5, 2)->default(19.00)->comment('Taux TVA par défaut (%)');
            $table->json('vat_rates')->nullable()->comment('Taux TVA multiples');
            $table->boolean('enable_hospitalizations')->default(false)->comment('Activer gestion hospitalisations');
            $table->boolean('enable_operating_rooms')->default(false)->comment('Activer salles opération');
            $table->boolean('enable_delivery_rooms')->default(false)->comment('Activer salles accouchement');
            $table->boolean('enable_emergency_rooms')->default(false)->comment('Activer service urgences');
            $table->boolean('enable_german_insurance')->default(false)->comment('Activer assurance allemande');
            $table->boolean('enable_inventory')->default(false)->comment('Activer gestion inventaire');
            $table->boolean('auto_invoice_generation')->default(true)->comment('Génération auto factures');
            $table->boolean('require_payment_before_consultation')->default(false);
            $table->integer('appointment_duration_default')->default(30)->comment('Durée RDV par défaut (minutes)');
            $table->integer('max_appointments_per_day')->nullable();
            $table->json('business_hours')->nullable()->comment('Heures ouverture par défaut');
            $table->json('metadata')->nullable();
            $table->timestamps();
        });

        // Tarification par type de rendez-vous/opération
        Schema::create('service_pricing', function (Blueprint $table) {
            $table->id();
            $table->string('service_code', 50)->unique()->comment('Code unique du service');
            $table->string('service_name');
            $table->text('description')->nullable();
            $table->enum('service_category', [
                'consultation',         // Consultation
                'procedure',           // Procédure/Acte
                'surgery',            // Chirurgie
                'delivery',           // Accouchement
                'emergency',          // Urgence
                'hospitalization',    // Hospitalisation
                'imaging',            // Imagerie
                'laboratory',         // Laboratoire
                'other'
            ]);
            $table->decimal('base_price', 10, 2)->comment('Prix de base HT');
            $table->decimal('vat_rate', 5, 2)->comment('Taux TVA (%)');
            $table->decimal('price_with_vat', 10, 2)->comment('Prix TTC');
            $table->string('currency', 3)->default('EUR');
            $table->integer('duration_minutes')->nullable()->comment('Durée estimée');
            $table->boolean('requires_room')->default(false);
            $table->boolean('requires_anesthesia')->default(false);
            $table->json('included_items')->nullable()->comment('Éléments inclus dans le prix');
            $table->json('additional_costs')->nullable()->comment('Coûts additionnels possibles');
            $table->decimal('insurance_reimbursement_rate', 5, 2)->nullable()->comment('% remboursement assurance');
            $table->string('goe_code')->nullable()->comment('Code GOÄ (Allemagne)');
            $table->string('ebm_code')->nullable()->comment('Code EBM (Allemagne)');
            $table->boolean('is_active')->default(true);
            $table->date('valid_from')->nullable();
            $table->date('valid_until')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('service_category');
            $table->index('is_active');
        });

        // Liaison entre types de rendez-vous et tarification
        Schema::create('appointment_type_pricing', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_type_id')->constrained('appointment_types')->onDelete('cascade');
            $table->foreignId('service_pricing_id')->constrained('service_pricing')->onDelete('cascade');
            $table->boolean('is_default')->default(false)->comment('Tarif par défaut pour ce type');
            $table->decimal('quantity', 8, 2)->default(1)->comment('Quantité/Multiplicateur');
            $table->timestamps();

            $table->unique(['appointment_type_id', 'service_pricing_id'], 'apt_type_pricing_unique');
        });

        // Tarification spéciale par médecin (override)
        Schema::create('doctor_pricing_overrides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('doctors')->onDelete('cascade');
            $table->foreignId('service_pricing_id')->constrained('service_pricing')->onDelete('cascade');
            $table->decimal('custom_price', 10, 2)->comment('Prix personnalisé HT');
            $table->decimal('custom_vat_rate', 5, 2)->nullable();
            $table->text('reason')->nullable();
            $table->date('valid_from')->nullable();
            $table->date('valid_until')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['doctor_id', 'service_pricing_id']);
        });

        // Packages/Forfaits (combinaisons de services)
        Schema::create('service_packages', function (Blueprint $table) {
            $table->id();
            $table->string('package_code', 50)->unique();
            $table->string('package_name');
            $table->text('description')->nullable();
            $table->enum('package_type', [
                'checkup',             // Bilan de santé
                'maternity',           // Package maternité
                'surgery',             // Package chirurgie
                'subscription',        // Abonnement
                'other'
            ]);
            $table->decimal('total_price', 10, 2)->comment('Prix total HT');
            $table->decimal('vat_rate', 5, 2);
            $table->decimal('price_with_vat', 10, 2);
            $table->decimal('discount_percentage', 5, 2)->nullable()->comment('Remise par rapport aux prix individuels');
            $table->integer('validity_days')->nullable()->comment('Validité du package');
            $table->json('included_services')->comment('Services inclus dans le package');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        // Remises et promotions
        Schema::create('pricing_discounts', function (Blueprint $table) {
            $table->id();
            $table->string('discount_code', 50)->unique();
            $table->string('discount_name');
            $table->text('description')->nullable();
            $table->enum('discount_type', [
                'percentage',          // Pourcentage
                'fixed_amount',       // Montant fixe
                'buy_x_get_y'        // Achetez X obtenez Y
            ]);
            $table->decimal('discount_value', 10, 2);
            $table->decimal('minimum_amount', 10, 2)->nullable()->comment('Montant minimum pour bénéficier');
            $table->integer('max_uses')->nullable()->comment('Nombre max d\'utilisations');
            $table->integer('uses_count')->default(0);
            $table->date('valid_from');
            $table->date('valid_until');
            $table->json('applicable_services')->nullable()->comment('Services éligibles');
            $table->json('applicable_categories')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index('discount_code');
            $table->index(['valid_from', 'valid_until']);
        });

        // Historique des changements de prix
        Schema::create('pricing_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_pricing_id')->constrained('service_pricing')->onDelete('cascade');
            $table->decimal('old_price', 10, 2);
            $table->decimal('new_price', 10, 2);
            $table->decimal('old_vat_rate', 5, 2);
            $table->decimal('new_vat_rate', 5, 2);
            $table->foreignId('changed_by')->constrained('users');
            $table->text('change_reason')->nullable();
            $table->timestamp('changed_at');

            $table->index('service_pricing_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pricing_history');
        Schema::dropIfExists('pricing_discounts');
        Schema::dropIfExists('service_packages');
        Schema::dropIfExists('doctor_pricing_overrides');
        Schema::dropIfExists('appointment_type_pricing');
        Schema::dropIfExists('service_pricing');
        Schema::dropIfExists('application_settings');
    }
};
