<?php

return [
    // Privacy & GDPR Titles
    'title' => 'Privacy & GDPR',
    'subtitle' => 'Manage your personal data and consents',

    // Consent Management
    'consents' => [
        'title' => 'My Consents',
        'no_consents' => 'No consents to manage',
        'given' => 'Given on',
        'withdrawn' => 'Withdrawn on',
        'update_success' => 'Consent updated successfully',
        'granted' => 'Consent granted',
        'revoked' => 'Consent revoked',

        // Consent Types
        'types' => [
            'data_processing' => 'Personal data processing',
            'medical_data' => 'Medical data',
            'marketing' => 'Marketing communications',
            'third_party_sharing' => 'Third party sharing',
            'telemedicine' => 'Telemedicine',
        ],

        // Consent Descriptions
        'descriptions' => [
            'data_processing' => 'I authorize the processing of my personal data for the management of my medical file.',
            'medical_data' => 'I authorize the collection and processing of my medical data.',
            'marketing' => 'I accept to receive marketing communications (newsletters, offers).',
            'third_party_sharing' => 'I authorize the sharing of my data with third party partners (laboratories, pharmacies).',
            'telemedicine' => 'I accept the use of telemedicine (video consultations).',
        ],
    ],

    // Data Rights (GDPR Articles)
    'rights' => [
        'title' => 'My GDPR Rights',
        'export' => [
            'title' => 'Export my data',
            'description' => 'Receive a copy of all your data (Article 15 GDPR)',
            'button' => 'Export my data',
            'modal_title' => 'Export my data',
            'modal_description' => 'You will receive an archive containing all your personal data. Choose the format:',
            'format_json' => 'JSON',
            'format_pdf' => 'PDF',
            'format_zip' => 'ZIP (Complete)',
            'success_title' => 'Export in progress',
            'success_message' => 'Your data is being prepared in :format format. You will receive an email with the download link within 24 hours.',
            'error_message' => 'Unable to export data. Please try again.',
        ],
        'delete' => [
            'title' => 'Delete my account',
            'description' => 'Permanent deletion of all your data (Article 17 GDPR)',
            'button' => 'Delete my account',
            'confirm_title' => '⚠️ Delete my account',
            'confirm_message' => 'This action is IRREVERSIBLE. All your data will be permanently deleted:

• Personal information
• Appointment history
• Medical documents
• Messages and communications

Are you absolutely sure you want to continue?',
            'final_confirm_title' => 'Final confirmation',
            'final_confirm_message' => 'Type "DELETE" to confirm permanent deletion of your account:',
            'confirmation_word' => 'DELETE',
            'canceled_title' => 'Canceled',
            'canceled_message' => 'Deletion canceled. Incorrect confirmation text.',
            'success_title' => 'Account deleted',
            'success_message' => 'Your account and all your data have been permanently deleted. You will be logged out.',
            'error_message' => 'Unable to delete account. Please contact administration.',
        ],
    ],

    // Policies
    'policies' => [
        'title' => 'Policies & Documents',
        'privacy_policy' => [
            'title' => 'Privacy Policy',
            'content' => 'Privacy Policy

We take the protection of your personal data very seriously. In accordance with GDPR, your data is collected only with your consent and used exclusively for the management of your medical care.

Your rights:
- Right to access your data
- Right to rectification
- Right to erasure (right to be forgotten)
- Right to data portability
- Right to object

All your medical data is encrypted and stored securely.',
        ],
        'data_retention' => [
            'title' => 'Data Retention Policy',
            'content' => 'Data Retention Policy

In accordance with legal and regulatory obligations:

- Medical data: retained for 20 years after last contact
- Administrative data: retained for 10 years
- Medical documents: retained according to legal obligations
- Billing data: retained for 10 years (tax obligations)

After these periods, your data is permanently deleted from our systems.',
        ],
    ],

    // UI Elements
    'loading' => 'Loading settings...',
    'error_loading' => 'Unable to load consents',
    'error_policy' => 'Unable to load policy',
    'cancel' => 'Cancel',
    'confirm' => 'Confirm',

    // Footer Info
    'footer' => [
        'title' => 'GDPR Information',
        'text' => 'In accordance with GDPR (General Data Protection Regulation), you have the right to access, rectify, delete and port your personal data.',
    ],

    // Error Messages
    'errors' => [
        'patient_not_found' => 'Patient not found',
        'consent_update_failed' => 'Unable to update consent',
        'export_failed' => 'Unable to export data',
        'deletion_failed' => 'Unable to delete account',
    ],
];
