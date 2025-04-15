<?php

use App\Models\AppointmentStatus;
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
        Schema::table('appointment_requests', function (Blueprint $table) {

            DB::statement('ALTER TABLE appointment_requests MODIFY status VARCHAR(255)');
            DB::statement("UPDATE appointment_requests SET status = 'ausstehend' WHERE status = 'pending'");
            DB::statement("UPDATE appointment_requests SET status = 'bestätigt' WHERE status = 'confirmed'");
            DB::statement("UPDATE appointment_requests SET status = 'abgesagt' WHERE status = 'cancelled'");
            DB::statement("UPDATE appointment_requests SET status = 'abgeschlossen' WHERE status = 'completed'");

            DB::statement("ALTER TABLE appointment_requests MODIFY status ENUM('ausstehend', 'bestätigt', 'abgesagt', 'abgeschlossen') NOT NULL DEFAULT 'ausstehend'");
        });

        Schema::table('appointment_requests', function (Blueprint $table) {
            DB::statement("ALTER TABLE appointment_requests MODIFY status ENUM('ausstehend', 'bestätigt', 'abgesagt', 'abgeschlossen', 'pending', 'confirmed', 'cancelled', 'completed') NOT NULL DEFAULT 'ausstehend'");
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE appointment_requests MODIFY status ENUM('ausstehend', 'bestätigt', 'abgesagt', 'abgeschlossen', 'pending', 'confirmed', 'cancelled', 'completed') DEFAULT 'ausstehend'");
        DB::statement("ALTER TABLE appointment_requests MODIFY status VARCHAR(255) DEFAULT 'ausstehend'");
    }

};
