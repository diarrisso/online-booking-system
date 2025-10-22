<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medical_intake_forms', function (Blueprint $table) {
            $table->id();

            // Liaison avec patient (nullable car peut ne pas encore exister)
            $table->foreignId('patient_id')->nullable()->constrained('patients')->onDelete('set null');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('appointment_id')->nullable()->constrained('appointments')->onDelete('set null');

            // Token d'accès unique (pour QR code ou lien sécurisé)
            $table->string('access_token', 64)->unique();
            $table->timestamp('token_expires_at')->nullable();
            $table->boolean('is_completed')->default(false);

            // Informations personnelles
            $table->string('first_name');
            $table->string('last_name');
            $table->date('date_of_birth');
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->string('email')->nullable();
            $table->string('phone');
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('country')->default('Switzerland');

            // Informations médicales de base
            $table->string('blood_type')->nullable();
            $table->text('allergies')->nullable()->comment('Allergies connues (médicaments, aliments, etc.)');
            $table->text('current_medications')->nullable()->comment('Médicaments actuels');
            $table->text('chronic_conditions')->nullable()->comment('Maladies chroniques');

            // Antécédents médicaux
            $table->json('medical_history')->nullable()->comment('Antécédents médicaux détaillés (JSON)');
            $table->json('surgical_history')->nullable()->comment('Historique chirurgical (JSON)');
            $table->json('family_history')->nullable()->comment('Antécédents familiaux (JSON)');

            // Raison de la visite
            $table->text('chief_complaint')->nullable()->comment('Motif principal de consultation');
            $table->text('symptoms')->nullable()->comment('Symptômes actuels');
            $table->date('symptoms_start_date')->nullable();

            // Style de vie
            $table->enum('smoking_status', ['never', 'former', 'current'])->nullable();
            $table->enum('alcohol_consumption', ['never', 'occasional', 'regular', 'heavy'])->nullable();
            $table->string('occupation')->nullable();

            // Contact d'urgence
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_phone')->nullable();
            $table->string('emergency_contact_relationship')->nullable();

            // Assurance
            $table->foreignId('insurance_id')->nullable()->constrained('insurances')->onDelete('set null');
            $table->string('insurance_policy_number')->nullable();

            // Statut et workflow
            $table->enum('status', ['pending', 'reviewed', 'approved', 'rejected'])->default('pending');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('reviewed_at')->nullable();
            $table->text('reviewer_notes')->nullable();

            // Consentements
            $table->boolean('gdpr_consent')->default(false);
            $table->boolean('data_sharing_consent')->default(false);
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Index pour performance
            $table->index('access_token');
            $table->index('status');
            $table->index(['is_completed', 'status']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medical_intake_forms');
    }
};
