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
        Schema::table('doctors', function (Blueprint $table) {
            // Add additional fields that are used in DoctorController but missing from original migration
            // Note: specialization_id already exists in the table
            $table->string('first_name')->nullable()->after('full_name');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('license_number', 50)->nullable()->after('specialty');
            $table->text('bio')->nullable()->after('license_number');
            $table->decimal('consultation_fee', 10, 2)->nullable()->after('bio');
            $table->string('profile_photo_path')->nullable()->after('consultation_fee');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->dropColumn([
                'first_name',
                'last_name',
                'license_number',
                'bio',
                'consultation_fee',
                'profile_photo_path',
            ]);
        });
    }
};
