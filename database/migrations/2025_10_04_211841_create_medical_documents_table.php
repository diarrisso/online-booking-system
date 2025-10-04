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
        Schema::create('medical_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('medical_record_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained()->nullOnDelete();

            // Document info
            $table->string('document_number')->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('document_type', [
                'lab_result',        // Résultats d'analyses
                'radiology',         // Radiographie
                'mri_scan',          // IRM
                'ct_scan',           // Scanner
                'ultrasound',        // Échographie
                'ecg',              // ECG/EKG
                'report',           // Compte-rendu médical
                'prescription',      // Ordonnance scannée
                'certificate',       // Certificat scanné
                'vaccination_card',  // Carnet de vaccination
                'insurance_form',    // Formulaire assurance
                'referral',         // Lettre de référence
                'other'
            ]);

            // File storage
            $table->string('file_path');
            $table->string('file_name');
            $table->string('file_type'); // MIME type
            $table->bigInteger('file_size'); // in bytes
            $table->string('thumbnail_path')->nullable();

            // Document metadata
            $table->date('document_date'); // Date de l'examen/document
            $table->string('performed_by')->nullable(); // Laboratoire, radiologue, etc.
            $table->text('findings')->nullable(); // Résultats/constatations
            $table->text('interpretation')->nullable(); // Interprétation médicale
            $table->boolean('is_abnormal')->default(false);
            $table->boolean('requires_followup')->default(false);

            // Access control
            $table->boolean('is_confidential')->default(false);
            $table->boolean('is_visible_to_patient')->default(true);
            $table->json('visible_to_doctors')->nullable(); // Array of doctor IDs

            // OCR and indexing
            $table->text('ocr_text')->nullable(); // Texte extrait par OCR
            $table->json('tags')->nullable(); // Tags pour recherche

            // Audit
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('uploaded_at');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('last_accessed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('last_accessed_at')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medical_documents');
    }
};
