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
        Schema::create('holidays', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('date');
            $table->string('country_code', 2); // ISO 3166-1 alpha-2
            $table->boolean('is_recurring')->default(false); // e.g., Christmas
            $table->enum('type', ['public', 'regional', 'custom'])->default('public');
            $table->boolean('is_active')->default(true);
            $table->string('source')->nullable(); // 'api', 'manual'
            $table->timestamps();

            // Prevent duplicate holidays on same date
            $table->unique(['date', 'country_code']);

            // Indexes for efficient queries
            $table->index(['date', 'is_active']);
            $table->index(['country_code', 'is_active']);
            $table->index('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('holidays');
    }
};
