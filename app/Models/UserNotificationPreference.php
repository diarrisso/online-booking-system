<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserNotificationPreference extends Model
{
    protected $fillable = [
        'user_id',
        'email_appointment_reminders',
        'email_appointment_confirmations',
        'email_appointment_cancellations',
        'email_new_documents',
        'email_prescriptions',
        'email_invoices',
        'email_marketing',
        'sms_appointment_reminders',
        'sms_appointment_confirmations',
        'sms_urgent_alerts',
        'app_notifications',
        'reminder_hours_before',
        'enable_2hour_reminder',
        'quiet_hours_start',
        'quiet_hours_end',
    ];

    protected $casts = [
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
        'enable_2hour_reminder' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Check if user wants email for specific type
    public function wantsEmail(string $type): bool
    {
        $field = 'email_' . $type;
        return $this->$field ?? false;
    }

    // Check if user wants SMS for specific type
    public function wantsSms(string $type): bool
    {
        $field = 'sms_' . $type;
        return $this->$field ?? false;
    }

    // Check if current time is within quiet hours
    public function isQuietHours(): bool
    {
        if (!$this->quiet_hours_start || !$this->quiet_hours_end) {
            return false;
        }

        $now = now()->format('H:i:s');
        return $now >= $this->quiet_hours_start && $now <= $this->quiet_hours_end;
    }
}
