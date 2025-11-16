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
        Schema::create('medical_image_analyses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->constrained()->comment('User who performed the analysis');
            $table->foreignId('consultation_id')->nullable()->constrained()->nullOnDelete();
            $table->string('image_path');
            $table->string('image_type'); // xray, ultrasound, ct, mri, ecg, other
            $table->text('symptoms')->nullable();
            $table->string('clinical_question')->nullable();
            $table->json('analysis_result');
            $table->string('urgency_level')->nullable(); // routine, urgent, emergent
            $table->decimal('confidence_score', 5, 2)->nullable();
            $table->boolean('success')->default(true);
            $table->text('error_message')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['patient_id', 'created_at']);
            $table->index(['user_id', 'created_at']);
            $table->index('image_type');
            $table->index('urgency_level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medical_image_analyses');
    }
};
