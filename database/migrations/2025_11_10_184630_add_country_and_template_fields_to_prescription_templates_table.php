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
        Schema::table('prescription_templates', function (Blueprint $table) {
            $table->string('country')->nullable()->after('category'); // DE, FR, GN, etc.
            $table->string('region')->nullable()->after('country'); // Europe, West Africa, etc.
            $table->boolean('is_system_template')->default(false)->after('is_public'); // Templates prédéfinis
            $table->string('template_code')->nullable()->unique()->after('is_system_template'); // DE_ANTIBIO_001
            $table->json('layout_config')->nullable()->after('warnings'); // Configuration mise en page
            $table->string('language')->default('fr')->after('country'); // fr, de, en
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prescription_templates', function (Blueprint $table) {
            $table->dropColumn([
                'country',
                'region',
                'is_system_template',
                'template_code',
                'layout_config',
                'language',
            ]);
        });
    }
};
