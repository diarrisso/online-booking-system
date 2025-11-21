<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApplicationSettings;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdvancedSettingsController extends Controller
{
    // ═══════════════════════════════════════════════════════════════════════════
    // NOTIFICATIONS SETTINGS
    // ═══════════════════════════════════════════════════════════════════════════

    public function notifications(): Response
    {
        $settings = ApplicationSettings::current() ?? new ApplicationSettings;

        return Inertia::render('Admin/Settings/Advanced/Notifications', [
            'settings' => $settings->only([
                'sms_reminders_enabled',
                'sms_reminder_hours_before',
                'email_reminders_enabled',
                'email_reminder_hours_before',
                'whatsapp_notifications_enabled',
                'default_email_signature',
                'sms_provider',
            ]),
        ]);
    }

    public function updateNotifications(Request $request)
    {
        $validated = $request->validate([
            'sms_reminders_enabled' => 'boolean',
            'sms_reminder_hours_before' => 'required|integer|min:1|max:168',
            'email_reminders_enabled' => 'boolean',
            'email_reminder_hours_before' => 'required|integer|min:1|max:168',
            'whatsapp_notifications_enabled' => 'boolean',
            'default_email_signature' => 'nullable|string|max:1000',
            'sms_provider' => 'nullable|string|in:twilio,vonage,messagebird,orange',
        ]);

        ApplicationSettings::updateSettings($validated);

        return back()->with('success', 'Paramètres de notification mis à jour.');
    }

    // ═══════════════════════════════════════════════════════════════════════════
    // BOOKING SETTINGS
    // ═══════════════════════════════════════════════════════════════════════════

    public function booking(): Response
    {
        $settings = ApplicationSettings::current() ?? new ApplicationSettings;

        return Inertia::render('Admin/Settings/Advanced/Booking', [
            'settings' => $settings->only([
                'allow_online_booking',
                'min_booking_notice_hours',
                'max_booking_advance_days',
                'cancellation_notice_hours',
                'overbooking_limit',
                'buffer_between_appointments',
                'require_phone_verification',
                'allow_guest_booking',
            ]),
        ]);
    }

    public function updateBooking(Request $request)
    {
        $validated = $request->validate([
            'allow_online_booking' => 'boolean',
            'min_booking_notice_hours' => 'required|integer|min:0|max:168',
            'max_booking_advance_days' => 'required|integer|min:1|max:365',
            'cancellation_notice_hours' => 'required|integer|min:0|max:168',
            'overbooking_limit' => 'required|integer|min:0|max:10',
            'buffer_between_appointments' => 'required|integer|min:0|max:60',
            'require_phone_verification' => 'boolean',
            'allow_guest_booking' => 'boolean',
        ]);

        ApplicationSettings::updateSettings($validated);

        return back()->with('success', 'Paramètres de réservation mis à jour.');
    }

    // ═══════════════════════════════════════════════════════════════════════════
    // DOCUMENTS SETTINGS
    // ═══════════════════════════════════════════════════════════════════════════

    public function documents(): Response
    {
        $settings = ApplicationSettings::current() ?? new ApplicationSettings;

        return Inertia::render('Admin/Settings/Advanced/Documents', [
            'settings' => $settings->only([
                'logo_url',
                'prescription_header_text',
                'prescription_footer_text',
                'invoice_header_text',
                'invoice_footer_text',
                'certificate_header_text',
                'default_print_copies',
                'paper_size',
                'bank_account_iban',
                'bank_account_bic',
                'bank_account_name',
            ]),
        ]);
    }

    public function updateDocuments(Request $request)
    {
        $validated = $request->validate([
            'logo_url' => 'nullable|url|max:500',
            'prescription_header_text' => 'nullable|string|max:2000',
            'prescription_footer_text' => 'nullable|string|max:1000',
            'invoice_header_text' => 'nullable|string|max:2000',
            'invoice_footer_text' => 'nullable|string|max:1000',
            'certificate_header_text' => 'nullable|string|max:2000',
            'default_print_copies' => 'required|integer|min:1|max:5',
            'paper_size' => 'required|string|in:A4,Letter,A5',
            'bank_account_iban' => 'nullable|string|max:34',
            'bank_account_bic' => 'nullable|string|max:11',
            'bank_account_name' => 'nullable|string|max:100',
        ]);

        ApplicationSettings::updateSettings($validated);

        return back()->with('success', 'Paramètres des documents mis à jour.');
    }

    // ═══════════════════════════════════════════════════════════════════════════
    // AUTOMATION SETTINGS
    // ═══════════════════════════════════════════════════════════════════════════

    public function automation(): Response
    {
        $settings = ApplicationSettings::current() ?? new ApplicationSettings;

        return Inertia::render('Admin/Settings/Advanced/Automation', [
            'settings' => $settings->only([
                'auto_send_appointment_confirmation',
                'auto_send_appointment_reminder',
                'auto_create_patient_record',
                'auto_archive_old_records',
                'auto_archive_after_days',
                'require_consent_before_appointment',
                'auto_generate_invoice_number',
                'invoice_number_prefix',
                'invoice_number_format',
                'late_payment_fee_percent',
                'payment_reminder_days',
                'default_discount_percent',
                'session_timeout_minutes',
                'require_2fa_for_staff',
                'data_retention_years',
                'audit_log_enabled',
                'gdpr_consent_required',
            ]),
        ]);
    }

    public function updateAutomation(Request $request)
    {
        $validated = $request->validate([
            'auto_send_appointment_confirmation' => 'boolean',
            'auto_send_appointment_reminder' => 'boolean',
            'auto_create_patient_record' => 'boolean',
            'auto_archive_old_records' => 'boolean',
            'auto_archive_after_days' => 'required|integer|min:30|max:3650',
            'require_consent_before_appointment' => 'boolean',
            'auto_generate_invoice_number' => 'boolean',
            'invoice_number_prefix' => 'required|string|max:10',
            'invoice_number_format' => 'required|string|max:50',
            'late_payment_fee_percent' => 'required|numeric|min:0|max:20',
            'payment_reminder_days' => 'required|integer|min:1|max:90',
            'default_discount_percent' => 'required|numeric|min:0|max:50',
            'session_timeout_minutes' => 'required|integer|min:5|max:480',
            'require_2fa_for_staff' => 'boolean',
            'data_retention_years' => 'required|integer|min:1|max:50',
            'audit_log_enabled' => 'boolean',
            'gdpr_consent_required' => 'boolean',
        ]);

        ApplicationSettings::updateSettings($validated);

        return back()->with('success', 'Paramètres d\'automatisation mis à jour.');
    }
}
