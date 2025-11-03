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
        Schema::create('appointment_type_service_pricing', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_type_id')->constrained('appointment_types')->onDelete('cascade');
            $table->foreignId('service_pricing_id')->constrained('service_pricing')->onDelete('cascade');
            $table->boolean('is_default')->default(true);
            $table->integer('quantity')->default(1);
            $table->timestamps();

            // Unique constraint to prevent duplicate associations
            $table->unique(['appointment_type_id', 'service_pricing_id'], 'appointment_type_pricing_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointment_type_service_pricing');
    }
};
