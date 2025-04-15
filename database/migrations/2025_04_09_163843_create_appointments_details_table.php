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
        Schema::create('appointments_details', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->enum('gender', ['Männlich', 'Weiblich', 'Divers']);
            $table->date('birth_date');
            $table->string('email');
            $table->string('phone');
            $table->text('message')->nullable();
            $table->enum('insurance_type', ['gesetzlich', 'privat']);
            $table->enum('appointment_type', ['beratung', 'behandlung'])->nullable();
            $table->string('doctor');
            $table->date('appointment_date');
            $table->time('appointment_time');
            $table->string('formatted_date');
            $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending');
            $table->string('reference_number')->unique();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments_details');
    }
};
