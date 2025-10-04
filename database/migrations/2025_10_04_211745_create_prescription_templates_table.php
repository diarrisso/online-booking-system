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
        Schema::create('prescription_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nom du modèle (ex: "Grippe saisonnière", "Hypertension")
            $table->text('description')->nullable();
            $table->foreignId('doctor_id')->nullable()->constrained()->nullOnDelete(); // Si spécifique à un médecin
            $table->enum('category', ['common', 'chronic', 'seasonal', 'specialty', 'other'])->default('common');

            // Medications as JSON array
            $table->json('medications'); // [{name, dosage, frequency, duration, instructions}]

            // Default instructions
            $table->text('general_instructions')->nullable();
            $table->text('warnings')->nullable();

            // Prescription settings
            $table->boolean('is_renewable')->default(false);
            $table->enum('prescription_type', ['initial', 'chronic', 'acute', 'preventive'])->default('initial');
            $table->boolean('requires_id_verification')->default(false);
            $table->boolean('is_narcotic')->default(false);

            // Usage tracking
            $table->integer('usage_count')->default(0);
            $table->timestamp('last_used_at')->nullable();

            // Sharing
            $table->boolean('is_public')->default(false); // Visible par tous les médecins
            $table->boolean('is_active')->default(true);

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prescription_templates');
    }
};
