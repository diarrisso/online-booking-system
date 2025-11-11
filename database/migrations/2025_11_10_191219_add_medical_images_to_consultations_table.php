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
        Schema::table('consultations', function (Blueprint $table) {
            // Store medical images (X-rays, ultrasounds, CT scans, etc.)
            $table->json('medical_images')->nullable()->after('diagnosis');

            // Store AI analysis results
            $table->json('ai_analysis')->nullable()->after('medical_images');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('consultations', function (Blueprint $table) {
            $table->dropColumn(['medical_images', 'ai_analysis']);
        });
    }
};
