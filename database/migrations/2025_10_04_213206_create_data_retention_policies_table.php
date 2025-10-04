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
        Schema::create('data_retention_policies', function (Blueprint $table) {
            $table->id();

            // Type de données concerné
            $table->enum('data_type', [
                'medical_records',      // Dossiers médicaux
                'prescriptions',        // Ordonnances
                'lab_results',          // Résultats d'analyses
                'invoices',             // Factures
                'appointments',         // Rendez-vous
                'images',               // Images médicales
                'documents',            // Documents scannés
                'consent_forms',        // Formulaires de consentement
                'access_logs',          // Logs d'accès
                'communications',       // Communications patient
                'insurance_data',       // Données assurance
                'payment_data',         // Données de paiement
                'custom'                // Personnalisé
            ]);
            $table->string('custom_data_type')->nullable();

            // Durée de conservation
            $table->string('name'); // Ex: "Dossiers médicaux actifs"
            $table->text('description')->nullable();
            $table->integer('retention_period_months'); // Durée en mois
            $table->integer('retention_period_years')->virtualAs('retention_period_months / 12');

            // Base légale
            $table->enum('legal_basis', [
                'legal_obligation',     // Obligation légale
                'contract',             // Exécution d'un contrat
                'consent',              // Consentement
                'legitimate_interest',  // Intérêt légitime
                'public_interest',      // Intérêt public
                'vital_interest'        // Intérêt vital
            ])->default('legal_obligation');
            $table->text('legal_reference')->nullable(); // Référence légale (ex: "Article L1111-8 CSP")

            // Action à l'expiration
            $table->enum('expiry_action', [
                'delete',               // Suppression définitive
                'anonymize',            // Anonymisation
                'archive',              // Archivage (accès restreint)
                'review',               // Révision manuelle
                'transfer'              // Transfert vers archive externe
            ])->default('review');

            // Conditions spéciales
            $table->boolean('applies_to_minors')->default(false);
            $table->boolean('applies_to_deceased')->default(false);
            $table->integer('deceased_retention_extension_months')->nullable();

            // Exceptions
            $table->text('exceptions')->nullable(); // Cas où la politique ne s'applique pas
            $table->boolean('legal_hold_override')->default(false); // Conservation légale force

            // Automatisation
            $table->boolean('auto_delete_enabled')->default(false);
            $table->boolean('auto_anonymize_enabled')->default(false);
            $table->integer('warning_days_before_expiry')->default(30);
            $table->boolean('notify_patient')->default(true);
            $table->boolean('notify_admin')->default(true);

            // Archivage
            $table->string('archive_location')->nullable(); // Localisation archives
            $table->enum('archive_format', [
                'encrypted_database',
                'encrypted_files',
                'physical_archive',
                'external_service'
            ])->nullable();

            // Audit et traçabilité
            $table->integer('items_affected_count')->default(0);
            $table->timestamp('last_enforcement_at')->nullable(); // Dernière application
            $table->integer('items_deleted_count')->default(0);
            $table->integer('items_anonymized_count')->default(0);
            $table->integer('items_archived_count')->default(0);

            // Conformité RGPD
            $table->boolean('gdpr_compliant')->default(true);
            $table->text('gdpr_notes')->nullable();
            $table->boolean('requires_dpo_approval')->default(false); // Approbation DPO
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();

            // Activation
            $table->boolean('is_active')->default(true);
            $table->date('effective_from')->nullable();
            $table->date('effective_until')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('data_type');
            $table->index('is_active');
            $table->index(['effective_from', 'effective_until']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_retention_policies');
    }
};
