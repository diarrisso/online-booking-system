<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $table->foreignId('medical_record_id')->nullable()->constrained()->nullOnDelete();

            // Demande
            $table->string('test_number')->unique();
            $table->date('request_date');
            $table->enum('test_type', [
                'blood_test',        // Prise de sang
                'urine_test',        // Analyse d'urine
                'stool_test',        // Coproculture
                'biopsy',           // Biopsie
                'culture',          // Culture
                'radiology',        // Radiologie
                'mri',              // IRM
                'ct_scan',          // Scanner
                'ultrasound',       // Échographie
                'ecg',              // ECG
                'eeg',              // EEG
                'spirometry',       // Spirométrie
                'endoscopy',        // Endoscopie
                'other'
            ]);
            $table->string('test_name');
            $table->json('tests_requested')->nullable(); // Liste détaillée des analyses

            // Laboratoire/Centre
            $table->string('laboratory_name')->nullable();
            $table->text('laboratory_address')->nullable();
            $table->string('laboratory_phone')->nullable();

            // Urgence et priorité
            $table->enum('urgency', [
                'routine',
                'urgent',
                'stat'             // Immédiat
            ])->default('routine');
            $table->text('clinical_indication')->nullable(); // Indication clinique
            $table->text('special_instructions')->nullable();

            // Jeûne et préparation
            $table->boolean('requires_fasting')->default(false);
            $table->integer('fasting_hours')->nullable();
            $table->text('preparation_instructions')->nullable();

            // Prélèvement
            $table->timestamp('sample_collected_at')->nullable();
            $table->foreignId('collected_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('sample_type')->nullable(); // Sang, urine, etc.
            $table->string('sample_location')->nullable(); // Site de prélèvement

            // Transmission
            $table->timestamp('sent_to_lab_at')->nullable();
            $table->foreignId('sent_by')->nullable()->constrained('users')->nullOnDelete();

            // Résultats
            $table->enum('status', [
                'ordered',          // Commandé
                'scheduled',        // Planifié
                'collected',        // Prélevé
                'sent',            // Envoyé au labo
                'in_progress',     // En cours d'analyse
                'completed',       // Terminé
                'resulted',        // Résultats reçus
                'reviewed',        // Résultats vérifiés
                'cancelled'
            ])->default('ordered');

            $table->date('expected_result_date')->nullable();
            $table->date('result_received_date')->nullable();
            $table->text('results')->nullable(); // Résultats textuels
            $table->json('results_data')->nullable(); // Résultats structurés
            $table->string('result_file_path')->nullable(); // PDF des résultats

            // Interprétation
            $table->boolean('is_abnormal')->default(false);
            $table->text('abnormal_findings')->nullable();
            $table->text('doctor_interpretation')->nullable();
            $table->boolean('requires_followup')->default(false);
            $table->text('followup_instructions')->nullable();

            // Notifications
            $table->boolean('patient_notified')->default(false);
            $table->timestamp('patient_notified_at')->nullable();
            $table->enum('notification_method', ['email', 'sms', 'phone', 'in_person'])->nullable();

            // Facturation
            $table->decimal('cost', 10, 2)->nullable();
            $table->boolean('insurance_covered')->default(false);
            $table->foreignId('invoice_id')->nullable()->constrained()->nullOnDelete();

            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_tests');
    }
};
