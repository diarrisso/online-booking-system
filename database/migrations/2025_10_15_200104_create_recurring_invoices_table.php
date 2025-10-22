<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recurring_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('recurring_number')->unique();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->nullable()->constrained()->nullOnDelete();

            // Fréquence de récurrence
            $table->enum('frequency', ['daily', 'weekly', 'biweekly', 'monthly', 'quarterly', 'yearly'])->default('monthly');
            $table->integer('interval')->default(1); // Tous les X frequency (ex: tous les 2 mois)

            // Montants
            $table->decimal('subtotal', 10, 2);
            $table->decimal('tax_rate', 5, 2)->default(0);
            $table->decimal('tax_amount', 10, 2)->default(0);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('total', 10, 2);

            // Assurance
            $table->foreignId('insurance_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('insurance_coverage', 10, 2)->default(0);
            $table->decimal('patient_responsibility', 10, 2);

            // Description et notes
            $table->string('description');
            $table->text('notes')->nullable();

            // Dates
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->date('next_generation_date');
            $table->date('last_generated_at')->nullable();

            // Statut
            $table->enum('status', ['active', 'paused', 'completed', 'cancelled'])->default('active');

            // Limites
            $table->integer('max_occurrences')->nullable(); // Nombre max de factures à générer
            $table->integer('generated_count')->default(0); // Nombre de factures déjà générées

            // Auto-send
            $table->boolean('auto_send_email')->default(false);
            $table->boolean('auto_send_sms')->default(false);

            // Audit
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });

        // Table pivot pour les factures générées
        Schema::create('recurring_invoice_generated', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recurring_invoice_id')->constrained()->cascadeOnDelete();
            $table->foreignId('invoice_id')->constrained()->cascadeOnDelete();
            $table->date('generation_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recurring_invoice_generated');
        Schema::dropIfExists('recurring_invoices');
    }
};
