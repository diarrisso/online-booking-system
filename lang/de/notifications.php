<?php

return [
    // Toast notifications (in-app)
    'toast' => [
        'success' => 'Erfolg!',
        'error' => 'Fehler!',
        'warning' => 'Warnung!',
        'info' => 'Information',
    ],

    // Appointment notifications
    'appointment' => [
        'upcoming' => 'Sie haben einen Termin bei Dr. :doctor in :time',
        'confirmed' => 'Ihr Termin wurde für den :date um :time bestätigt',
        'cancelled' => 'Ihr Termin am :date wurde abgesagt',
        'rescheduled' => 'Ihr Termin wurde auf :date um :time verschoben',
        'reminder_24h' => 'Erinnerung: Sie haben morgen um :time einen Termin',
        'reminder_1h' => 'Erinnerung: Ihr Termin beginnt in 1 Stunde',
        'completed' => 'Ihr Termin wurde als abgeschlossen markiert',
        'doctor_running_late' => 'Dr. :doctor hat :minutes Minuten Verspätung',
        'new_appointment_request' => 'Neue Terminanfrage von :patient',
    ],

    // Waiting room notifications
    'waiting_room' => [
        'checked_in' => 'Sie sind eingecheckt. Aktuelle Warteschlangenposition: :position',
        'position_update' => 'Warteschlangen-Update: Sie sind jetzt Nummer :position',
        'called' => 'Bitte begeben Sie sich zu Raum :room. Der Arzt wird Sie jetzt sehen.',
        'almost_ready' => 'Sie sind als Nächster dran! Der Arzt wird gleich bei Ihnen sein.',
    ],

    // Medical record notifications
    'medical_record' => [
        'new_entry' => 'Neuer Eintrag zur Krankenakte hinzugefügt',
        'updated' => 'Ihre Krankenakte wurde aktualisiert',
        'locked' => 'Krankenakte wurde gesperrt',
    ],

    // Prescription notifications
    'prescription' => [
        'new' => 'Neues Rezept verfügbar: :medication',
        'ready' => 'Ihr Rezept ist zur Abholung bereit',
        'expiring_soon' => 'Ihr Rezept für :medication läuft in :days Tagen ab',
        'expired' => 'Ihr Rezept für :medication ist abgelaufen',
        'refill_approved' => 'Ihre Rezeptverlängerung wurde genehmigt',
        'refill_denied' => 'Ihre Rezeptverlängerungsanfrage wurde abgelehnt',
    ],

    // Document notifications
    'document' => [
        'new' => 'Neues Dokument hochgeladen: :document',
        'shared' => ':user hat ein Dokument mit Ihnen geteilt',
        'viewed' => 'Ihr Dokument ":document" wurde von :user angesehen',
        'downloaded' => ':user hat Ihr Dokument heruntergeladen',
        'expiring' => 'Dokument ":document" läuft in :days Tagen ab',
    ],

    // Invoice notifications
    'invoice' => [
        'new' => 'Neue Rechnung Nr. :number verfügbar',
        'payment_received' => 'Zahlung für Rechnung Nr. :number erhalten',
        'overdue' => 'Rechnung Nr. :number ist jetzt überfällig',
        'payment_reminder' => 'Zahlungserinnerung: Rechnung Nr. :number fällig in :days Tagen',
        'refund_processed' => 'Rückerstattung für Rechnung Nr. :number bearbeitet',
    ],

    // Test results notifications
    'test_results' => [
        'available' => 'Ihre Testergebnisse sind jetzt verfügbar',
        'abnormal' => 'Wichtig: Abnormale Testergebnisse festgestellt. Bitte kontaktieren Sie Ihren Arzt.',
        'reviewed' => 'Ihre Testergebnisse wurden von Dr. :doctor überprüft',
    ],

    // Message notifications
    'message' => [
        'new' => 'Neue Nachricht von :sender',
        'unread' => 'Sie haben :count ungelesene Nachricht(en)',
        'reply' => ':sender hat auf Ihre Nachricht geantwortet',
    ],

    // Video conference notifications
    'video_conference' => [
        'starting_soon' => 'Ihre Videokonsultation beginnt in :minutes Minuten',
        'started' => 'Ihre Videokonsultation hat begonnen',
        'participant_joined' => ':user ist dem Videoanruf beigetreten',
        'participant_left' => ':user hat den Videoanruf verlassen',
        'ended' => 'Videokonsultation wurde beendet',
        'missed' => 'Sie haben Ihre geplante Videokonsultation verpasst',
    ],

    // Account notifications
    'account' => [
        'login_success' => 'Willkommen zurück!',
        'login_failed' => 'Anmeldung fehlgeschlagen. Bitte überprüfen Sie Ihre Anmeldedaten.',
        'password_changed' => 'Ihr Passwort wurde erfolgreich geändert',
        'email_verified' => 'Ihre E-Mail-Adresse wurde verifiziert',
        'profile_updated' => 'Ihr Profil wurde aktualisiert',
        'two_factor_enabled' => 'Zwei-Faktor-Authentifizierung aktiviert',
        'two_factor_disabled' => 'Zwei-Faktor-Authentifizierung deaktiviert',
        'unusual_activity' => 'Ungewöhnliche Aktivität auf Ihrem Konto erkannt',
        'new_device' => 'Neue Geräteanmeldung erkannt: :device von :location',
    ],

    // System notifications
    'system' => [
        'maintenance' => 'Systemwartung geplant für :date',
        'update_available' => 'Ein neues Update ist verfügbar',
        'backup_complete' => 'System-Backup erfolgreich abgeschlossen',
        'service_restored' => 'Dienst wurde wiederhergestellt',
        'feature_announcement' => 'Neue Funktion: :feature',
    ],

    // GDPR notifications
    'gdpr' => [
        'export_ready' => 'Ihr Datenexport steht zum Download bereit',
        'export_failed' => 'Datenexport fehlgeschlagen. Bitte versuchen Sie es erneut.',
        'deletion_request' => 'Antrag auf Kontolöschung erhalten',
        'deletion_complete' => 'Ihr Konto wurde dauerhaft gelöscht',
        'consent_updated' => 'Ihre Datenschutzeinstellungen wurden aktualisiert',
    ],

    // Family member notifications
    'family' => [
        'member_added' => ':name wurde als Familienmitglied hinzugefügt',
        'member_removed' => ':name wurde aus Ihren Familienmitgliedern entfernt',
        'appointment_scheduled' => 'Termin für :name am :date geplant',
    ],

    // Insurance notifications
    'insurance' => [
        'claim_submitted' => 'Versicherungsanspruch eingereicht für Rechnung Nr. :number',
        'claim_approved' => 'Versicherungsanspruch genehmigt',
        'claim_denied' => 'Versicherungsanspruch abgelehnt. Grund: :reason',
        'coverage_expiring' => 'Ihr Versicherungsschutz läuft am :date ab',
    ],

    // Reminder notifications
    'reminder' => [
        'annual_checkup' => 'Zeit für Ihre jährliche Untersuchung!',
        'vaccination_due' => 'Impfung fällig: :vaccine',
        'medication_refill' => 'Zeit zum Auffüllen Ihrer Medikation: :medication',
        'follow_up_appointment' => 'Folgetermin empfohlen',
        'lab_work_due' => 'Laborarbeit fällig: :test',
    ],

    // Emergency notifications
    'emergency' => [
        'appointment_urgent' => 'DRINGEND: Sofortiger Termin erforderlich',
        'test_critical' => 'KRITISCH: Abnormale Testergebnisse erfordern sofortige Aufmerksamkeit',
        'medication_recall' => 'RÜCKRUF: Ihr Medikament :medication wurde zurückgerufen',
        'contact_immediately' => 'Bitte kontaktieren Sie Ihren Arzt sofort',
    ],

    // Broadcast notifications
    'broadcast' => [
        'office_closed' => 'Praxis geschlossen: :reason',
        'holiday_hours' => 'Feiertagsöffnungszeiten: :hours',
        'doctor_unavailable' => 'Dr. :doctor wird nicht verfügbar sein :dates',
        'new_services' => 'Neue Dienstleistungen verfügbar: :services',
        'policy_update' => 'Wichtiges Richtlinien-Update',
    ],

    // Payment notifications
    'payment' => [
        'pending' => 'Zahlung ausstehend für Rechnung Nr. :number',
        'processing' => 'Zahlung wird bearbeitet für Rechnung Nr. :number',
        'successful' => 'Zahlung erfolgreich!',
        'failed' => 'Zahlung fehlgeschlagen. Bitte versuchen Sie es erneut.',
        'refund_initiated' => 'Rückerstattung eingeleitet',
        'refund_complete' => 'Rückerstattung abgeschlossen',
    ],

    // Consent notifications
    'consent' => [
        'requested' => 'Einwilligung erforderlich: :type',
        'granted' => 'Einwilligung erteilt für :type',
        'withdrawn' => 'Einwilligung zurückgezogen für :type',
        'expiring' => 'Ihre Einwilligung für :type läuft in :days Tagen ab',
    ],

    // Notification actions
    'actions' => [
        'view' => 'Ansehen',
        'dismiss' => 'Verwerfen',
        'mark_read' => 'Als gelesen markieren',
        'mark_unread' => 'Als ungelesen markieren',
        'delete' => 'Löschen',
        'archive' => 'Archivieren',
        'reply' => 'Antworten',
        'download' => 'Herunterladen',
        'schedule' => 'Planen',
        'confirm' => 'Bestätigen',
        'cancel' => 'Abbrechen',
    ],

    // Notification preferences
    'preferences' => [
        'enabled' => 'Benachrichtigungen aktiviert',
        'disabled' => 'Benachrichtigungen deaktiviert',
        'email_enabled' => 'E-Mail-Benachrichtigungen aktiviert',
        'sms_enabled' => 'SMS-Benachrichtigungen aktiviert',
        'push_enabled' => 'Push-Benachrichtigungen aktiviert',
    ],
];
