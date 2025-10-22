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
        // Note: doctor_id is still needed, do not drop it
        // This migration was originally meant to optimize the table
        // but doctor_id is required by the Appointment model
        Schema::table('appointments', function (Blueprint $table) {
            // Keep doctor_id - it's used by the application
            // $table->dropForeign(['doctor_id']);
            // $table->dropColumn('doctor_id');
            // $table->dropColumn('appointment_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {

            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $table->date('appointment_date');
        });
    }
};
