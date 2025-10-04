<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recurring_appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();

            // Pattern de récurrence
            $table->enum('frequency', [
                'daily',      // Quotidien
                'weekly',     // Hebdomadaire
                'biweekly',   // Bi-hebdomadaire
                'monthly',    // Mensuel
                'quarterly',  // Trimestriel
                'biannual',   // Semestriel
                'yearly'      // Annuel
            ]);

            // Configuration récurrence
            $table->integer('interval')->default(1); // Tous les X jours/semaines/mois
            $table->json('days_of_week')->nullable(); // [1,3,5] pour lun, mer, ven
            $table->integer('day_of_month')->nullable(); // Jour du mois (1-31)
            $table->enum('week_of_month', ['first', 'second', 'third', 'fourth', 'last'])->nullable();

            // Période
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->integer('occurrences')->nullable(); // Nombre de répétitions
            $table->integer('created_count')->default(0); // Combien ont été créés

            // Détails du RDV
            $table->time('appointment_time');
            $table->integer('duration_minutes')->default(30);
            $table->string('appointment_type');
            $table->text('reason')->nullable();
            $table->text('notes')->nullable();

            // Gestion
            $table->boolean('is_active')->default(true);
            $table->boolean('auto_create')->default(true); // Créer automatiquement
            $table->integer('create_days_ahead')->default(7); // Créer X jours à l'avance

            // Notifications
            $table->boolean('send_reminders')->default(true);
            $table->integer('reminder_hours_before')->default(24);

            // Exceptions
            $table->json('exception_dates')->nullable(); // Dates à ignorer

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recurring_appointments');
    }
};
