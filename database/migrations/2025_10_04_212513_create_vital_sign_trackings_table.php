<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vital_sign_trackings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('medical_record_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained()->nullOnDelete();

            $table->timestamp('recorded_at');

            // Signes vitaux de base
            $table->decimal('temperature', 4, 1)->nullable(); // °C
            $table->string('blood_pressure')->nullable(); // 120/80
            $table->integer('systolic_bp')->nullable(); // Stocké séparément pour recherche
            $table->integer('diastolic_bp')->nullable();
            $table->integer('heart_rate')->nullable(); // bpm
            $table->integer('respiratory_rate')->nullable(); // /min
            $table->integer('oxygen_saturation')->nullable(); // SpO2 %

            // Mesures corporelles
            $table->decimal('weight', 5, 2)->nullable(); // kg
            $table->decimal('height', 5, 2)->nullable(); // cm
            $table->decimal('bmi', 5, 2)->nullable();

            // Diabète
            $table->decimal('blood_glucose', 5, 2)->nullable(); // mmol/L ou mg/dL
            $table->enum('glucose_timing', [
                'fasting',
                'postprandial',
                'random'
            ])->nullable();
            $table->decimal('hba1c', 4, 2)->nullable(); // %

            // Douleur
            $table->integer('pain_scale')->nullable(); // 0-10
            $table->text('pain_location')->nullable();

            // État général
            $table->enum('consciousness_level', [
                'alert',
                'verbal',
                'pain',
                'unresponsive'
            ])->nullable();

            // Alertes
            $table->boolean('is_abnormal')->default(false);
            $table->text('abnormal_flags')->nullable(); // JSON des valeurs anormales
            $table->text('notes')->nullable();

            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vital_sign_trackings');
    }
};
