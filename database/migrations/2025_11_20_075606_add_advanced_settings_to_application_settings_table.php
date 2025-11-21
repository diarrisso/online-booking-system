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
        Schema::table('application_settings', function (Blueprint $table) {
            // ═══════════════════════════════════════════════════════════
            // NOTIFICATIONS & COMMUNICATION
            // ═══════════════════════════════════════════════════════════
            $table->boolean('sms_reminders_enabled')->default(false);
            $table->integer('sms_reminder_hours_before')->default(24);
            $table->boolean('email_reminders_enabled')->default(true);
            $table->integer('email_reminder_hours_before')->default(24);
            $table->boolean('whatsapp_notifications_enabled')->default(false);
            $table->text('default_email_signature')->nullable();
            $table->string('sms_provider')->nullable(); // twilio, vonage, etc.
            $table->json('notification_templates')->nullable(); // Custom templates

            // ═══════════════════════════════════════════════════════════
            // ONLINE BOOKING / RÉSERVATION EN LIGNE
            // ═══════════════════════════════════════════════════════════
            $table->boolean('allow_online_booking')->default(true);
            $table->integer('min_booking_notice_hours')->default(2);
            $table->integer('max_booking_advance_days')->default(60);
            $table->integer('cancellation_notice_hours')->default(24);
            $table->integer('overbooking_limit')->default(0);
            $table->integer('buffer_between_appointments')->default(0); // minutes
            $table->boolean('require_phone_verification')->default(false);
            $table->boolean('allow_guest_booking')->default(false);
            $table->json('booking_form_fields')->nullable(); // Custom fields

            // ═══════════════════════════════════════════════════════════
            // DOCUMENTS PERSONNALISÉS
            // ═══════════════════════════════════════════════════════════
            $table->string('logo_url')->nullable();
            $table->text('prescription_header_text')->nullable();
            $table->text('prescription_footer_text')->nullable();
            $table->text('invoice_header_text')->nullable();
            $table->text('invoice_footer_text')->nullable();
            $table->text('certificate_header_text')->nullable();
            $table->integer('default_print_copies')->default(1);
            $table->string('paper_size')->default('A4'); // A4, Letter
            $table->json('letterhead_settings')->nullable(); // margins, fonts, etc.

            // ═══════════════════════════════════════════════════════════
            // AUTOMATISATION
            // ═══════════════════════════════════════════════════════════
            $table->boolean('auto_send_appointment_confirmation')->default(true);
            $table->boolean('auto_send_appointment_reminder')->default(true);
            $table->boolean('auto_create_patient_record')->default(true);
            $table->boolean('auto_archive_old_records')->default(false);
            $table->integer('auto_archive_after_days')->default(365);
            $table->boolean('require_consent_before_appointment')->default(false);
            $table->boolean('auto_generate_invoice_number')->default(true);
            $table->string('invoice_number_prefix')->default('INV');
            $table->string('invoice_number_format')->default('Y-{number}'); // Format pattern

            // ═══════════════════════════════════════════════════════════
            // FINANCIAL SETTINGS
            // ═══════════════════════════════════════════════════════════
            $table->decimal('late_payment_fee_percent', 5, 2)->default(0);
            $table->integer('payment_reminder_days')->default(7);
            $table->json('accepted_payment_methods')->nullable(); // ['cash', 'card', 'transfer']
            $table->decimal('default_discount_percent', 5, 2)->default(0);
            $table->string('bank_account_iban')->nullable();
            $table->string('bank_account_bic')->nullable();
            $table->string('bank_account_name')->nullable();

            // ═══════════════════════════════════════════════════════════
            // SECURITY & COMPLIANCE
            // ═══════════════════════════════════════════════════════════
            $table->integer('session_timeout_minutes')->default(30);
            $table->boolean('require_2fa_for_staff')->default(false);
            $table->integer('data_retention_years')->default(10);
            $table->boolean('audit_log_enabled')->default(true);
            $table->boolean('gdpr_consent_required')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('application_settings', function (Blueprint $table) {
            // Notifications
            $table->dropColumn([
                'sms_reminders_enabled', 'sms_reminder_hours_before',
                'email_reminders_enabled', 'email_reminder_hours_before',
                'whatsapp_notifications_enabled', 'default_email_signature',
                'sms_provider', 'notification_templates',
            ]);

            // Online Booking
            $table->dropColumn([
                'allow_online_booking', 'min_booking_notice_hours',
                'max_booking_advance_days', 'cancellation_notice_hours',
                'overbooking_limit', 'buffer_between_appointments',
                'require_phone_verification', 'allow_guest_booking', 'booking_form_fields',
            ]);

            // Documents
            $table->dropColumn([
                'logo_url', 'prescription_header_text', 'prescription_footer_text',
                'invoice_header_text', 'invoice_footer_text', 'certificate_header_text',
                'default_print_copies', 'paper_size', 'letterhead_settings',
            ]);

            // Automation
            $table->dropColumn([
                'auto_send_appointment_confirmation', 'auto_send_appointment_reminder',
                'auto_create_patient_record', 'auto_archive_old_records',
                'auto_archive_after_days', 'require_consent_before_appointment',
                'auto_generate_invoice_number', 'invoice_number_prefix', 'invoice_number_format',
            ]);

            // Financial
            $table->dropColumn([
                'late_payment_fee_percent', 'payment_reminder_days',
                'accepted_payment_methods', 'default_discount_percent',
                'bank_account_iban', 'bank_account_bic', 'bank_account_name',
            ]);

            // Security
            $table->dropColumn([
                'session_timeout_minutes', 'require_2fa_for_staff',
                'data_retention_years', 'audit_log_enabled', 'gdpr_consent_required',
            ]);
        });
    }
};
