<?php

return [
    // Authentication
    'auth' => [
        'register_success' => 'Registrierung erfolgreich',
        'register_error' => 'Registrierungsfehler',
        'login_success' => 'Anmeldung erfolgreich',
        'logout_success' => 'Abmeldung erfolgreich',
        'invalid_credentials' => 'Die angegebenen Anmeldedaten sind falsch.',
        'access_denied_patient_only' => 'Zugriff nur für Patienten',
        'token_refreshed' => 'Token erfolgreich aktualisiert',
    ],

    // Appointments
    'appointment' => [
        'created' => 'Termin erfolgreich erstellt',
        'cancelled' => 'Termin erfolgreich abgesagt',
        'slot_unavailable' => 'Dieser Zeitslot ist nicht verfügbar',
        'cannot_cancel' => 'Dieser Termin kann nicht abgesagt werden',
        'cancel_24h_required' => 'Termine können nur 24h im Voraus abgesagt werden',
        'cancelled_by_patient' => 'Vom Patienten abgesagt',
    ],

    // Profile
    'profile' => [
        'updated' => 'Profil erfolgreich aktualisiert',
        'password_incorrect' => 'Das aktuelle Passwort ist falsch',
        'password_changed' => 'Passwort erfolgreich geändert',
        'preferences_updated' => 'Einstellungen erfolgreich aktualisiert',
        'account_deleted' => 'Konto erfolgreich gelöscht',
        'photo_updated' => 'Profilbild erfolgreich aktualisiert',
        'photo_deleted' => 'Profilbild erfolgreich gelöscht',
    ],

    // Documents
    'document' => [
        'file_not_found' => 'Datei nicht gefunden',
        'pdf_unavailable' => 'PDF nicht verfügbar',
    ],

    // Messages
    'message' => [
        'sent' => 'Nachricht erfolgreich gesendet',
        'unauthorized' => 'Nicht autorisiert',
        'marked_read' => 'Nachricht als gelesen markiert',
    ],

    // Family Members
    'family' => [
        'added' => 'Familienmitglied erfolgreich hinzugefügt',
        'updated' => 'Familienmitglied aktualisiert',
        'removed' => 'Familienmitglied entfernt',
    ],

    // Privacy & GDPR
    'privacy' => [
        'consent_updated' => 'Einwilligung erfolgreich aktualisiert',
        'data_export_requested' => 'Datenexport erfolgreich angefordert. Sie erhalten innerhalb von 24 Stunden eine E-Mail mit dem Download-Link.',
        'account_deleted' => 'Konto erfolgreich gelöscht. Alle Ihre Daten wurden entfernt.',

        // Privacy Policy
        'policy_title' => 'Datenschutzerklärung',
        'policy_content' => 'Wir nehmen den Schutz Ihrer personenbezogenen Daten sehr ernst. Gemäß der DSGVO werden Ihre Daten nur mit Ihrer Einwilligung erfasst und ausschließlich für die Verwaltung Ihrer medizinischen Versorgung verwendet.

Ihre Rechte:
- Recht auf Zugang zu Ihren Daten
- Recht auf Berichtigung
- Recht auf Löschung (Recht auf Vergessenwerden)
- Recht auf Datenübertragbarkeit
- Widerspruchsrecht

Alle Ihre medizinischen Daten werden verschlüsselt und sicher gespeichert.',

        // Data Retention Policy
        'retention_title' => 'Datenspeicherungsrichtlinie',
        'retention_content' => 'Gemäß gesetzlichen und regulatorischen Verpflichtungen:

- Medizinische Daten: 20 Jahre nach dem letzten Kontakt aufbewahrt
- Verwaltungsdaten: 10 Jahre aufbewahrt
- Medizinische Dokumente: gemäß gesetzlichen Verpflichtungen aufbewahrt
- Rechnungsdaten: 10 Jahre aufbewahrt (steuerliche Verpflichtungen)

Nach diesen Fristen werden Ihre Daten dauerhaft aus unseren Systemen gelöscht.',

        // Consent Types
        'consent_type' => [
            'data_processing' => 'Verarbeitung personenbezogener Daten',
            'medical_data' => 'Medizinische Daten',
            'marketing' => 'Marketingkommunikation',
            'third_party_sharing' => 'Weitergabe an Dritte',
            'telemedicine' => 'Telemedizin',
        ],

        // Consent Descriptions
        'consent_description' => [
            'data_processing' => 'Ich erlaube die Verarbeitung meiner personenbezogenen Daten zur Verwaltung meiner Krankenakte.',
            'medical_data' => 'Ich erlaube die Erfassung und Verarbeitung meiner medizinischen Daten.',
            'marketing' => 'Ich stimme dem Erhalt von Marketingkommunikation (Newsletter, Angebote) zu.',
            'third_party_sharing' => 'Ich erlaube die Weitergabe meiner Daten an Drittpartner (Labore, Apotheken).',
            'telemedicine' => 'Ich stimme der Nutzung von Telemedizin (Videokonsultationen) zu.',
            'default' => 'Einwilligung für :type',
        ],
    ],

    // Video Conferences
    'video' => [
        'not_found' => 'Videokonferenz nicht gefunden',
        'not_available' => 'Diese Videokonferenz ist nicht verfügbar',
    ],

    // Doctor (mobile app for doctors)
    'doctor' => [
        'not_associated' => 'Benutzer nicht mit einem Arzt verknüpft',
        'invalid_date_format' => 'Ungültiges Datumsformat',
    ],

    // Generic errors
    'error' => [
        'patient_not_found' => 'Patient nicht gefunden',
        'generic' => 'Ein Fehler ist aufgetreten. Bitte versuchen Sie es erneut.',
    ],
];
