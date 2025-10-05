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
        Schema::create('user_notification_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Email preferences
            $table->boolean('email_appointment_reminders')->default(true);
            $table->boolean('email_appointment_confirmations')->default(true);
            $table->boolean('email_appointment_cancellations')->default(true);
            $table->boolean('email_new_documents')->default(true);
            $table->boolean('email_prescriptions')->default(true);
            $table->boolean('email_invoices')->default(true);
            $table->boolean('email_marketing')->default(false);

            // SMS preferences
            $table->boolean('sms_appointment_reminders')->default(true);
            $table->boolean('sms_appointment_confirmations')->default(false);
            $table->boolean('sms_urgent_alerts')->default(true);

            // In-app preferences
            $table->boolean('app_notifications')->default(true);

            // Reminder timing
            $table->integer('reminder_hours_before')->default(24);
            $table->boolean('enable_2hour_reminder')->default(true);

            // Quiet hours
            $table->time('quiet_hours_start')->nullable();
            $table->time('quiet_hours_end')->nullable();

            $table->timestamps();

            $table->unique('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_notification_preferences');
    }
};
