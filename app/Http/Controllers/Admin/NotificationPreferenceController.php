<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserNotificationPreference;
use Illuminate\Http\Request;
use Inertia\Inertia;

class NotificationPreferenceController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $preferences = UserNotificationPreference::firstOrCreate(
            ['user_id' => $user->id],
            [
                'email_appointment_reminders' => true,
                'email_appointment_confirmations' => true,
                'email_appointment_cancellations' => true,
                'email_new_documents' => true,
                'email_prescriptions' => true,
                'email_invoices' => true,
                'email_marketing' => false,
                'sms_appointment_reminders' => true,
                'sms_appointment_confirmations' => false,
                'sms_urgent_alerts' => true,
                'app_notifications' => true,
                'reminder_hours_before' => 24,
                'enable_2hour_reminder' => true,
            ]
        );

        return Inertia::render('Admin/NotificationPreferences/Index', [
            'preferences' => $preferences,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'email_appointment_reminders' => 'boolean',
            'email_appointment_confirmations' => 'boolean',
            'email_appointment_cancellations' => 'boolean',
            'email_new_documents' => 'boolean',
            'email_prescriptions' => 'boolean',
            'email_invoices' => 'boolean',
            'email_marketing' => 'boolean',
            'sms_appointment_reminders' => 'boolean',
            'sms_appointment_confirmations' => 'boolean',
            'sms_urgent_alerts' => 'boolean',
            'app_notifications' => 'boolean',
            'reminder_hours_before' => 'integer|min:1|max:72',
            'enable_2hour_reminder' => 'boolean',
            'quiet_hours_start' => 'nullable|date_format:H:i',
            'quiet_hours_end' => 'nullable|date_format:H:i',
        ]);

        $user = auth()->user();

        $preferences = UserNotificationPreference::updateOrCreate(
            ['user_id' => $user->id],
            $validated
        );

        return back()->with('success', 'Préférences de notification mises à jour avec succès.');
    }
}
