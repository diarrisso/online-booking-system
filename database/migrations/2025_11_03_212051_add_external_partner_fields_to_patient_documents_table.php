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
            // Fields for external partner uploads
            $table->foreignId('uploaded_by_partner_id')->nullable()->after('uploaded_by')->constrained('external_partners')->onDelete('set null');
            $table->string('uploaded_by_partner_name')->nullable()->after('uploaded_by_partner_id');
            $table->string('document_type')->nullable()->after('file_type');
            $table->string('status')->default('active')->after('is_encrypted');
            $table->json('metadata')->nullable()->after('status');
            $table->foreignId('user_id')->nullable()->after('patient_id')->constrained()->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patient_documents', function (Blueprint $table) {
            $table->dropForeign(['uploaded_by_partner_id']);
            $table->dropForeign(['user_id']);
            $table->dropColumn([
                'uploaded_by_partner_id',
                'uploaded_by_partner_name',
                'document_type',
                'status',
                'metadata',
                'user_id',
            ]);
        });
    }
};
