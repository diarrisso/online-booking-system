<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vaccinations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('medical_record_id')->nullable()->constrained()->nullOnDelete();

            // Vaccin
            $table->string('vaccine_name');
            $table->string('vaccine_code')->nullable(); // Code ATC
            $table->enum('vaccine_type', [
                'dtcp',              // DTCPHib (Diphtérie, Tétanos, Coqueluche, Polio, Hib)
                'bcg',               // BCG
                'ror',               // ROR (Rougeole, Oreillons, Rubéole)
                'hepatitis_b',       // Hépatite B
                'hepatitis_a',       // Hépatite A
                'meningococcal',     // Méningocoque
                'pneumococcal',      // Pneumocoque
                'hpv',               // Papillomavirus
                'influenza',         // Grippe
                'covid19',           // COVID-19
                'rotavirus',         // Rotavirus
                'varicella',         // Varicelle
                'typhoid',           // Typhoïde
                'yellow_fever',      // Fièvre jaune
                'rabies',            // Rage
                'other'
            ]);

            // Administration
            $table->date('administration_date');
            $table->integer('dose_number')->default(1); // 1ère, 2ème, 3ème dose
            $table->integer('total_doses')->default(1); // Total de doses nécessaires
            $table->string('lot_number')->nullable();
            $table->date('expiry_date')->nullable();
            $table->string('manufacturer')->nullable();
            $table->decimal('dose_quantity', 5, 2)->nullable(); // ml
            $table->enum('administration_route', [
                'intramuscular',
                'subcutaneous',
                'oral',
                'intradermal',
                'intranasal'
            ])->nullable();
            $table->string('injection_site')->nullable(); // Bras gauche, cuisse, etc.

            // Rappels
            $table->boolean('requires_booster')->default(false);
            $table->date('next_booster_date')->nullable();
            $table->boolean('booster_reminder_sent')->default(false);
            $table->timestamp('booster_reminder_sent_at')->nullable();

            // Réactions
            $table->boolean('had_reaction')->default(false);
            $table->text('reaction_details')->nullable();
            $table->enum('reaction_severity', [
                'mild',
                'moderate',
                'severe'
            ])->nullable();

            // Conformité calendrier vaccinal
            $table->boolean('is_mandatory')->default(false); // Obligatoire selon âge
            $table->boolean('is_up_to_date')->default(true);
            $table->integer('recommended_age_months')->nullable();
            $table->text('contraindications')->nullable();

            // Validation
            $table->enum('status', [
                'scheduled',
                'administered',
                'missed',
                'refused',
                'contraindicated'
            ])->default('administered');
            $table->text('refusal_reason')->nullable();

            // Documentation
            $table->string('certificate_path')->nullable(); // PDF du certificat
            $table->boolean('added_to_carnet')->default(false); // Ajouté au carnet de santé

            $table->foreignId('administered_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vaccinations');
    }
};
