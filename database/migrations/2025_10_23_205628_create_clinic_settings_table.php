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
        Schema::create('clinic_settings', function (Blueprint $table) {
            $table->id();
            $table->string('clinic_name')->default('Cabinet Médical');
            $table->string('country_code', 2)->default('FR'); // ISO 3166-1 alpha-2
            $table->string('timezone')->default('Europe/Paris');
            $table->unsignedInteger('default_slot_duration')->default(30); // minutes
            $table->unsignedInteger('buffer_time')->default(5); // minutes between slots
            $table->unsignedInteger('advance_booking_days')->default(90); // 3 months
            $table->unsignedInteger('min_booking_notice')->default(60); // minutes
            $table->boolean('auto_generate_slots')->default(true);
            $table->boolean('allow_weekend_bookings')->default(false);
            $table->boolean('sync_public_holidays')->default(true);
            $table->timestamp('last_holiday_sync')->nullable();
            $table->timestamps();

            // Singleton pattern - only one row allowed
            $table->unique('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clinic_settings');
    }
};
