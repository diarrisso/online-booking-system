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
        Schema::table('invoices', function (Blueprint $table) {
            // Add discount fields
            if (! Schema::hasColumn('invoices', 'discount_code')) {
                $table->string('discount_code', 50)->nullable()->after('total');
            }
            if (! Schema::hasColumn('invoices', 'discount_amount')) {
                $table->decimal('discount_amount', 10, 2)->default(0)->after('total');
            }

            // Add currency
            if (! Schema::hasColumn('invoices', 'currency')) {
                $table->string('currency', 3)->default('EUR')->after('total');
            }

            // Add payment terms
            if (! Schema::hasColumn('invoices', 'payment_terms_days')) {
                $table->integer('payment_terms_days')->default(30)->after('total');
            }

            // Add metadata for tracking
            if (! Schema::hasColumn('invoices', 'metadata')) {
                $table->json('metadata')->nullable()->after('total')->comment('Additional invoice data');
            }
        });

        Schema::table('invoice_items', function (Blueprint $table) {
            // Add service code reference
            if (! Schema::hasColumn('invoice_items', 'service_code')) {
                $table->string('service_code', 50)->nullable()->after('description');
            }

            // Separate unit price and total
            if (! Schema::hasColumn('invoice_items', 'unit_price')) {
                $table->decimal('unit_price', 10, 2)->after('quantity');
            }

            // Add tax details per item
            if (! Schema::hasColumn('invoice_items', 'tax_rate')) {
                $table->decimal('tax_rate', 5, 2)->default(0)->after('quantity');
            }
            if (! Schema::hasColumn('invoice_items', 'tax_amount')) {
                $table->decimal('tax_amount', 10, 2)->default(0)->after('quantity');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn([
                'discount_code',
                'discount_amount',
                'currency',
                'payment_terms_days',
                'metadata',
            ]);
        });

        Schema::table('invoice_items', function (Blueprint $table) {
            $table->dropColumn([
                'service_code',
                'tax_rate',
                'tax_amount',
            ]);
        });
    }
};
