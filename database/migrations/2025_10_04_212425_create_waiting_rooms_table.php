<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('waiting_rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();

            // Statut patient
            $table->enum('status', [
                'checked_in',      // Arrivé
                'waiting',         // En attente
                'in_consultation', // En consultation
                'completed',       // Terminé
                'no_show',         // Absent
                'cancelled'        // Annulé
            ])->default('checked_in');

            // Temps
            $table->timestamp('checked_in_at');
            $table->timestamp('called_at')->nullable();
            $table->timestamp('consultation_started_at')->nullable();
            $table->timestamp('consultation_ended_at')->nullable();
            $table->integer('wait_time_minutes')->nullable(); // Calculé
            $table->integer('consultation_duration_minutes')->nullable(); // Calculé

            // Position dans la file
            $table->integer('queue_position')->nullable();
            $table->integer('estimated_wait_minutes')->nullable();

            // Check-in
            $table->enum('checkin_method', [
                'self_service',    // Borne/QR Code
                'receptionist',    // Secrétaire
                'automatic'        // Automatique à l'heure du RDV
            ])->default('receptionist');
            $table->string('checkin_location')->nullable(); // IP/device info

            // Informations supplémentaires
            $table->text('patient_notes')->nullable(); // Notes du patient (symptômes urgents)
            $table->text('staff_notes')->nullable(); // Notes secrétaire
            $table->boolean('is_urgent')->default(false);
            $table->enum('priority', ['low', 'normal', 'high', 'urgent'])->default('normal');

            // Notifications
            $table->boolean('sms_sent')->default(false);
            $table->timestamp('sms_sent_at')->nullable();
            $table->boolean('called_by_staff')->default(false);

            // Satisfaction
            $table->integer('satisfaction_rating')->nullable(); // 1-5
            $table->text('satisfaction_comment')->nullable();

            $table->foreignId('checked_in_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('waiting_rooms');
    }
};
