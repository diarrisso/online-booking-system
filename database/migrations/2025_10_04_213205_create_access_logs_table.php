<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('access_logs', function (Blueprint $table) {
            $table->id();

            // Utilisateur qui a accédé
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('user_role')->nullable(); // doctor, admin, secretary

            // Patient concerné
            $table->foreignId('patient_id')->nullable()->constrained()->cascadeOnDelete();

            // Ressource accédée (polymorphic)
            $table->string('resource_type'); // MedicalRecord, Prescription, etc.
            $table->unsignedBigInteger('resource_id');
            $table->string('resource_title')->nullable(); // Titre de la ressource

            // Action effectuée
            $table->enum('action', [
                'view',           // Consultation
                'create',         // Création
                'update',         // Modification
                'delete',         // Suppression
                'download',       // Téléchargement
                'print',          // Impression
                'export',         // Export
                'share',          // Partage
                'search'          // Recherche
            ]);

            // Détails de l'accès
            $table->text('description')->nullable();
            $table->json('changes')->nullable(); // Détails des modifications (avant/après)
            $table->json('metadata')->nullable(); // Données supplémentaires

            // Contexte technique
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->string('device_type')->nullable(); // desktop, mobile, tablet
            $table->string('browser')->nullable();
            $table->string('platform')->nullable(); // windows, mac, linux, ios, android

            // Localisation
            $table->string('location')->nullable(); // Pays, ville si disponible
            $table->string('session_id')->nullable();

            // Durée et performance
            $table->timestamp('accessed_at');
            $table->integer('duration_seconds')->nullable(); // Temps passé sur la page

            // RGPD et conformité
            $table->boolean('is_legitimate_access')->default(true); // Accès légitime
            $table->text('justification')->nullable(); // Justification si demandée
            $table->boolean('is_flagged')->default(false); // Accès suspect
            $table->text('flag_reason')->nullable();

            // Audit
            $table->timestamps();

            $table->index(['user_id', 'accessed_at']);
            $table->index(['patient_id', 'accessed_at']);
            $table->index(['resource_type', 'resource_id']);
            $table->index('accessed_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('access_logs');
    }
};
