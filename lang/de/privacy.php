<?php

return [
    // Privacy & GDPR Titles
    'title' => 'Datenschutz & DSGVO',
    'subtitle' => 'Verwalten Sie Ihre persönlichen Daten und Einwilligungen',

    // Consent Management
    'consents' => [
        'title' => 'Meine Einwilligungen',
        'no_consents' => 'Keine Einwilligungen zu verwalten',
        'given' => 'Erteilt am',
        'withdrawn' => 'Widerrufen am',
        'update_success' => 'Einwilligung erfolgreich aktualisiert',
        'granted' => 'Einwilligung erteilt',
        'revoked' => 'Einwilligung widerrufen',

        // Consent Types
        'types' => [
            'data_processing' => 'Verarbeitung personenbezogener Daten',
            'medical_data' => 'Medizinische Daten',
            'marketing' => 'Marketing-Kommunikation',
            'third_party_sharing' => 'Weitergabe an Dritte',
            'telemedicine' => 'Telemedizin',
        ],

        // Consent Descriptions
        'descriptions' => [
            'data_processing' => 'Ich erlaube die Verarbeitung meiner persönlichen Daten für die Verwaltung meiner Krankenakte.',
            'medical_data' => 'Ich erlaube die Erfassung und Verarbeitung meiner medizinischen Daten.',
            'marketing' => 'Ich akzeptiere den Erhalt von Marketing-Kommunikation (Newsletter, Angebote).',
            'third_party_sharing' => 'Ich erlaube die Weitergabe meiner Daten an Drittanbieter (Labore, Apotheken).',
            'telemedicine' => 'Ich akzeptiere die Nutzung von Telemedizin (Video-Konsultationen).',
        ],
    ],

    // Data Rights (GDPR Articles)
    'rights' => [
        'title' => 'Meine DSGVO-Rechte',
        'export' => [
            'title' => 'Meine Daten exportieren',
            'description' => 'Erhalten Sie eine Kopie aller Ihrer Daten (Artikel 15 DSGVO)',
            'button' => 'Meine Daten exportieren',
            'modal_title' => 'Meine Daten exportieren',
            'modal_description' => 'Sie erhalten ein Archiv mit allen Ihren persönlichen Daten. Wählen Sie das Format:',
            'format_json' => 'JSON',
            'format_pdf' => 'PDF',
            'format_zip' => 'ZIP (Vollständig)',
            'success_title' => 'Export läuft',
            'success_message' => 'Ihre Daten werden im :format-Format vorbereitet. Sie erhalten innerhalb von 24 Stunden eine E-Mail mit dem Download-Link.',
            'error_message' => 'Daten können nicht exportiert werden. Bitte versuchen Sie es erneut.',
        ],
        'delete' => [
            'title' => 'Mein Konto löschen',
            'description' => 'Dauerhafte Löschung aller Ihrer Daten (Artikel 17 DSGVO)',
            'button' => 'Mein Konto löschen',
            'confirm_title' => '⚠️ Mein Konto löschen',
            'confirm_message' => 'Diese Aktion ist UNUMKEHRBAR. Alle Ihre Daten werden dauerhaft gelöscht:

• Persönliche Informationen
• Terminhistorie
• Medizinische Dokumente
• Nachrichten und Kommunikation

Sind Sie absolut sicher, dass Sie fortfahren möchten?',
            'final_confirm_title' => 'Endgültige Bestätigung',
            'final_confirm_message' => 'Geben Sie "LÖSCHEN" ein, um die dauerhafte Löschung Ihres Kontos zu bestätigen:',
            'confirmation_word' => 'LÖSCHEN',
            'canceled_title' => 'Abgebrochen',
            'canceled_message' => 'Löschung abgebrochen. Falscher Bestätigungstext.',
            'success_title' => 'Konto gelöscht',
            'success_message' => 'Ihr Konto und alle Ihre Daten wurden dauerhaft gelöscht. Sie werden abgemeldet.',
            'error_message' => 'Konto kann nicht gelöscht werden. Bitte kontaktieren Sie die Administration.',
        ],
    ],

    // Policies
    'policies' => [
        'title' => 'Richtlinien & Dokumente',
        'privacy_policy' => [
            'title' => 'Datenschutzerklärung',
            'content' => 'Datenschutzerklärung

Wir nehmen den Schutz Ihrer persönlichen Daten sehr ernst. In Übereinstimmung mit der DSGVO werden Ihre Daten nur mit Ihrer Einwilligung erfasst und ausschließlich für die Verwaltung Ihrer medizinischen Versorgung verwendet.

Ihre Rechte:
- Recht auf Zugang zu Ihren Daten
- Recht auf Berichtigung
- Recht auf Löschung (Recht auf Vergessenwerden)
- Recht auf Datenübertragbarkeit
- Widerspruchsrecht

Alle Ihre medizinischen Daten sind verschlüsselt und sicher gespeichert.',
        ],
        'data_retention' => [
            'title' => 'Datenspeicherungsrichtlinie',
            'content' => 'Datenspeicherungsrichtlinie

In Übereinstimmung mit gesetzlichen und regulatorischen Verpflichtungen:

- Medizinische Daten: 20 Jahre nach letztem Kontakt aufbewahrt
- Verwaltungsdaten: 10 Jahre aufbewahrt
- Medizinische Dokumente: gemäß gesetzlichen Verpflichtungen aufbewahrt
- Abrechnungsdaten: 10 Jahre aufbewahrt (Steuerpflichten)

Nach diesen Fristen werden Ihre Daten dauerhaft aus unseren Systemen gelöscht.',
        ],
    ],

    // UI Elements
    'loading' => 'Einstellungen werden geladen...',
    'error_loading' => 'Einwilligungen können nicht geladen werden',
    'error_policy' => 'Richtlinie kann nicht geladen werden',
    'cancel' => 'Abbrechen',
    'confirm' => 'Bestätigen',

    // Footer Info
    'footer' => [
        'title' => 'DSGVO-Information',
        'text' => 'In Übereinstimmung mit der DSGVO (Datenschutz-Grundverordnung) haben Sie das Recht auf Zugang, Berichtigung, Löschung und Übertragung Ihrer persönlichen Daten.',
    ],

    // Error Messages
    'errors' => [
        'patient_not_found' => 'Patient nicht gefunden',
        'consent_update_failed' => 'Einwilligung kann nicht aktualisiert werden',
        'export_failed' => 'Daten können nicht exportiert werden',
        'deletion_failed' => 'Konto kann nicht gelöscht werden',
    ],
];
