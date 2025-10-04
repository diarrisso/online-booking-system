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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->onDelete('cascade');
            $table->string('payment_reference')->unique(); // Référence unique du paiement

            // Montants
            $table->decimal('amount', 10, 2); // Montant du paiement

            // Méthode de paiement
            $table->enum('payment_method', [
                'cash',           // Espèces
                'credit_card',    // Carte de crédit
                'debit_card',     // Carte de débit
                'bank_transfer',  // Virement bancaire
                'check',          // Chèque
                'insurance',      // Paiement par assurance
                'online',         // Paiement en ligne
                'other'
            ]);

            // Statut du paiement
            $table->enum('status', ['pending', 'completed', 'failed', 'refunded', 'cancelled'])->default('pending');

            // Dates
            $table->timestamp('payment_date'); // Date du paiement
            $table->timestamp('processed_at')->nullable(); // Date de traitement

            // Détails de la transaction
            $table->string('transaction_id')->nullable(); // ID de transaction (pour paiements en ligne)
            $table->text('notes')->nullable();
            $table->text('receipt_path')->nullable(); // Chemin vers le reçu

            // Sécurité - Données chiffrées pour conformité RGPD/PCI
            $table->text('encrypted_card_last4')->nullable(); // 4 derniers chiffres carte (chiffré)
            $table->string('card_brand')->nullable(); // Visa, Mastercard, etc.

            // Audit trail
            $table->foreignId('processed_by')->nullable()->constrained('users');

            $table->timestamps();
            $table->softDeletes();

            // Index
            $table->index('payment_reference');
            $table->index('status');
            $table->index('payment_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
