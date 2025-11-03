<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Table des compagnies d'assurance (GKV et PKV)
        Schema::create('insurance_companies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['gkv', 'pkv'])->comment('GKV = Public, PKV = Private');
            $table->string('ik_number', 20)->unique()->nullable()->comment('Institutionskennzeichen');
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('api_endpoint')->nullable();
            $table->string('country', 2)->default('DE');
            $table->boolean('is_active')->default(true);
            $table->json('metadata')->nullable()->comment('Additional data like API keys, settings');
            $table->timestamps();
            $table->softDeletes();

            $table->index('type');
            $table->index('is_active');
        });

        // Assurance allemande du patient (GKV/PKV)
        Schema::create('patient_german_insurance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->foreignId('insurance_company_id')->constrained('insurance_companies')->onDelete('cascade');
            $table->string('insurance_number', 50)->comment('Numéro d\'assuré');
            $table->enum('insurance_type', ['gkv', 'pkv']);
            $table->string('egk_card_number', 50)->nullable()->comment('Numéro carte eGK (elektronische Gesundheitskarte)');
            $table->date('valid_from');
            $table->date('valid_until')->nullable();
            $table->boolean('is_primary')->default(true)->comment('Primary insurance');
            $table->decimal('coverage_percentage', 5, 2)->default(100.00)->comment('% de couverture');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['patient_id', 'is_primary']);
            $table->index('insurance_type');
        });

        // Catalogues de tarification (GOÄ, EBM)
        Schema::create('german_fee_catalogs', function (Blueprint $table) {
            $table->id();
            $table->enum('catalog_type', ['goe', 'ebm'])->comment('GOÄ = Private, EBM = Public');
            $table->string('code', 20)->comment('Code de la prestation (ex: 1, 5, 250)');
            $table->string('description');
            $table->text('long_description')->nullable();
            $table->decimal('base_points', 10, 2)->comment('Points de base');
            $table->decimal('euro_value', 10, 2)->comment('Valeur en euros (1 point = X euros)');
            $table->decimal('min_multiplier', 5, 2)->default(1.0)->comment('Multiplicateur minimum');
            $table->decimal('max_multiplier', 5, 2)->default(3.5)->comment('Multiplicateur maximum');
            $table->string('category')->nullable()->comment('Catégorie (consultation, chirurgie, etc.)');
            $table->date('valid_from');
            $table->date('valid_until')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['catalog_type', 'code', 'valid_from']);
            $table->index(['catalog_type', 'is_active']);
        });

        // Factures vers assurances
        Schema::create('insurance_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->foreignId('insurance_company_id')->constrained('insurance_companies')->onDelete('cascade');
            $table->foreignId('invoice_id')->nullable()->constrained('invoices')->onDelete('set null');
            $table->string('reference_number')->unique();
            $table->enum('catalog_type', ['goe', 'ebm']);
            $table->decimal('total_amount', 10, 2);
            $table->decimal('insurance_covered', 10, 2)->comment('Montant couvert par assurance');
            $table->decimal('patient_copay', 10, 2)->default(0)->comment('Participation patient');
            $table->date('submission_date')->nullable();
            $table->enum('status', ['draft', 'submitted', 'accepted', 'rejected', 'paid', 'partially_paid'])->default('draft');
            $table->string('xdt_file_path')->nullable()->comment('Chemin fichier xDT généré');
            $table->string('response_file_path')->nullable()->comment('Réponse de l\'assurance');
            $table->text('rejection_reason')->nullable();
            $table->date('payment_date')->nullable();
            $table->json('items')->comment('Lignes de facturation avec codes catalog');
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['patient_id', 'status']);
            $table->index('submission_date');
            $table->index('status');
        });

        // Historique des transmissions xDT
        Schema::create('xdt_transmissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('insurance_invoice_id')->constrained('insurance_invoices')->onDelete('cascade');
            $table->enum('direction', ['outgoing', 'incoming'])->comment('Envoi ou réception');
            $table->enum('file_type', ['bdt', 'adt', 'gdt', 'ldt'])->comment('Type de fichier xDT');
            $table->string('file_path');
            $table->integer('file_size')->comment('Taille en bytes');
            $table->string('checksum', 64)->comment('SHA256 du fichier');
            $table->timestamp('transmitted_at');
            $table->enum('status', ['pending', 'sent', 'received', 'error'])->default('pending');
            $table->text('error_message')->nullable();
            $table->timestamps();

            $table->index(['insurance_invoice_id', 'direction']);
            $table->index('transmitted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('xdt_transmissions');
        Schema::dropIfExists('insurance_invoices');
        Schema::dropIfExists('german_fee_catalogs');
        Schema::dropIfExists('patient_german_insurance');
        Schema::dropIfExists('insurance_companies');
    }
};
