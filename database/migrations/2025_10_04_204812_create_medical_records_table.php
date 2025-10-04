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
        Schema::create('medical_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('appointment_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade');

            // Type de consultation
            $table->enum('consultation_type', [
                'first_visit',      // Première consultation
                'follow_up',        // Suivi
                'emergency',        // Urgence
                'teleconsultation', // Téléconsultation
                'home_visit',       // Visite à domicile
                'routine_checkup'   // Contrôle de routine
            ]);

            // Informations de consultation - DONNÉES SENSIBLES CHIFFRÉES
            $table->text('chief_complaint')->nullable(); // Motif de consultation (chiffré)
            $table->text('history_of_present_illness')->nullable(); // Histoire de la maladie actuelle (chiffré)
            $table->text('physical_examination')->nullable(); // Examen physique (chiffré)

            // Signes vitaux
            $table->string('temperature')->nullable(); // Température
            $table->string('blood_pressure')->nullable(); // Tension artérielle
            $table->integer('heart_rate')->nullable(); // Fréquence cardiaque
            $table->integer('respiratory_rate')->nullable(); // Fréquence respiratoire
            $table->decimal('weight', 5, 2)->nullable(); // Poids en kg
            $table->decimal('height', 5, 2)->nullable(); // Taille en cm
            $table->decimal('bmi', 5, 2)->nullable(); // IMC
            $table->integer('oxygen_saturation')->nullable(); // Saturation en O2

            // Diagnostic - DONNÉES SENSIBLES CHIFFRÉES
            $table->text('diagnosis')->nullable(); // Diagnostic (chiffré)
            $table->string('icd_code')->nullable(); // Code CIM-10
            $table->text('differential_diagnosis')->nullable(); // Diagnostic différentiel (chiffré)

            // Traitement - DONNÉES SENSIBLES CHIFFRÉES
            $table->text('treatment_plan')->nullable(); // Plan de traitement (chiffré)
            $table->text('medications_prescribed')->nullable(); // Médicaments prescrits (chiffré)
            $table->text('lab_tests_ordered')->nullable(); // Tests de laboratoire ordonnés (chiffré)
            $table->text('imaging_ordered')->nullable(); // Imagerie ordonnée (chiffré)

            // Suivi
            $table->text('follow_up_instructions')->nullable(); // Instructions de suivi (chiffré)
            $table->date('next_appointment_date')->nullable(); // Prochaine visite

            // Notes privées du médecin - HAUTEMENT SENSIBLES
            $table->text('private_notes')->nullable(); // Notes privées (chiffré)

            // Documents associés
            $table->json('attachments')->nullable(); // Fichiers attachés (chemins chiffrés)

            // Conformité RGPD
            $table->boolean('patient_consent_given')->default(false); // Consentement patient
            $table->timestamp('patient_consent_date')->nullable();
            $table->boolean('is_encrypted')->default(true); // Données chiffrées
            $table->string('encryption_key_version')->nullable(); // Version clé de chiffrement

            // Audit trail pour sécurité
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->timestamp('last_accessed_at')->nullable(); // Dernière consultation
            $table->foreignId('last_accessed_by')->nullable()->constrained('users');

            $table->timestamps();
            $table->softDeletes(); // Conservation données pour conformité légale

            // Index pour performances
            $table->index('patient_id');
            $table->index('doctor_id');
            $table->index('consultation_type');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medical_records');
    }
};
