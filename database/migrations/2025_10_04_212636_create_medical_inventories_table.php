<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medical_inventories', function (Blueprint $table) {
            $table->id();

            // Article
            $table->string('item_code')->unique(); // Code interne
            $table->string('name');
            $table->text('description')->nullable();
            $table->enum('category', [
                'medication',        // Médicament
                'consumable',       // Consommable (seringues, gants, etc.)
                'equipment',        // Équipement médical
                'vaccine',          // Vaccin
                'reagent',          // Réactif
                'dressing',         // Pansement
                'surgical',         // Matériel chirurgical
                'diagnostic',       // Matériel diagnostic
                'office_supply',    // Fourniture bureau
                'cleaning',         // Produit d'entretien
                'other'
            ]);
            $table->string('subcategory')->nullable();

            // Identification produit
            $table->string('manufacturer')->nullable();
            $table->string('brand')->nullable();
            $table->string('model_number')->nullable();
            $table->string('barcode')->nullable();
            $table->string('gtin')->nullable(); // Global Trade Item Number

            // Stock
            $table->integer('quantity')->default(0);
            $table->string('unit')->default('unit'); // unit, box, bottle, vial, etc.
            $table->integer('min_quantity')->default(5); // Seuil minimum
            $table->integer('max_quantity')->nullable(); // Stock maximum
            $table->integer('reorder_point')->nullable(); // Point de réapprovisionnement
            $table->integer('reorder_quantity')->nullable(); // Quantité à commander

            // Localisation
            $table->string('storage_location')->nullable(); // Armoire, frigo, etc.
            $table->string('shelf_number')->nullable();
            $table->boolean('requires_cold_storage')->default(false);
            $table->decimal('storage_temp_min', 5, 2)->nullable(); // °C
            $table->decimal('storage_temp_max', 5, 2)->nullable();

            // Dates
            $table->date('expiry_date')->nullable();
            $table->integer('days_before_expiry_alert')->default(30);
            $table->string('lot_number')->nullable();
            $table->date('received_date')->nullable();

            // Coûts
            $table->decimal('unit_cost', 10, 2)->nullable();
            $table->decimal('total_value', 10, 2)->nullable();
            $table->string('supplier')->nullable();
            $table->string('supplier_reference')->nullable();

            // Prescription nécessaire
            $table->boolean('requires_prescription')->default(false);
            $table->boolean('is_controlled_substance')->default(false);
            $table->text('controlled_substance_details')->nullable();

            // Alertes
            $table->boolean('is_low_stock')->default(false);
            $table->boolean('is_expired')->default(false);
            $table->boolean('is_expiring_soon')->default(false);
            $table->boolean('is_out_of_stock')->default(false);

            // Status
            $table->enum('status', [
                'in_stock',
                'low_stock',
                'out_of_stock',
                'expired',
                'discontinued',
                'recalled'
            ])->default('in_stock');
            $table->boolean('is_active')->default(true);

            // Tracking
            $table->integer('total_used')->default(0);
            $table->integer('total_received')->default(0);
            $table->timestamp('last_restocked_at')->nullable();
            $table->timestamp('last_used_at')->nullable();

            // Notes
            $table->text('usage_instructions')->nullable();
            $table->text('notes')->nullable();
            $table->text('recall_information')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        // Table pour l'historique des mouvements de stock
        Schema::create('inventory_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inventory_id')->constrained('medical_inventories')->cascadeOnDelete();
            $table->enum('type', [
                'in',              // Entrée
                'out',             // Sortie
                'adjustment',      // Ajustement
                'transfer',        // Transfert
                'expired',         // Périmé
                'damaged',         // Endommagé
                'return'          // Retour
            ]);
            $table->integer('quantity');
            $table->integer('quantity_before');
            $table->integer('quantity_after');
            $table->text('reason')->nullable();
            $table->text('notes')->nullable();

            // Si utilisé pour un patient
            $table->foreignId('patient_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained()->nullOnDelete();

            // Coût
            $table->decimal('unit_cost', 10, 2)->nullable();
            $table->decimal('total_cost', 10, 2)->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_movements');
        Schema::dropIfExists('medical_inventories');
    }
};
