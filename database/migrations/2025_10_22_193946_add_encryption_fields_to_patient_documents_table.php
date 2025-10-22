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
        Schema::table('patient_documents', function (Blueprint $table) {
            $table->boolean('is_encrypted')->default(true)->after('is_shared_with_patient');
            $table->string('encryption_algorithm')->default('AES-256-CBC')->after('is_encrypted');
            $table->timestamp('encrypted_at')->nullable()->after('encryption_algorithm');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patient_documents', function (Blueprint $table) {
            $table->dropColumn(['is_encrypted', 'encryption_algorithm', 'encrypted_at']);
        });
    }
};
