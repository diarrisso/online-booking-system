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
        // Personnel du cabinet/clinique
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('employee_number')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->enum('employment_type', ['full_time', 'part_time', 'contract', 'intern'])->default('full_time');
            $table->enum('position', [
                'doctor',
                'nurse',
                'secretary',
                'receptionist',
                'lab_technician',
                'pharmacist',
                'cleaning_staff',
                'maintenance',
                'manager',
                'other'
            ]);
            $table->string('specialization')->nullable();
            $table->string('license_number')->nullable()->comment('Numéro de license professionnelle');
            $table->date('hire_date');
            $table->date('contract_end_date')->nullable();
            $table->decimal('hourly_rate', 8, 2)->nullable();
            $table->integer('weekly_hours')->default(35);
            $table->json('qualifications')->nullable();
            $table->json('emergency_contact')->nullable();
            $table->enum('status', ['active', 'on_leave', 'inactive', 'terminated'])->default('active');
            $table->timestamps();
            $table->softDeletes();

            $table->index('employee_number');
            $table->index(['status', 'position']);
        });

        // Planning/Emploi du temps
        Schema::create('staff_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained('staff')->onDelete('cascade');
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->time('break_start')->nullable();
            $table->time('break_end')->nullable();
            $table->enum('shift_type', ['morning', 'afternoon', 'night', 'full_day', 'on_call'])->default('full_day');
            $table->string('location')->nullable()->comment('Service ou département');
            $table->text('notes')->nullable();
            $table->enum('status', ['scheduled', 'confirmed', 'completed', 'cancelled', 'absent'])->default('scheduled');
            $table->timestamps();

            $table->unique(['staff_id', 'date', 'start_time']);
            $table->index(['date', 'status']);
        });

        // Congés/Vacances du personnel
        Schema::create('staff_leaves', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained('staff')->onDelete('cascade');
            $table->enum('leave_type', [
                'vacation',           // Congés payés
                'sick_leave',        // Congé maladie
                'maternity',         // Congé maternité
                'paternity',         // Congé paternité
                'unpaid',            // Congé sans solde
                'compensatory',      // RTT/Récupération
                'training',          // Formation
                'other'
            ]);
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('total_days');
            $table->text('reason')->nullable();
            $table->string('medical_certificate_path')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected', 'cancelled'])->default('pending');
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['staff_id', 'start_date', 'end_date']);
            $table->index('status');
        });

        // Solde de congés
        Schema::create('staff_leave_balances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained('staff')->onDelete('cascade');
            $table->integer('year');
            $table->enum('leave_type', ['vacation', 'sick_leave', 'compensatory']);
            $table->decimal('total_days', 5, 2)->comment('Jours totaux alloués');
            $table->decimal('used_days', 5, 2)->default(0);
            $table->decimal('remaining_days', 5, 2);
            $table->decimal('carried_over', 5, 2)->default(0)->comment('Report année précédente');
            $table->timestamps();

            $table->unique(['staff_id', 'year', 'leave_type']);
        });

        // Fermeture du cabinet (vacances collectives, jours fériés)
        Schema::create('facility_closures', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('closure_type', [
                'holiday',           // Jour férié
                'collective_vacation', // Vacances collectives
                'maintenance',       // Travaux/Maintenance
                'emergency',         // Fermeture d'urgence
                'training',          // Formation du personnel
                'other'
            ]);
            $table->date('start_date');
            $table->date('end_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->boolean('is_full_day')->default(true);
            $table->boolean('is_recurring')->default(false);
            $table->string('recurrence_rule')->nullable()->comment('RRULE format');
            $table->text('emergency_contact')->nullable()->comment('Contact en cas d\'urgence');
            $table->boolean('notify_patients')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['start_date', 'end_date']);
        });

        // Évaluations du personnel
        Schema::create('staff_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained('staff')->onDelete('cascade');
            $table->foreignId('evaluator_id')->constrained('users');
            $table->date('evaluation_date');
            $table->string('period_covered')->comment('Période évaluée (ex: 2024-Q1)');
            $table->json('scores')->comment('Critères et notes');
            $table->text('strengths')->nullable();
            $table->text('areas_for_improvement')->nullable();
            $table->text('goals')->nullable();
            $table->text('comments')->nullable();
            $table->decimal('overall_rating', 3, 2)->nullable();
            $table->timestamps();

            $table->index('evaluation_date');
        });

        // Présences/Pointage
        Schema::create('staff_attendance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained('staff')->onDelete('cascade');
            $table->date('date');
            $table->time('clock_in');
            $table->time('clock_out')->nullable();
            $table->time('break_start')->nullable();
            $table->time('break_end')->nullable();
            $table->integer('total_minutes')->nullable();
            $table->enum('status', ['present', 'late', 'half_day', 'absent', 'on_leave'])->default('present');
            $table->text('notes')->nullable();
            $table->ipAddress('clock_in_ip')->nullable();
            $table->ipAddress('clock_out_ip')->nullable();
            $table->timestamps();

            $table->index(['staff_id', 'date']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff_attendance');
        Schema::dropIfExists('staff_evaluations');
        Schema::dropIfExists('facility_closures');
        Schema::dropIfExists('staff_leave_balances');
        Schema::dropIfExists('staff_leaves');
        Schema::dropIfExists('staff_schedules');
        Schema::dropIfExists('staff');
    }
};
