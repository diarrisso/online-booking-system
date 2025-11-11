<?php

return [
    // Authentication
    'auth' => [
        'register_success' => 'Registration successful',
        'register_error' => 'Registration error',
        'login_success' => 'Login successful',
        'logout_success' => 'Logout successful',
        'invalid_credentials' => 'The provided credentials are incorrect.',
        'access_denied_patient_only' => 'Access restricted to patients only',
        'token_refreshed' => 'Token refreshed successfully',
    ],

    // Appointments
    'appointment' => [
        'created' => 'Appointment created successfully',
        'cancelled' => 'Appointment cancelled successfully',
        'slot_unavailable' => 'This time slot is not available',
        'cannot_cancel' => 'This appointment cannot be cancelled',
        'cancel_24h_required' => 'Appointments can only be cancelled 24h in advance',
        'cancelled_by_patient' => 'Cancelled by patient',
    ],

    // Profile
    'profile' => [
        'updated' => 'Profile updated successfully',
        'password_incorrect' => 'The current password is incorrect',
        'password_changed' => 'Password changed successfully',
        'preferences_updated' => 'Preferences updated successfully',
        'account_deleted' => 'Account deleted successfully',
        'photo_updated' => 'Profile photo updated successfully',
        'photo_deleted' => 'Profile photo deleted successfully',
    ],

    // Documents
    'document' => [
        'file_not_found' => 'File not found',
        'pdf_unavailable' => 'PDF not available',
    ],

    // Messages
    'message' => [
        'sent' => 'Message sent successfully',
        'unauthorized' => 'Unauthorized',
        'marked_read' => 'Message marked as read',
    ],

    // Family Members
    'family' => [
        'added' => 'Family member added successfully',
        'updated' => 'Family member updated',
        'removed' => 'Family member removed',
    ],

    // Privacy & GDPR
    'privacy' => [
        'consent_updated' => 'Consent updated successfully',
        'data_export_requested' => 'Data export requested successfully. You will receive an email with download link within 24 hours.',
        'account_deleted' => 'Account deleted successfully. All your data has been removed.',

        // Privacy Policy
        'policy_title' => 'Privacy Policy',
        'policy_content' => 'We take the protection of your personal data very seriously. In accordance with GDPR, your data is collected only with your consent and used exclusively for managing your medical care.

Your rights:
- Right of access to your data
- Right to rectification
- Right to erasure (right to be forgotten)
- Right to data portability
- Right to object

All your medical data is encrypted and stored securely.',

        // Data Retention Policy
        'retention_title' => 'Data Retention Policy',
        'retention_content' => 'In accordance with legal and regulatory obligations:

- Medical data: retained for 20 years after last contact
- Administrative data: retained for 10 years
- Medical documents: retained according to legal obligations
- Billing data: retained for 10 years (tax obligations)

After these periods, your data is permanently deleted from our systems.',

        // Consent Types
        'consent_type' => [
            'data_processing' => 'Personal data processing',
            'medical_data' => 'Medical data',
            'marketing' => 'Marketing communications',
            'third_party_sharing' => 'Third-party sharing',
            'telemedicine' => 'Telemedicine',
        ],

        // Consent Descriptions
        'consent_description' => [
            'data_processing' => 'I authorize the processing of my personal data for managing my medical record.',
            'medical_data' => 'I authorize the collection and processing of my medical data.',
            'marketing' => 'I agree to receive marketing communications (newsletters, offers).',
            'third_party_sharing' => 'I authorize the sharing of my data with third-party partners (laboratories, pharmacies).',
            'telemedicine' => 'I agree to use telemedicine (video consultations).',
            'default' => 'Consent for :type',
        ],
    ],

    // Video Conferences
    'video' => [
        'not_found' => 'Video conference not found',
        'not_available' => 'This video conference is not available',
    ],

    // Doctor (mobile app for doctors)
    'doctor' => [
        'not_associated' => 'User not associated with a doctor',
        'invalid_date_format' => 'Invalid date format',
    ],

    // Generic errors
    'error' => [
        'patient_not_found' => 'Patient not found',
        'generic' => 'An error occurred. Please try again.',
    ],
];
