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
        Schema::create('app_settings', function (Blueprint $table) {
            $table->id();

            // Color scheme settings (HSL format without hsl() wrapper)
            $table->string('primary_color', 50)->default('204 70% 57%')->comment('Primary color in HSL format');
            $table->string('secondary_color', 50)->default('0 0% 92.1%')->comment('Secondary color in HSL format');

            // Locale settings
            $table->enum('default_locale', ['en', 'fr', 'de'])->default('fr')->comment('Default application locale');
            $table->string('fallback_locale', 5)->default('en')->comment('Fallback locale');

            // Application settings
            $table->string('app_name')->default('Cabinet Médical')->comment('Application name');
            $table->string('timezone')->default('Europe/Paris')->comment('Application timezone');

            // Theme settings (optional)
            $table->enum('default_theme', ['light', 'dark', 'system'])->default('system')->comment('Default theme mode');

            $table->timestamps();

            // Ensure only one settings record exists (singleton pattern)
            $table->unique('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_settings');
    }
};
