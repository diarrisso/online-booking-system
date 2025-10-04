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
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();
            $table->string('prescription_number')->unique(); // Numéro unique d'ordonnance
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
            $table->foreignId('medical_record_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('appointment_id')->nullable()->constrained()->onDelete('set null');

            // Date et validité
            $table->date('prescription_date'); // Date de prescription
            $table->date('valid_until')->nullable(); // Valide jusqu'au
            $table->boolean('is_renewable')->default(false); // Renouvelable
            $table->integer('renewal_count')->default(0); // Nombre de renouvellements

            // Type d'ordonnance
            $table->enum('prescription_type', [
                'standard',      // Ordonnance standard
                'chronic',       // Médicament chronique
                'secure',        // Ordonnance sécurisée (stupéfiants)
                'hospital'       // Ordonnance hospitalière
            ])->default('standard');

            // Médicaments - Structure JSON pour flexibilité
            $table->json('medications'); // Liste des médicaments avec détails
            /*
             * Structure medications:
             * [
             *   {
             *     "name": "Nom du médicament",
             *     "dosage": "500mg",
             *     "form": "comprimé/sirop/etc",
             *     "frequency": "3 fois par jour",
             *     "duration": "7 jours",
             *     "instructions": "À prendre avec repas",
             *     "quantity": "21 comprimés",
             *     "refills": 0
             *   }
             * ]
             */

            // Instructions générales - DONNÉES SENSIBLES
            $table->text('general_instructions')->nullable(); // Instructions générales (chiffré)
            $table->text('warnings')->nullable(); // Avertissements (chiffré)

            // Statut
            $table->enum('status', ['active', 'dispensed', 'expired', 'cancelled'])->default('active');
            $table->timestamp('dispensed_at')->nullable(); // Date de délivrance
            $table->string('dispensed_by')->nullable(); // Pharmacie qui a délivré

            // Conformité et sécurité
            $table->boolean('requires_id_verification')->default(false); // Vérification ID requise
            $table->boolean('is_narcotic')->default(false); // Contient des stupéfiants
            $table->text('controlled_substance_details')->nullable(); // Détails substances contrôlées

            // Document PDF
            $table->string('pdf_path')->nullable(); // Chemin vers PDF généré
            $table->string('qr_code_path')->nullable(); // QR code pour vérification

            // Signature électronique
            $table->text('digital_signature')->nullable(); // Signature électronique du médecin
            $table->timestamp('signed_at')->nullable();

            // RGPD et audit
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');

            $table->timestamps();
            $table->softDeletes();

            // Index
            $table->index('prescription_number');
            $table->index('patient_id');
            $table->index('doctor_id');
            $table->index('status');
            $table->index('prescription_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
    }
};
