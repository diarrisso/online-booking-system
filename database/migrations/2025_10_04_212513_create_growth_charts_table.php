<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('growth_charts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('medical_record_id')->nullable()->constrained()->nullOnDelete();

            // Date de mesure
            $table->date('measurement_date');
            $table->integer('age_months'); // Âge en mois au moment de la mesure

            // Mesures
            $table->decimal('weight_kg', 5, 2)->nullable();
            $table->decimal('height_cm', 5, 2)->nullable();
            $table->decimal('head_circumference_cm', 5, 2)->nullable(); // Périmètre crânien
            $table->decimal('bmi', 5, 2)->nullable();

            // Percentiles (calculés selon courbes OMS)
            $table->decimal('weight_percentile', 5, 2)->nullable();
            $table->decimal('height_percentile', 5, 2)->nullable();
            $table->decimal('head_circumference_percentile', 5, 2)->nullable();
            $table->decimal('bmi_percentile', 5, 2)->nullable();

            // Z-scores (écart-type)
            $table->decimal('weight_zscore', 5, 2)->nullable();
            $table->decimal('height_zscore', 5, 2)->nullable();
            $table->decimal('bmi_zscore', 5, 2)->nullable();

            // Interprétation
            $table->enum('weight_status', [
                'underweight',
                'normal',
                'overweight',
                'obese'
            ])->nullable();
            $table->enum('height_status', [
                'short',
                'normal',
                'tall'
            ])->nullable();

            // Notes
            $table->text('notes')->nullable();
            $table->boolean('is_flagged')->default(false); // Pour valeurs anormales
            $table->text('flag_reason')->nullable();

            $table->foreignId('measured_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('growth_charts');
    }
};
