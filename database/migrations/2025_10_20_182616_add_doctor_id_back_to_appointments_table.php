<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Only add doctor_id if it doesn't already exist
        if (! Schema::hasColumn('appointments', 'doctor_id')) {
            Schema::table('appointments', function (Blueprint $table) {
                // Add doctor_id column after insurance_id (nullable first to allow existing data)
                $table->foreignId('doctor_id')
                    ->nullable()
                    ->after('insurance_id')
                    ->constrained()
                    ->cascadeOnDelete();
            });

            // Update existing appointments with default doctor (ID 1)
            DB::table('appointments')
                ->whereNull('doctor_id')
                ->update(['doctor_id' => 1]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Only drop if column exists (in case it was added by this migration)
        if (Schema::hasColumn('appointments', 'doctor_id')) {
            Schema::table('appointments', function (Blueprint $table) {
                $table->dropForeign(['doctor_id']);
                $table->dropColumn('doctor_id');
            });
        }
    }
};
