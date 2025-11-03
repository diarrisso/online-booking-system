<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Pour les cliniques: Gestion des hospitalisations
     */
    public function up(): void
    {
        // Bâtiments/Ailes de la clinique
        Schema::create('hospital_buildings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 10)->unique();
            $table->text('description')->nullable();
            $table->integer('floors_count')->default(1);
            $table->enum('building_type', ['main', 'annex', 'surgical', 'emergency', 'outpatient']);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Services/Départements
        Schema::create('hospital_departments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('building_id')->constrained('hospital_buildings')->onDelete('cascade');
            $table->string('name');
            $table->string('code', 10)->unique();
            $table->enum('specialty', [
                'general_medicine',
                'surgery',
                'pediatrics',
                'maternity',
                'intensive_care',
                'emergency',
                'psychiatry',
                'geriatrics',
                'rehabilitation',
                'other'
            ]);
            $table->integer('floor_number')->nullable();
            $table->integer('total_beds');
            $table->foreignId('head_doctor_id')->nullable()->constrained('doctors');
            $table->foreignId('head_nurse_id')->nullable()->constrained('staff');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('specialty');
        });

        // Chambres
        Schema::create('hospital_rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained('hospital_departments')->onDelete('cascade');
            $table->string('room_number', 20);
            $table->enum('room_type', [
                'single',           // Chambre individuelle
                'double',           // Chambre double
                'shared',           // Chambre commune (3-6 lits)
                'intensive_care',   // Soins intensifs
                'isolation',        // Isolement
                'vip',             // Chambre VIP
                'observation'      // Salle d'observation
            ]);
            $table->integer('bed_capacity');
            $table->integer('available_beds')->default(0);
            $table->boolean('has_bathroom')->default(true);
            $table->boolean('has_oxygen')->default(false);
            $table->boolean('has_monitoring')->default(false);
            $table->decimal('daily_rate', 10, 2)->nullable();
            $table->enum('status', ['available', 'occupied', 'cleaning', 'maintenance', 'out_of_service'])->default('available');
            $table->text('equipment')->nullable()->comment('Équipements disponibles');
            $table->timestamps();

            $table->unique(['department_id', 'room_number']);
            $table->index('status');
        });

        // Lits
        Schema::create('hospital_beds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('hospital_rooms')->onDelete('cascade');
            $table->string('bed_number', 10);
            $table->enum('bed_type', ['standard', 'electric', 'intensive_care', 'bariatric', 'pediatric']);
            $table->enum('status', ['available', 'occupied', 'reserved', 'maintenance', 'blocked'])->default('available');
            $table->boolean('has_call_button')->default(true);
            $table->boolean('has_bedside_monitor')->default(false);
            $table->timestamps();

            $table->unique(['room_id', 'bed_number']);
        });

        // Hospitalisations
        Schema::create('hospitalizations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->foreignId('admitting_doctor_id')->constrained('doctors');
            $table->foreignId('department_id')->constrained('hospital_departments');
            $table->foreignId('room_id')->constrained('hospital_rooms');
            $table->foreignId('bed_id')->nullable()->constrained('hospital_beds');
            $table->string('admission_number')->unique();
            $table->timestamp('admission_datetime');
            $table->timestamp('discharge_datetime')->nullable();
            $table->enum('admission_type', [
                'emergency',        // Urgence
                'scheduled',        // Programmée
                'transfer',         // Transfert
                'observation'       // Observation
            ]);
            $table->enum('admission_reason', [
                'medical',
                'surgical',
                'diagnostic',
                'rehabilitation',
                'maternity',
                'psychiatric',
                'other'
            ]);
            $table->text('admission_diagnosis');
            $table->text('discharge_diagnosis')->nullable();
            $table->enum('discharge_type', [
                'home',             // Retour domicile
                'transfer',         // Transfert autre établissement
                'deceased',         // Décédé
                'against_advice',   // Contre avis médical
                'other'
            ])->nullable();
            $table->text('discharge_instructions')->nullable();
            $table->enum('status', ['admitted', 'in_care', 'discharge_pending', 'discharged', 'transferred'])->default('admitted');
            $table->integer('total_days')->nullable();
            $table->decimal('total_cost', 10, 2)->nullable();
            $table->json('vital_signs')->nullable()->comment('Constantes à l\'admission');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['patient_id', 'status']);
            $table->index('admission_datetime');
            $table->index('admission_number');
        });

        // Transferts entre chambres/services
        Schema::create('hospitalization_transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hospitalization_id')->constrained('hospitalizations')->onDelete('cascade');
            $table->foreignId('from_department_id')->constrained('hospital_departments');
            $table->foreignId('to_department_id')->constrained('hospital_departments');
            $table->foreignId('from_room_id')->constrained('hospital_rooms');
            $table->foreignId('to_room_id')->constrained('hospital_rooms');
            $table->foreignId('from_bed_id')->nullable()->constrained('hospital_beds');
            $table->foreignId('to_bed_id')->nullable()->constrained('hospital_beds');
            $table->timestamp('transfer_datetime');
            $table->text('reason');
            $table->foreignId('authorized_by')->constrained('users');
            $table->timestamps();

            $table->index('hospitalization_id');
        });

        // Soins infirmiers pendant hospitalisation
        Schema::create('nursing_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hospitalization_id')->constrained('hospitalizations')->onDelete('cascade');
            $table->foreignId('nurse_id')->constrained('staff');
            $table->timestamp('note_datetime');
            $table->enum('note_type', [
                'admission',        // Entrée
                'vital_signs',      // Constantes
                'medication',       // Administration médicaments
                'observation',      // Observation
                'care',            // Soins
                'incident',        // Incident
                'discharge'        // Sortie
            ]);
            $table->text('content');
            $table->json('vital_signs')->nullable();
            $table->timestamps();

            $table->index(['hospitalization_id', 'note_datetime']);
        });

        // Inventaire des chambres (draps, équipements, etc.)
        Schema::create('room_inventory', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('hospital_rooms')->onDelete('cascade');
            $table->string('item_name');
            $table->enum('category', [
                'bedding',          // Literie
                'furniture',        // Mobilier
                'medical_equipment', // Équipement médical
                'hygiene',          // Hygiène
                'electronics',      // Électronique
                'other'
            ]);
            $table->integer('quantity');
            $table->enum('condition', ['new', 'good', 'fair', 'poor', 'broken'])->default('good');
            $table->date('last_checked');
            $table->date('next_check_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['room_id', 'category']);
        });

        // Nettoyage/Entretien des chambres
        Schema::create('room_cleaning_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('hospital_rooms')->onDelete('cascade');
            $table->foreignId('staff_id')->constrained('staff')->onDelete('cascade');
            $table->enum('cleaning_type', [
                'routine',          // Nettoyage de routine
                'deep_clean',       // Nettoyage complet
                'discharge',        // Après sortie patient
                'isolation',        // Nettoyage isolement
                'maintenance'       // Maintenance
            ]);
            $table->timestamp('start_datetime');
            $table->timestamp('end_datetime')->nullable();
            $table->integer('duration_minutes')->nullable();
            $table->boolean('checklist_completed')->default(false);
            $table->json('checklist_items')->nullable();
            $table->text('notes')->nullable();
            $table->enum('quality_check', ['passed', 'failed', 'pending'])->nullable();
            $table->foreignId('checked_by')->nullable()->constrained('staff');
            $table->timestamps();

            $table->index(['room_id', 'start_datetime']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_cleaning_logs');
        Schema::dropIfExists('room_inventory');
        Schema::dropIfExists('nursing_notes');
        Schema::dropIfExists('hospitalization_transfers');
        Schema::dropIfExists('hospitalizations');
        Schema::dropIfExists('hospital_beds');
        Schema::dropIfExists('hospital_rooms');
        Schema::dropIfExists('hospital_departments');
        Schema::dropIfExists('hospital_buildings');
    }
};
