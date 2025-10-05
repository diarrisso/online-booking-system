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
        Schema::create('medical_inventory_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('reference_code')->unique();
            $table->enum('category', [
                'medication',
                'medical_equipment',
                'consumables',
                'office_supplies',
                'other'
            ]);
            $table->text('description')->nullable();
            $table->integer('quantity')->default(0);
            $table->integer('minimum_stock')->default(10);
            $table->string('unit')->default('piece'); // piece, box, bottle, etc.
            $table->decimal('unit_price', 10, 2)->default(0);
            $table->date('expiration_date')->nullable();
            $table->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();
            $table->string('storage_location')->nullable();
            $table->string('batch_number')->nullable();
            $table->enum('status', ['active', 'low_stock', 'expired', 'discontinued'])->default('active');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['category', 'status']);
            $table->index('expiration_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medical_inventory_items');
    }
};
