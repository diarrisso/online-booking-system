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
        // Table des partenaires externes (Labos, Fournisseurs, Pharmacies)
        Schema::create('external_partners', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['laboratory', 'pharmacy', 'supplier', 'imaging_center', 'other']);
            $table->string('company_name')->nullable();
            $table->string('siret', 14)->nullable()->unique();
            $table->string('contact_name')->nullable();
            $table->string('contact_email');
            $table->string('contact_phone')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('postal_code', 10)->nullable();
            $table->string('country', 2)->default('FR');
            $table->string('website')->nullable();
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $table->json('allowed_endpoints')->nullable()->comment('Endpoints autorisés pour ce partenaire');
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('type');
            $table->index('status');
        });

        // Tokens API pour partenaires
        Schema::create('partner_api_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('external_partner_id')->constrained('external_partners')->onDelete('cascade');
            $table->string('name')->comment('Nom du token (ex: Production, Test)');
            $table->string('token', 64)->unique();
            $table->text('scopes')->nullable()->comment('Permissions du token');
            $table->string('ip_whitelist')->nullable()->comment('IPs autorisées (séparées par virgule)');
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index('token');
            $table->index('is_active');
        });

        // Résultats de laboratoire reçus
        Schema::create('laboratory_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->foreignId('external_partner_id')->constrained('external_partners')->onDelete('cascade');
            $table->foreignId('prescription_id')->nullable()->constrained('prescriptions')->onDelete('set null');
            $table->string('reference_number')->unique();
            $table->string('test_type')->comment('Type d\'analyse (sang, urine, etc.)');
            $table->text('test_name');
            $table->date('test_date');
            $table->date('result_date');
            $table->enum('status', ['pending', 'partial', 'completed', 'cancelled'])->default('pending');
            $table->json('results')->comment('Résultats structurés');
            $table->text('interpretation')->nullable()->comment('Interprétation médicale');
            $table->text('comments')->nullable();
            $table->string('pdf_path')->nullable();
            $table->boolean('is_critical')->default(false)->comment('Valeurs critiques');
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->foreignId('read_by')->nullable()->constrained('users');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['patient_id', 'status']);
            $table->index('test_date');
            $table->index('is_critical');
        });

        // Commandes fournisseurs
        Schema::create('supplier_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('external_partner_id')->constrained('external_partners')->onDelete('cascade');
            $table->string('order_number')->unique();
            $table->date('order_date');
            $table->date('expected_delivery_date')->nullable();
            $table->date('actual_delivery_date')->nullable();
            $table->enum('status', ['draft', 'sent', 'confirmed', 'partially_received', 'received', 'cancelled'])->default('draft');
            $table->json('items')->comment('Articles commandés');
            $table->decimal('total_amount', 10, 2);
            $table->text('notes')->nullable();
            $table->string('delivery_tracking')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();

            $table->index('order_date');
            $table->index('status');
        });

        // Logs d'accès API externe
        Schema::create('partner_api_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('external_partner_id')->constrained('external_partners')->onDelete('cascade');
            $table->foreignId('partner_api_token_id')->nullable()->constrained('partner_api_tokens')->onDelete('set null');
            $table->string('endpoint');
            $table->string('method', 10);
            $table->integer('status_code');
            $table->ipAddress('ip_address');
            $table->text('user_agent')->nullable();
            $table->json('request_data')->nullable();
            $table->json('response_data')->nullable();
            $table->integer('response_time_ms')->nullable()->comment('Temps de réponse en millisecondes');
            $table->text('error_message')->nullable();
            $table->timestamp('created_at');

            $table->index(['external_partner_id', 'created_at']);
            $table->index('status_code');
        });

        // Ordonnances envoyées aux pharmacies
        Schema::create('pharmacy_prescriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prescription_id')->constrained('prescriptions')->onDelete('cascade');
            $table->foreignId('pharmacy_id')->constrained('external_partners')->onDelete('cascade');
            $table->enum('status', ['sent', 'received', 'dispensed', 'rejected'])->default('sent');
            $table->timestamp('sent_at');
            $table->timestamp('dispensed_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->json('dispensed_items')->nullable();
            $table->timestamps();

            $table->index(['prescription_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pharmacy_prescriptions');
        Schema::dropIfExists('partner_api_logs');
        Schema::dropIfExists('supplier_orders');
        Schema::dropIfExists('laboratory_results');
        Schema::dropIfExists('partner_api_tokens');
        Schema::dropIfExists('external_partners');
    }
};
