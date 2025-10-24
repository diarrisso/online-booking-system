<?php

return [
    // Toast notifications (in-app)
    'toast' => [
        'success' => 'Success!',
        'error' => 'Error!',
        'warning' => 'Warning!',
        'info' => 'Information',
    ],

    // Appointment notifications
    'appointment' => [
        'upcoming' => 'You have an appointment with Dr. :doctor in :time',
        'confirmed' => 'Your appointment has been confirmed for :date at :time',
        'cancelled' => 'Your appointment on :date has been cancelled',
        'rescheduled' => 'Your appointment has been rescheduled to :date at :time',
        'reminder_24h' => 'Reminder: You have an appointment tomorrow at :time',
        'reminder_1h' => 'Reminder: Your appointment starts in 1 hour',
        'completed' => 'Your appointment has been marked as completed',
        'doctor_running_late' => 'Dr. :doctor is running :minutes minutes late',
        'new_appointment_request' => 'New appointment request from :patient',
    ],

    // Waiting room notifications
    'waiting_room' => [
        'checked_in' => 'You have been checked in. Current queue position: :position',
        'position_update' => 'Queue update: You are now number :position in line',
        'called' => 'Please proceed to Room :room. The doctor will see you now.',
        'almost_ready' => 'You\'re next! The doctor will be with you shortly.',
    ],

    // Medical record notifications
    'medical_record' => [
        'new_entry' => 'New medical record entry added',
        'updated' => 'Your medical record has been updated',
        'locked' => 'Medical record has been locked',
    ],

    // Prescription notifications
    'prescription' => [
        'new' => 'New prescription available: :medication',
        'ready' => 'Your prescription is ready for pickup',
        'expiring_soon' => 'Your prescription for :medication expires in :days days',
        'expired' => 'Your prescription for :medication has expired',
        'refill_approved' => 'Your prescription refill has been approved',
        'refill_denied' => 'Your prescription refill request was denied',
    ],

    // Document notifications
    'document' => [
        'new' => 'New document uploaded: :document',
        'shared' => ':user shared a document with you',
        'viewed' => 'Your document ":document" was viewed by :user',
        'downloaded' => ':user downloaded your document',
        'expiring' => 'Document ":document" expires in :days days',
    ],

    // Invoice notifications
    'invoice' => [
        'new' => 'New invoice #:number available',
        'payment_received' => 'Payment received for invoice #:number',
        'overdue' => 'Invoice #:number is now overdue',
        'payment_reminder' => 'Payment reminder: Invoice #:number due in :days days',
        'refund_processed' => 'Refund processed for invoice #:number',
    ],

    // Test results notifications
    'test_results' => [
        'available' => 'Your test results are now available',
        'abnormal' => 'Important: Abnormal test results detected. Please contact your doctor.',
        'reviewed' => 'Your test results have been reviewed by Dr. :doctor',
    ],

    // Message notifications
    'message' => [
        'new' => 'New message from :sender',
        'unread' => 'You have :count unread message(s)',
        'reply' => ':sender replied to your message',
    ],

    // Video conference notifications
    'video_conference' => [
        'starting_soon' => 'Your video consultation starts in :minutes minutes',
        'started' => 'Your video consultation has started',
        'participant_joined' => ':user joined the video call',
        'participant_left' => ':user left the video call',
        'ended' => 'Video consultation has ended',
        'missed' => 'You missed your scheduled video consultation',
    ],

    // Account notifications
    'account' => [
        'login_success' => 'Welcome back!',
        'login_failed' => 'Login failed. Please check your credentials.',
        'password_changed' => 'Your password has been changed successfully',
        'email_verified' => 'Your email address has been verified',
        'profile_updated' => 'Your profile has been updated',
        'two_factor_enabled' => 'Two-factor authentication enabled',
        'two_factor_disabled' => 'Two-factor authentication disabled',
        'unusual_activity' => 'Unusual activity detected on your account',
        'new_device' => 'New device login detected: :device from :location',
    ],

    // System notifications
    'system' => [
        'maintenance' => 'System maintenance scheduled for :date',
        'update_available' => 'A new update is available',
        'backup_complete' => 'System backup completed successfully',
        'service_restored' => 'Service has been restored',
        'feature_announcement' => 'New feature: :feature',
    ],

    // GDPR notifications
    'gdpr' => [
        'export_ready' => 'Your data export is ready for download',
        'export_failed' => 'Data export failed. Please try again.',
        'deletion_request' => 'Account deletion request received',
        'deletion_complete' => 'Your account has been permanently deleted',
        'consent_updated' => 'Your privacy preferences have been updated',
    ],

    // Family member notifications
    'family' => [
        'member_added' => ':name has been added as a family member',
        'member_removed' => ':name has been removed from your family members',
        'appointment_scheduled' => 'Appointment scheduled for :name on :date',
    ],

    // Insurance notifications
    'insurance' => [
        'claim_submitted' => 'Insurance claim submitted for invoice #:number',
        'claim_approved' => 'Insurance claim approved',
        'claim_denied' => 'Insurance claim denied. Reason: :reason',
        'coverage_expiring' => 'Your insurance coverage expires on :date',
    ],

    // Reminder notifications
    'reminder' => [
        'annual_checkup' => 'Time for your annual checkup!',
        'vaccination_due' => 'Vaccination due: :vaccine',
        'medication_refill' => 'Time to refill your medication: :medication',
        'follow_up_appointment' => 'Follow-up appointment recommended',
        'lab_work_due' => 'Lab work due: :test',
    ],

    // Emergency notifications
    'emergency' => [
        'appointment_urgent' => 'URGENT: Immediate appointment required',
        'test_critical' => 'CRITICAL: Abnormal test results require immediate attention',
        'medication_recall' => 'RECALL: Your medication :medication has been recalled',
        'contact_immediately' => 'Please contact your doctor immediately',
    ],

    // Broadcast notifications
    'broadcast' => [
        'office_closed' => 'Office closed: :reason',
        'holiday_hours' => 'Holiday hours: :hours',
        'doctor_unavailable' => 'Dr. :doctor will be unavailable :dates',
        'new_services' => 'New services now available: :services',
        'policy_update' => 'Important policy update',
    ],

    // Payment notifications
    'payment' => [
        'pending' => 'Payment pending for invoice #:number',
        'processing' => 'Processing payment for invoice #:number',
        'successful' => 'Payment successful!',
        'failed' => 'Payment failed. Please try again.',
        'refund_initiated' => 'Refund initiated',
        'refund_complete' => 'Refund completed',
    ],

    // Consent notifications
    'consent' => [
        'requested' => 'Consent required: :type',
        'granted' => 'Consent granted for :type',
        'withdrawn' => 'Consent withdrawn for :type',
        'expiring' => 'Your consent for :type expires in :days days',
    ],

    // Notification actions
    'actions' => [
        'view' => 'View',
        'dismiss' => 'Dismiss',
        'mark_read' => 'Mark as read',
        'mark_unread' => 'Mark as unread',
        'delete' => 'Delete',
        'archive' => 'Archive',
        'reply' => 'Reply',
        'download' => 'Download',
        'schedule' => 'Schedule',
        'confirm' => 'Confirm',
        'cancel' => 'Cancel',
    ],

    // Notification preferences
    'preferences' => [
        'enabled' => 'Notifications enabled',
        'disabled' => 'Notifications disabled',
        'email_enabled' => 'Email notifications enabled',
        'sms_enabled' => 'SMS notifications enabled',
        'push_enabled' => 'Push notifications enabled',
    ],
];
