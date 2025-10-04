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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique(); // Numéro de facture unique
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('appointment_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade');

            // Montants
            $table->decimal('subtotal', 10, 2); // Sous-total
            $table->decimal('tax_rate', 5, 2)->default(0); // Taux TVA
            $table->decimal('tax_amount', 10, 2)->default(0); // Montant TVA
            $table->decimal('discount', 10, 2)->default(0); // Remise
            $table->decimal('total', 10, 2); // Total

            // Statut de paiement
            $table->enum('payment_status', ['pending', 'partial', 'paid', 'overdue', 'cancelled'])->default('pending');
            $table->decimal('paid_amount', 10, 2)->default(0); // Montant payé
            $table->decimal('balance', 10, 2); // Reste à payer

            // Dates
            $table->date('issue_date'); // Date d'émission
            $table->date('due_date'); // Date d'échéance
            $table->date('paid_date')->nullable(); // Date de paiement

            // Assurance et sécurité sociale
            $table->foreignId('insurance_id')->nullable()->constrained()->onDelete('set null');
            $table->decimal('insurance_coverage', 10, 2)->default(0); // Part assurance
            $table->decimal('patient_responsibility', 10, 2); // Part patient
            $table->boolean('sent_to_insurance')->default(false); // Envoyé à l'assurance
            $table->timestamp('insurance_sent_at')->nullable();

            // Notes et documents
            $table->text('notes')->nullable();
            $table->string('pdf_path')->nullable(); // Chemin vers PDF généré

            // Audit trail
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');

            $table->timestamps();
            $table->softDeletes(); // Pour la conformité RGPD

            // Index pour performances
            $table->index('invoice_number');
            $table->index('payment_status');
            $table->index('issue_date');
            $table->index('due_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
