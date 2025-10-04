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
        Schema::create('medical_certificates', function (Blueprint $table) {
            $table->id();
            $table->string('certificate_number')->unique(); // Numéro unique du certificat
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
            $table->foreignId('medical_record_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('appointment_id')->nullable()->constrained()->onDelete('set null');

            // Type de certificat
            $table->enum('certificate_type', [
                'sick_leave',           // Arrêt de travail
                'fitness_to_work',      // Aptitude au travail
                'sports',               // Certificat médical sport
                'school',               // Certificat scolaire
                'disability',           // Certificat d'invalidité
                'death',                // Certificat de décès
                'birth',                // Certificat de naissance
                'vaccination',          // Certificat de vaccination
                'general',              // Certificat médical général
                'driving',              // Aptitude à la conduite
                'travel'                // Certificat de voyage
            ]);

            // Dates
            $table->date('issue_date'); // Date d'émission
            $table->date('valid_from')->nullable(); // Valable à partir de
            $table->date('valid_until')->nullable(); // Valable jusqu'au
            $table->integer('duration_days')->nullable(); // Durée en jours (pour arrêt de travail)

            // Contenu - DONNÉES SENSIBLES CHIFFRÉES
            $table->text('diagnosis_summary')->nullable(); // Résumé diagnostic (chiffré)
            $table->text('medical_findings')->nullable(); // Constatations médicales (chiffrées)
            $table->text('recommendations')->nullable(); // Recommandations (chiffrées)
            $table->text('restrictions')->nullable(); // Restrictions (chiffrées)
            $table->text('additional_notes')->nullable(); // Notes additionnelles (chiffrées)

            // Pour arrêt de travail spécifiquement
            $table->boolean('with_hospital_stay')->default(false); // Avec hospitalisation
            $table->boolean('work_accident')->default(false); // Accident du travail
            $table->boolean('allows_outings')->default(true); // Autorise les sorties
            $table->text('workplace_restrictions')->nullable(); // Restrictions au travail

            // Pour certificat de sport
            $table->enum('sports_level', ['recreational', 'competitive', 'professional'])->nullable();
            $table->text('sports_restrictions')->nullable(); // Restrictions sportives

            // Statut
            $table->enum('status', ['active', 'expired', 'revoked', 'amended'])->default('active');
            $table->foreignId('amended_by_certificate_id')->nullable()->constrained('medical_certificates');

            // Documents
            $table->string('pdf_path')->nullable(); // Chemin vers PDF
            $table->string('qr_code_path')->nullable(); // QR code pour vérification
            $table->string('watermark_path')->nullable(); // Filigrane pour sécurité

            // Signature électronique et sécurité
            $table->text('digital_signature')->nullable(); // Signature électronique
            $table->timestamp('signed_at')->nullable();
            $table->string('verification_code')->nullable(); // Code de vérification unique

            // Transmission aux organismes
            $table->boolean('sent_to_employer')->default(false); // Envoyé à l'employeur
            $table->timestamp('employer_sent_at')->nullable();
            $table->boolean('sent_to_insurance')->default(false); // Envoyé à l'assurance
            $table->timestamp('insurance_sent_at')->nullable();

            // RGPD et confidentialité
            $table->boolean('patient_consent')->default(false);
            $table->timestamp('consent_given_at')->nullable();
            $table->boolean('is_confidential')->default(true);

            // Audit trail
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->foreignId('verified_by')->nullable()->constrained('users');
            $table->timestamp('last_accessed_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Index
            $table->index('certificate_number');
            $table->index('patient_id');
            $table->index('doctor_id');
            $table->index('certificate_type');
            $table->index('status');
            $table->index('issue_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medical_certificates');
    }
};
