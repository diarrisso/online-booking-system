<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_consents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();

            // Type de consentement
            $table->enum('consent_type', [
                'medical_treatment',      // Soins médicaux
                'data_sharing',          // Partage de données
                'research',              // Recherche médicale
                'marketing',             // Communications marketing
                'photography',           // Photos/vidéos
                'emergency_contact',     // Contact d'urgence
                'third_party_sharing',   // Partage avec tiers
                'electronic_records',    // Dossier électronique
                'telehealth',           // Téléconsultation
                'organ_donation',       // Don d'organes
                'autopsy',              // Autopsie
                'genetic_testing',      // Tests génétiques
                'billing_contact',      // Contact facturation
                'custom'                // Personnalisé
            ]);
            $table->string('custom_type')->nullable(); // Si type = custom

            // Détails du consentement
            $table->string('title');
            $table->text('description');
            $table->text('full_text')->nullable(); // Texte complet du consentement

            // Statut
            $table->enum('status', [
                'pending',
                'granted',
                'denied',
                'revoked',
                'expired'
            ])->default('pending');

            // Dates
            $table->timestamp('granted_at')->nullable();
            $table->timestamp('denied_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_permanent')->default(false);

            // Qui peut accéder avec ce consentement
            $table->json('authorized_users')->nullable(); // Array of user IDs
            $table->json('authorized_roles')->nullable(); // Array of roles
            $table->json('authorized_organizations')->nullable(); // Organizations externes

            // Limitations
            $table->text('limitations')->nullable(); // Restrictions spécifiques
            $table->json('excluded_data_types')->nullable(); // Types de données exclues

            // Signature et validation
            $table->enum('signature_method', [
                'electronic',
                'verbal',
                'written',
                'implied'
            ])->nullable();
            $table->string('signature_path')->nullable(); // Chemin vers signature scannée
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();

            // Témoin (si nécessaire)
            $table->foreignId('witness_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('witness_signature_path')->nullable();
            $table->timestamp('witnessed_at')->nullable();

            // Motif de révocation
            $table->text('revocation_reason')->nullable();
            $table->foreignId('revoked_by')->nullable()->constrained('users')->nullOnDelete();

            // Conformité RGPD
            $table->boolean('gdpr_compliant')->default(true);
            $table->text('gdpr_notes')->nullable();
            $table->boolean('patient_informed')->default(true);
            $table->timestamp('patient_informed_at')->nullable();

            // Version du document
            $table->string('document_version')->default('1.0');
            $table->foreignId('previous_consent_id')->nullable()->constrained('patient_consents')->nullOnDelete();

            // Rappels
            $table->boolean('requires_renewal')->default(false);
            $table->integer('renewal_months')->nullable();
            $table->timestamp('renewal_reminder_sent_at')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['patient_id', 'consent_type']);
            $table->index('status');
            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_consents');
    }
};
