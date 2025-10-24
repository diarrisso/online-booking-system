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
        Schema::create('doctor_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('doctors')->cascadeOnDelete();
            $table->boolean('use_clinic_hours')->default(true); // If true, uses clinic's opening hours
            $table->unsignedInteger('slot_duration')->nullable(); // Override clinic default if set
            $table->unsignedInteger('buffer_time')->nullable(); // Override clinic default if set
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Indexes
            $table->index(['doctor_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_schedules');
    }
};
