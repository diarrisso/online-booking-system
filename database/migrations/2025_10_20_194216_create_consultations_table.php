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
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->text('chief_complaint')->nullable(); // Motif de consultation
            $table->text('symptoms')->nullable(); // Symptômes
            $table->text('diagnosis')->nullable(); // Diagnostic
            $table->text('treatment_plan')->nullable(); // Plan de traitement
            $table->text('notes')->nullable(); // Notes privées du docteur
            $table->text('prescriptions_notes')->nullable(); // Notes prescriptions à faire
            $table->text('follow_up_notes')->nullable(); // Notes suivi
            $table->date('next_appointment_date')->nullable(); // Prochain RDV suggéré
            $table->json('vital_signs')->nullable(); // Signes vitaux (tension, température, etc.)
            $table->timestamp('started_at')->nullable(); // Début consultation
            $table->timestamp('completed_at')->nullable(); // Fin consultation
            $table->integer('duration_minutes')->nullable(); // Durée
            $table->enum('status', ['in_progress', 'completed', 'cancelled'])->default('in_progress');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};
