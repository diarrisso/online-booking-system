<?php

return [
    // Page titles
    'title' => 'Einstellungen',
    'application_title' => 'Anwendungseinstellungen',
    'subtitle' => 'Systemkonfiguration',
    'application_subtitle' => 'Globale Systemkonfiguration',
    'complete_subtitle' => 'Vollstaendige Systemkonfiguration',

    // Tabs
    'tabs' => [
        'general' => 'Allgemein',
        'application' => 'Anwendung',
        'appearance' => 'Erscheinung',
        'ai' => 'KI',
        'partners' => 'Partner',
    ],

    // Clinic information
    'clinic' => [
        'title' => 'Klinik-Informationen',
        'description' => 'Allgemeine Informationen ueber Ihre Einrichtung',
        'name' => 'Klinikname',
        'name_placeholder' => 'Medizinisches Zentrum...',
        'email' => 'E-Mail',
        'email_placeholder' => 'kontakt@klinik.de',
        'phone' => 'Telefon',
        'phone_placeholder' => '+49 123 456 7890',
        'website' => 'Webseite',
        'website_placeholder' => 'https://www.klinik.de',
        'address' => 'Adresse',
        'address_placeholder' => 'Gesundheitsstrasse 123, 12345 Stadt',
        'opening_hours' => 'Oeffnungszeiten',
        'opening_hours_placeholder' => "Montag - Freitag: 9:00 - 18:00 Uhr\nSamstag: 9:00 - 13:00 Uhr",
    ],

    // Appointments settings
    'appointments' => [
        'title' => 'Termin-Einstellungen',
        'description' => 'Konfiguration der Zeitfenster und Buchungsfristen',
        'config_title' => 'Terminkonfiguration',
        'duration' => 'Standarddauer (Minuten)',
        'booking_advance' => 'Buchung im Voraus (Tage)',
        'cancel_hours' => 'Mindestabsage (Stunden vorher)',
        'reminder_hours' => 'Erinnerung (Stunden vorher)',
        'max_per_day' => 'Max. Termine pro Tag',
        'unlimited' => 'Unbegrenzt',
    ],

    // Notifications
    'notifications' => [
        'title' => 'Benachrichtigungen',
        'description' => 'Benachrichtigungseinstellungen',
        'email' => 'E-Mail-Benachrichtigungen',
        'email_description' => 'Benachrichtigungen per E-Mail senden',
        'sms' => 'SMS-Benachrichtigungen',
        'sms_description' => 'Benachrichtigungen per SMS senden',
    ],

    // Facility type
    'facility' => [
        'title' => 'Einrichtungstyp',
        'description' => 'Privatpraxis oder vollstaendige Klinik',
        'config_description' => 'Konfiguration des medizinischen Einrichtungstyps',
        'type' => 'Einrichtungstyp',
        'name' => 'Name der Einrichtung',
        'name_placeholder' => 'Arztpraxis Dr. Mueller',
        'clinic' => 'Klinik',
        'private_practice' => 'Privatpraxis',
        'current_type' => 'Aktueller Typ:',
        'clinic_features' => 'Klinikfunktionen aktiviert (Krankenhausaufenthalte, Operationssaele, etc.)',
        'private_features' => 'Privatpraxis-Konfiguration (Beratungen, Termine)',
        'change_type' => 'Typ aendern',
    ],

    // Localization
    'localization' => [
        'title' => 'Lokalisierung & Waehrung',
        'description' => 'Regionale und Waehrungseinstellungen',
        'country' => 'Land',
        'currency' => 'Waehrung',
        'timezone' => 'Zeitzone',
        'default_language' => 'Standardsprache',
        'enabled_languages' => 'Aktivierte Sprachen',
        'select' => 'Auswaehlen',
    ],

    // VAT
    'vat' => [
        'title' => 'MwSt-Konfiguration',
        'description' => 'Mehrwertsteuersaetze',
        'default_rate' => 'Standard-MwSt-Satz (%)',
        'note' => 'Sie koennen spezifische MwSt-Saetze pro Servicekategorie im Bereich Preisgestaltung konfigurieren.',
    ],

    // Clinic features
    'clinic_features' => [
        'title' => 'Klinikfunktionen',
        'description' => 'Klinikspezifische Module',
        'hospitalizations' => 'Krankenhausaufenthalte',
        'hospitalizations_description' => 'Patientenaufnahme und -entlassung',
        'operating_rooms' => 'Operationssaele',
        'operating_rooms_description' => 'Chirurgie und Operationssaal',
        'delivery_rooms' => 'Kreisssaele',
        'delivery_rooms_description' => 'Geburtshilfe und Entbindungen',
        'emergency_rooms' => 'Notdienste',
        'emergency_rooms_description' => 'Notaufnahme mit Triage',
    ],

    // General options
    'options' => [
        'title' => 'Allgemeine Optionen',
        'description' => 'Funktionskonfiguration',
        'features' => 'Funktionen',
        'features_description' => 'Module aktivieren oder deaktivieren',
        'german_insurance' => 'Deutsche Versicherung',
        'german_insurance_description' => 'GOAe/EBM-Unterstuetzung und deutsche Versicherungen',
        'inventory' => 'Inventarverwaltung',
        'inventory_description' => 'Medikamenten- und Verbrauchsmaterialbestand',
        'auto_invoice' => 'Automatische Rechnungsstellung',
        'auto_invoice_description' => 'Automatische Rechnungserstellung nach Beratung',
        'payment_before' => 'Zahlung vor Beratung',
        'payment_before_description' => 'Erforderlich fuer Laender ohne Versicherung (Guinea)',
        'operating_block' => 'Operationsblock',
        'operating_block_description' => 'Operationssaalverwaltung',
        'maternity' => 'Geburtshilfe',
        'maternity_description' => 'Kreisssaele',
        'emergency_service' => 'Notdienst',
        'emergency_service_description' => 'Notfallmodul',
        'medical_inventory' => 'Medizinisches Inventar',
        'medical_inventory_description' => 'Bestandsverwaltung',
        'hospitalization_module' => 'Modul fuer Krankenhausaufenthalte',
    ],

    // Appearance
    'appearance' => [
        'title' => 'Erscheinung',
        'description' => 'Farben und Design anpassen',
        'app_name' => 'Anwendungsname',
        'default_theme' => 'Standard-Design',
        'default_locale' => 'Standardsprache',
        'theme_light' => 'Hell',
        'theme_dark' => 'Dunkel',
        'theme_system' => 'System',
    ],

    // AI
    'ai' => [
        'title' => 'KI-Medizinassistent',
        'description' => 'Konfiguration der kuenstlichen Intelligenz fuer medizinische Analysen',
        'enable' => 'KI aktivieren',
        'enable_description' => 'Analyse- und medizinische Berichtsfunktionen aktivieren',
        'provider' => 'KI-Anbieter',
        'provider_placeholder' => 'Anbieter auswaehlen',
        'ollama_label' => 'Ollama (Lokal - 100% DSGVO)',
        'ollama_description' => 'Lokale KI - Daten verlassen NIEMALS Ihren Server (100% DSGVO-konform)',
        'anthropic_description' => 'Anthropic Claude wird fuer bessere DSGVO-Konformitaet in Europa empfohlen',
        'openai_description' => 'OpenAI (USA) - Vorsicht bei medizinischen Daten (DSGVO)',
        'ollama_url' => 'Ollama-Server-URL',
        'ollama_url_placeholder' => 'http://localhost:11434',
        'ollama_url_description' => 'URL Ihres lokalen Ollama-Servers (Standard: http://localhost:11434)',
        'api_key' => 'API-Schluessel',
        'api_key_masked' => 'Schluessel maskiert (nicht geaendert)',
        'get_key_openai' => 'Holen Sie sich Ihren Schluessel auf platform.openai.com',
        'get_key_anthropic' => 'Holen Sie sich Ihren Schluessel auf console.anthropic.com',
        'model' => 'KI-Modell',
        'model_placeholder' => 'Modell auswaehlen',
        'model_tip_ollama' => 'Llama 3 70B bietet die beste Qualitaet. Stellen Sie sicher, dass Sie das Modell heruntergeladen haben:',
        'model_tip_cloud' => '"Turbo"- und "Haiku"-Modelle sind wirtschaftlicher, aber etwas weniger genau',
        'features_title' => 'Verfuegbare KI-Funktionen',
        'feature_analysis' => 'Vollstaendige Patientenaktenanalyse',
        'feature_reports' => 'Erstellung medizinischer Berichte',
        'feature_interactions' => 'Erkennung von Arzneimittelwechselwirkungen',
        'feature_diagnostics' => 'Vorschlaege fuer Differentialdiagnosen',
        'feature_summaries' => 'Uebergabezusammenfassungen',
        'feature_trends' => 'Trendanalyse der Vitalparameter',
        'access_note' => 'Greifen Sie nach der Aktivierung ueber das Menue KI & Analytik auf die KI-Funktionen zu',
    ],

    // Partners
    'partners' => [
        'title' => 'Externe Partner',
        'description' => 'Labore, Bildgebungszentren, Apotheken',
        'portal' => 'Partnerportal',
        'management' => 'Partnerverwaltung',
        'management_description' => 'Verwalten Sie Ihre externen Partner (Labore, Bildgebungszentren, Apotheken), die auf Ergebnisse und Dokumente zugreifen koennen.',
        'access_portal' => 'Portal aufrufen',
    ],

    // Dialog
    'dialog' => [
        'change_type_title' => 'Einrichtungstyp aendern',
        'change_type_description' => 'Diese Aktion aendert die globale Systemkonfiguration',
        'attention' => 'Achtung!',
        'switch_from_to' => 'Der Wechsel von :from zu :to wird:',
        'disable_clinic_features' => 'Automatisch alle Klinikfunktionen deaktivieren',
        'enable_clinic_modules' => 'Klinikmanagement-Module aktivieren (Krankenhausaufenthalte, Operationssaele, etc.)',
        'modify_ui' => 'Die Benutzeroberflaeche und verfuegbaren Menues aendern',
        'adjust_pricing' => 'Preis- und Rechnungsoptionen anpassen',
        'confirm_understanding' => 'Ich verstehe die Auswirkungen und moechte diese Aenderung vornehmen',
        'confirm_change' => 'Aenderung bestaetigen',
    ],

    // Actions
    'actions' => [
        'save' => 'Speichern',
        'saving' => 'Speichern...',
        'save_settings' => 'Einstellungen speichern',
        'cancel' => 'Abbrechen',
    ],
];
