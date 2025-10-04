<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctor_availabilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();

            // Type d'indisponibilité
            $table->enum('type', [
                'vacation',          // Vacances
                'sick_leave',        // Congé maladie
                'conference',        // Congrès/Formation
                'personal',          // Raison personnelle
                'blocked_slot',      // Créneau bloqué
                'emergency',         // Urgence
                'other'
            ]);

            // Période
            $table->date('start_date');
            $table->date('end_date');
            $table->time('start_time')->nullable(); // Pour blocage partiel de journée
            $table->time('end_time')->nullable();
            $table->boolean('all_day')->default(true);

            // Récurrence
            $table->boolean('is_recurring')->default(false);
            $table->enum('recurrence_pattern', [
                'daily',
                'weekly',
                'monthly',
                'yearly'
            ])->nullable();
            $table->json('recurrence_days')->nullable(); // [1,3,5] pour lun, mer, ven
            $table->date('recurrence_end_date')->nullable();

            // Détails
            $table->string('title');
            $table->text('reason')->nullable();
            $table->text('notes')->nullable();

            // Remplaçant éventuel
            $table->foreignId('replacement_doctor_id')->nullable()->constrained('doctors')->nullOnDelete();

            // Gestion des RDV existants
            $table->enum('existing_appointments_action', [
                'cancel',            // Annuler
                'reschedule',        // Reprogrammer
                'transfer',          // Transférer au remplaçant
                'keep'              // Garder
            ])->default('reschedule');

            // Notifications
            $table->boolean('notify_patients')->default(true);
            $table->boolean('patients_notified')->default(false);
            $table->timestamp('patients_notified_at')->nullable();

            // Status
            $table->enum('status', ['pending', 'approved', 'rejected', 'active', 'completed'])->default('active');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctor_availabilities');
    }
};
