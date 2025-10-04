<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('family_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();

            // Membre de la famille
            $table->enum('relationship', [
                'mother',
                'father',
                'sister',
                'brother',
                'maternal_grandmother',
                'maternal_grandfather',
                'paternal_grandmother',
                'paternal_grandfather',
                'maternal_aunt',
                'maternal_uncle',
                'paternal_aunt',
                'paternal_uncle',
                'child',
                'other'
            ]);
            $table->string('relationship_details')->nullable(); // Si "other"

            // Condition médicale
            $table->string('condition');
            $table->string('icd10_code')->nullable();
            $table->enum('category', [
                'cardiovascular',      // Cardiovasculaire
                'cancer',             // Cancer
                'diabetes',           // Diabète
                'mental_health',      // Santé mentale
                'autoimmune',         // Auto-immune
                'respiratory',        // Respiratoire
                'neurological',       // Neurologique
                'genetic',            // Génétique
                'infectious',         // Infectieuse
                'other'
            ])->nullable();

            // Détails
            $table->integer('age_at_onset')->nullable(); // Âge d'apparition
            $table->integer('age_at_death')->nullable(); // Si décédé
            $table->string('cause_of_death')->nullable();
            $table->boolean('is_deceased')->default(false);

            // Severity et impact
            $table->enum('severity', [
                'mild',
                'moderate',
                'severe',
                'fatal'
            ])->nullable();
            $table->boolean('is_genetic')->default(false);
            $table->decimal('genetic_risk_percentage', 5, 2)->nullable(); // Risque pour le patient

            // Notes
            $table->text('details')->nullable();
            $table->text('treatment_received')->nullable();
            $table->boolean('confirmed_diagnosis')->default(true); // Confirmé ou supposé

            // Alertes cliniques
            $table->boolean('requires_screening')->default(false); // Patient doit faire dépistage
            $table->text('screening_recommendations')->nullable();
            $table->date('next_screening_date')->nullable();

            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('family_histories');
    }
};
