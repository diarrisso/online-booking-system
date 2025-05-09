<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {

        $connection = config('database.default');
        $driver = config("database.connections.{$connection}.driver");

        if ($driver === 'mysql') {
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
        } elseif ($driver === 'pgsql') {
            DB::statement('
                DELETE FROM appointments
                WHERE id IN (
                    SELECT a.id
                    FROM appointments a
                    JOIN (
                        SELECT time_slot_id, MAX(id) as max_id
                        FROM appointments
                        GROUP BY time_slot_id
                        HAVING COUNT(*) > 1
                    ) b ON a.time_slot_id = b.time_slot_id
                    WHERE a.id < b.max_id
                )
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