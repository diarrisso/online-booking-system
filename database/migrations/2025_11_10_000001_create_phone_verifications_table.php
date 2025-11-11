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
        Schema::create('phone_verifications', function (Blueprint $table) {
            $table->id();
            $table->string('phone_number')->index(); // Format: +224XXXXXXXXX
            $table->string('code', 6); // Code OTP à 6 chiffres
            $table->enum('purpose', ['login', 'register', 'reset_password'])->default('login');
            $table->boolean('verified')->default(false);
            $table->timestamp('expires_at'); // Expire après 5 minutes
            $table->ipAddress('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->unsignedInteger('attempts')->default(0); // Tentatives de vérification
            $table->timestamps();

            // Index pour optimisation
            $table->index(['phone_number', 'verified', 'expires_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phone_verifications');
    }
};
