<?php

return [
    // Common email elements
    'greeting' => 'Hello :name,',
    'greeting_default' => 'Hello,',
    'regards' => 'Best regards,',
    'signature' => 'The :app Team',
    'footer' => 'If you have any questions, please contact us.',
    'copyright' => '© :year :app. All rights reserved.',
    'trouble_clicking' => 'If you\'re having trouble clicking the ":action" button, copy and paste the URL below into your web browser:',

    // Action buttons
    'action' => [
        'view_appointment' => 'View Appointment',
        'confirm_appointment' => 'Confirm Appointment',
        'cancel_appointment' => 'Cancel Appointment',
        'reschedule_appointment' => 'Reschedule Appointment',
        'download_document' => 'Download Document',
        'download_invoice' => 'Download Invoice',
        'download_prescription' => 'Download Prescription',
        'view_document' => 'View Document',
        'view_invoice' => 'View Invoice',
        'view_results' => 'View Results',
        'access_dashboard' => 'Access Dashboard',
        'manage_account' => 'Manage Account',
        'reset_password' => 'Reset Password',
        'verify_email' => 'Verify Email Address',
        'view_notification' => 'View Notification',
    ],

    // Appointment emails
    'appointment' => [
        'confirmation' => [
            'subject' => 'Appointment Confirmation - :date at :time',
            'title' => 'Your Appointment is Confirmed',
            'intro' => 'Thank you for booking an appointment with us.',
            'details' => 'Appointment Details:',
            'date' => 'Date',
            'time' => 'Time',
            'doctor' => 'Doctor',
            'type' => 'Type',
            'location' => 'Location',
            'duration' => 'Duration',
            'notes' => 'Notes',
            'what_to_bring' => 'What to Bring:',
            'items_to_bring' => [
                'Insurance card',
                'Photo ID',
                'List of current medications',
                'Previous medical records (if applicable)',
            ],
            'reminder' => 'Please arrive 10 minutes early for registration.',
            'cancellation_policy' => 'Please notify us at least 24 hours in advance if you need to cancel or reschedule.',
        ],

        'reminder' => [
            'subject' => 'Appointment Reminder - Tomorrow at :time',
            'subject_today' => 'Appointment Reminder - Today at :time',
            'title' => 'Appointment Reminder',
            'intro' => 'This is a friendly reminder about your upcoming appointment.',
            'tomorrow' => 'Your appointment is scheduled for tomorrow at :time.',
            'today' => 'Your appointment is scheduled for today at :time.',
            'prepare' => 'Please remember to bring your insurance card and photo ID.',
        ],

        'cancellation' => [
            'subject' => 'Appointment Cancelled - :date at :time',
            'title' => 'Appointment Cancelled',
            'intro' => 'Your appointment has been cancelled.',
            'reason' => 'Cancellation Reason:',
            'rebook' => 'Would you like to schedule another appointment?',
            'contact' => 'If you did not request this cancellation, please contact us immediately.',
        ],

        'rescheduled' => [
            'subject' => 'Appointment Rescheduled - New Date: :date at :time',
            'title' => 'Appointment Rescheduled',
            'intro' => 'Your appointment has been rescheduled.',
            'old_date' => 'Previous Date:',
            'new_date' => 'New Date:',
            'confirm' => 'Please confirm this new appointment date.',
        ],

        'cancelled_by_doctor' => [
            'subject' => 'Appointment Cancellation Notice',
            'title' => 'Appointment Cancelled by Doctor',
            'intro' => 'Unfortunately, your scheduled appointment has been cancelled by the doctor.',
            'apology' => 'We sincerely apologize for any inconvenience this may cause.',
            'reschedule_offer' => 'We would be happy to help you reschedule at your earliest convenience.',
        ],
    ],

    // Invoice emails
    'invoice' => [
        'ready' => [
            'subject' => 'Invoice #:number - Payment Due',
            'title' => 'Your Invoice is Ready',
            'intro' => 'Your invoice for the appointment on :date is now available.',
            'invoice_number' => 'Invoice Number:',
            'amount_due' => 'Amount Due:',
            'due_date' => 'Due Date:',
            'payment_methods' => 'Payment Methods:',
            'late_payment' => 'Late payments may incur additional fees.',
        ],

        'payment_received' => [
            'subject' => 'Payment Received - Invoice #:number',
            'title' => 'Payment Received',
            'intro' => 'Thank you! We have received your payment.',
            'payment_amount' => 'Payment Amount:',
            'payment_date' => 'Payment Date:',
            'payment_method' => 'Payment Method:',
            'receipt' => 'Receipt:',
            'balance' => 'Remaining Balance:',
        ],

        'overdue' => [
            'subject' => 'Overdue Invoice Reminder - Invoice #:number',
            'title' => 'Payment Overdue',
            'intro' => 'This is a reminder that invoice #:number is now overdue.',
            'original_due_date' => 'Original Due Date:',
            'days_overdue' => 'Days Overdue:',
            'late_fee' => 'Late Fee:',
            'total_amount' => 'Total Amount Due:',
            'urgent' => 'Please submit payment as soon as possible to avoid additional fees.',
        ],
    ],

    // Document emails
    'document' => [
        'uploaded' => [
            'subject' => 'New Document Available',
            'title' => 'New Document Uploaded',
            'intro' => 'A new document has been uploaded to your account.',
            'document_name' => 'Document Name:',
            'document_type' => 'Document Type:',
            'uploaded_by' => 'Uploaded By:',
            'uploaded_date' => 'Upload Date:',
            'secure_access' => 'This document is securely stored and accessible only to you.',
        ],

        'shared' => [
            'subject' => 'Document Shared With You',
            'title' => 'Document Shared',
            'intro' => ':sender has shared a document with you.',
            'expires' => 'This link expires on :date.',
        ],
    ],

    // Prescription emails
    'prescription' => [
        'ready' => [
            'subject' => 'Your Prescription is Ready',
            'title' => 'Prescription Ready',
            'intro' => 'Your prescription has been prepared and is ready for pickup or delivery.',
            'prescription_number' => 'Prescription Number:',
            'medication' => 'Medication:',
            'dosage' => 'Dosage:',
            'quantity' => 'Quantity:',
            'refills' => 'Refills:',
            'pickup_location' => 'Pickup Location:',
            'important_instructions' => 'Important Instructions:',
            'expires' => 'This prescription expires on :date.',
        ],

        'refill_reminder' => [
            'subject' => 'Prescription Refill Reminder',
            'title' => 'Time to Refill Your Prescription',
            'intro' => 'Your prescription for :medication will expire soon.',
            'current_supply' => 'Your current supply should last until approximately :date.',
            'refills_remaining' => 'Refills Remaining: :count',
            'contact_doctor' => 'Please contact your doctor if you need a new prescription.',
        ],
    ],

    // Test results emails
    'test_results' => [
        'available' => [
            'subject' => 'Test Results Available',
            'title' => 'Your Test Results Are Ready',
            'intro' => 'The results from your recent tests are now available.',
            'test_date' => 'Test Date:',
            'test_type' => 'Test Type:',
            'reviewed_by' => 'Reviewed By:',
            'follow_up' => 'Follow-up Appointment:',
            'urgent' => 'Please schedule a follow-up appointment to discuss your results.',
            'normal' => 'Your test results are within normal ranges.',
        ],
    ],

    // Welcome email
    'welcome' => [
        'subject' => 'Welcome to :app',
        'title' => 'Welcome!',
        'intro' => 'Thank you for registering with :app.',
        'getting_started' => 'Getting Started:',
        'features' => [
            'Book appointments online 24/7',
            'Access your medical records',
            'Receive appointment reminders',
            'View test results and prescriptions',
            'Communicate securely with your healthcare providers',
        ],
        'explore' => 'Explore your dashboard to get started.',
        'support' => 'If you need any assistance, our support team is here to help.',
    ],

    // Account verification
    'verification' => [
        'subject' => 'Verify Your Email Address',
        'title' => 'Email Verification Required',
        'intro' => 'Please verify your email address to complete your registration.',
        'expires' => 'This verification link expires in :minutes minutes.',
        'no_action' => 'If you did not create an account, no further action is required.',
    ],

    // Password reset
    'password_reset' => [
        'subject' => 'Reset Your Password',
        'title' => 'Password Reset Request',
        'intro' => 'You are receiving this email because we received a password reset request for your account.',
        'expires' => 'This password reset link expires in :minutes minutes.',
        'no_action' => 'If you did not request a password reset, no further action is required.',
    ],

    // Two-factor authentication
    'two_factor' => [
        'subject' => 'Two-Factor Authentication Code',
        'title' => 'Your Verification Code',
        'intro' => 'Your two-factor authentication code is:',
        'code' => 'Code: :code',
        'expires' => 'This code expires in :minutes minutes.',
        'not_you' => 'If you did not attempt to log in, please secure your account immediately.',
    ],

    // Bulk notification
    'bulk_notification' => [
        'subject' => 'Important Notification from :app',
        'title' => 'Important Notification',
        'intro' => 'We have an important message for you.',
    ],

    // Waiting room
    'waiting_room' => [
        'checked_in' => [
            'subject' => 'Successfully Checked In',
            'title' => 'Check-In Confirmed',
            'intro' => 'You have been successfully checked in for your appointment.',
            'queue_position' => 'Current Queue Position:',
            'estimated_wait' => 'Estimated Wait Time:',
        ],

        'called' => [
            'subject' => 'You\'re Being Called',
            'title' => 'Please Proceed to Examination Room',
            'intro' => 'The doctor is ready to see you now.',
            'room_number' => 'Room Number:',
        ],
    ],

    // GDPR
    'gdpr' => [
        'export_ready' => [
            'subject' => 'Your Data Export is Ready',
            'title' => 'Data Export Complete',
            'intro' => 'Your requested data export is ready for download.',
            'expires' => 'This download link expires in :hours hours.',
            'contents' => 'The export contains all your personal data stored in our system.',
        ],

        'deletion_confirmation' => [
            'subject' => 'Account Deletion Confirmation',
            'title' => 'Account Deletion Request',
            'intro' => 'We have received your request to delete your account.',
            'warning' => 'This action is permanent and cannot be undone.',
            'confirm_by' => 'Please confirm by :date, or this request will be cancelled.',
            'what_deleted' => 'The following data will be permanently deleted:',
        ],
    ],
];
