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
        Schema::create('internal_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('to_user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('to_role')->nullable(); // Si envoi à un rôle (secretary, admin)
            $table->foreignId('patient_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('consultation_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('subject'); // Sujet du message
            $table->text('message'); // Contenu du message
            $table->enum('priority', ['low', 'normal', 'high', 'urgent'])->default('normal');
            $table->enum('type', ['general', 'prescription', 'appointment', 'certificate', 'urgent'])->default('general');
            $table->timestamp('read_at')->nullable(); // Quand le message a été lu
            $table->timestamp('processed_at')->nullable(); // Quand l'action a été traitée
            $table->foreignId('processed_by')->nullable()->constrained('users');
            $table->text('response')->nullable(); // Réponse de la secrétaire
            $table->timestamps();

            $table->index(['to_user_id', 'read_at']);
            $table->index(['to_role', 'read_at']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('internal_messages');
    }
};
