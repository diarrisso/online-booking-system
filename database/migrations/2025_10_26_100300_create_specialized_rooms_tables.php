<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Salles spécialisées pour les cliniques
     */
    public function up(): void
    {
        // Salles d'opération
        Schema::create('operating_rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->nullable()->constrained('hospital_departments')->onDelete('set null');
            $table->string('room_number', 20)->unique();
            $table->string('name');
            $table->enum('room_type', [
                'general_surgery',      // Chirurgie générale
                'cardiac_surgery',      // Chirurgie cardiaque
                'orthopedic',          // Orthopédie
                'neurosurgery',        // Neurochirurgie
                'gynecology',          // Gynécologie
                'ophthalmology',       // Ophtalmologie
                'emergency_surgery',   // Chirurgie d'urgence
                'other'
            ]);
            $table->integer('table_capacity')->default(1)->comment('Nombre de tables d\'opération');
            $table->boolean('has_anesthesia_machine')->default(true);
            $table->boolean('has_monitoring_system')->default(true);
            $table->boolean('has_ventilator')->default(true);
            $table->boolean('has_defibrillator')->default(true);
            $table->boolean('has_xray')->default(false);
            $table->boolean('is_sterile')->default(true);
            $table->enum('status', ['available', 'occupied', 'cleaning', 'maintenance', 'out_of_service'])->default('available');
            $table->text('equipment')->nullable()->comment('Équipements supplémentaires');
            $table->decimal('hourly_rate', 10, 2)->nullable()->comment('Tarif horaire d\'utilisation');
            $table->timestamps();

            $table->index('status');
            $table->index('room_type');
        });

        // Plannings des salles d'opération
        Schema::create('operating_room_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('operating_room_id')->constrained('operating_rooms')->onDelete('cascade');
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->foreignId('surgeon_id')->constrained('doctors');
            $table->foreignId('anesthetist_id')->nullable()->constrained('doctors');
            $table->string('operation_type');
            $table->text('procedure_description');
            $table->timestamp('scheduled_start');
            $table->timestamp('scheduled_end');
            $table->timestamp('actual_start')->nullable();
            $table->timestamp('actual_end')->nullable();
            $table->integer('estimated_duration_minutes');
            $table->integer('actual_duration_minutes')->nullable();
            $table->enum('priority', ['elective', 'urgent', 'emergency'])->default('elective');
            $table->enum('status', [
                'scheduled',
                'preparation',
                'in_progress',
                'completed',
                'cancelled',
                'postponed'
            ])->default('scheduled');
            $table->text('pre_operative_notes')->nullable();
            $table->text('post_operative_notes')->nullable();
            $table->json('team_members')->nullable()->comment('Équipe chirurgicale');
            $table->json('complications')->nullable();
            $table->decimal('cost', 10, 2)->nullable();
            $table->timestamps();

            $table->index(['operating_room_id', 'scheduled_start']);
            $table->index('status');
            $table->index('priority');
        });

        // Salles d'accouchement
        Schema::create('delivery_rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->nullable()->constrained('hospital_departments')->onDelete('set null');
            $table->string('room_number', 20)->unique();
            $table->string('name');
            $table->enum('room_type', [
                'natural_birth',        // Accouchement naturel
                'cesarean',            // Césarienne
                'high_risk',           // Grossesse à risque
                'water_birth'          // Accouchement dans l'eau
            ])->default('natural_birth');
            $table->boolean('has_fetal_monitor')->default(true);
            $table->boolean('has_epidural_equipment')->default(true);
            $table->boolean('has_emergency_equipment')->default(true);
            $table->boolean('has_neonatal_resuscitation')->default(true);
            $table->boolean('has_bathtub')->default(false)->comment('Pour accouchement aquatique');
            $table->enum('status', ['available', 'occupied', 'cleaning', 'maintenance', 'out_of_service'])->default('available');
            $table->text('equipment')->nullable();
            $table->decimal('base_rate', 10, 2)->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('room_type');
        });

        // Accouchements/Naissances
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained('doctors')->comment('Gynécologue/Obstétricien');
            $table->foreignId('delivery_room_id')->constrained('delivery_rooms');
            $table->foreignId('hospitalization_id')->nullable()->constrained('hospitalizations');
            $table->string('admission_number')->unique();
            $table->timestamp('admission_datetime');
            $table->timestamp('delivery_datetime')->nullable();
            $table->timestamp('discharge_datetime')->nullable();
            $table->enum('delivery_type', [
                'natural',              // Accouchement naturel
                'assisted',             // Assisté (forceps, ventouse)
                'cesarean',            // Césarienne
                'emergency_cesarean',  // Césarienne en urgence
                'water_birth'          // Accouchement aquatique
            ]);
            $table->enum('pregnancy_type', ['single', 'twins', 'triplets', 'other'])->default('single');
            $table->boolean('had_epidural')->default(false);
            $table->integer('gestational_weeks');
            $table->json('baby_details')->comment('Détails du/des bébé(s): sexe, poids, taille, APGAR');
            $table->json('complications')->nullable();
            $table->text('delivery_notes')->nullable();
            $table->text('post_delivery_notes')->nullable();
            $table->enum('status', ['admitted', 'in_labor', 'delivered', 'discharged'])->default('admitted');
            $table->decimal('total_cost', 10, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['patient_id', 'delivery_datetime']);
            $table->index('status');
        });

        // Salles d'urgence
        Schema::create('emergency_rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->nullable()->constrained('hospital_departments')->onDelete('set null');
            $table->string('room_number', 20)->unique();
            $table->string('name');
            $table->enum('room_type', [
                'triage',              // Triage
                'resuscitation',       // Réanimation
                'trauma',              // Traumatologie
                'observation',         // Observation
                'minor_injuries'       // Blessures mineures
            ]);
            $table->integer('bed_capacity')->default(1);
            $table->boolean('has_trauma_equipment')->default(true);
            $table->boolean('has_ventilator')->default(true);
            $table->boolean('has_defibrillator')->default(true);
            $table->boolean('has_crash_cart')->default(true);
            $table->enum('status', ['available', 'occupied', 'cleaning', 'maintenance', 'out_of_service'])->default('available');
            $table->text('equipment')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('room_type');
        });

        // Admissions d'urgence
        Schema::create('emergency_admissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->nullable()->constrained('patients')->onDelete('set null');
            $table->foreignId('emergency_room_id')->constrained('emergency_rooms');
            $table->foreignId('attending_doctor_id')->nullable()->constrained('doctors');
            $table->string('admission_number')->unique();
            $table->timestamp('arrival_datetime');
            $table->timestamp('triage_datetime')->nullable();
            $table->timestamp('treatment_start')->nullable();
            $table->timestamp('discharge_datetime')->nullable();
            $table->enum('triage_level', [
                'immediate',           // Rouge - Urgence vitale
                'very_urgent',        // Orange - Très urgent
                'urgent',             // Jaune - Urgent
                'less_urgent',        // Vert - Peu urgent
                'non_urgent'          // Bleu - Non urgent
            ])->comment('Classification de Manchester');
            $table->enum('arrival_mode', [
                'ambulance',
                'walk_in',
                'helicopter',
                'police',
                'other'
            ])->default('walk_in');
            $table->text('chief_complaint')->comment('Motif principal');
            $table->json('vital_signs')->nullable();
            $table->text('triage_notes')->nullable();
            $table->text('treatment_notes')->nullable();
            $table->enum('discharge_type', [
                'home',
                'admitted',            // Hospitalisé
                'transferred',
                'left_against_advice',
                'deceased',
                'other'
            ])->nullable();
            $table->text('discharge_instructions')->nullable();
            $table->enum('status', [
                'waiting',
                'triage',
                'in_treatment',
                'observation',
                'discharged',
                'admitted'
            ])->default('waiting');
            $table->decimal('total_cost', 10, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['arrival_datetime', 'triage_level']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emergency_admissions');
        Schema::dropIfExists('emergency_rooms');
        Schema::dropIfExists('deliveries');
        Schema::dropIfExists('delivery_rooms');
        Schema::dropIfExists('operating_room_schedules');
        Schema::dropIfExists('operating_rooms');
    }
};
