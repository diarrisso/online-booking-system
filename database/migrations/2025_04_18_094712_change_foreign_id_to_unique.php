<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Remove duplicates - Different syntax for SQLite and MySQL
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('
                DELETE FROM appointments
                WHERE id NOT IN (
                    SELECT MAX(id)
                    FROM appointments
                    GROUP BY time_slot_id
                )
            ');
        } else {
            DB::statement('
                DELETE a FROM appointments a
                INNER JOIN (
                    SELECT time_slot_id, MAX(id) as max_id
                    FROM appointments
                    GROUP BY time_slot_id
                    HAVING COUNT(*) > 1
                ) b ON a.time_slot_id = b.time_slot_id
                WHERE a.id < b.max_id
            ');
        }

        Schema::table('appointments', function (Blueprint $table) {
            $table->unique('time_slot_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropUnique(['time_slot_id']);
        });
    }
};
