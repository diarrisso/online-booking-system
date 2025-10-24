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
        Schema::table('time_slots', function (Blueprint $table) {
            $table->enum('generation_source', ['manual', 'auto'])->default('manual')->after('is_available');
            $table->timestamp('generated_at')->nullable()->after('generation_source');
            $table->boolean('is_blocked')->default(false)->after('generated_at'); // Blocked by holiday, closure, or leave
            $table->string('blocked_reason')->nullable()->after('is_blocked');

            // Indexes for filtering
            $table->index('generation_source');
            $table->index(['is_blocked', 'is_available']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('time_slots', function (Blueprint $table) {
            $table->dropIndex(['generation_source']);
            $table->dropIndex(['is_blocked', 'is_available']);
            $table->dropColumn(['generation_source', 'generated_at', 'is_blocked', 'blocked_reason']);
        });
    }
};
