<?php

return [
    // Generic success messages
    'success' => [
        'created' => ':item erfolgreich erstellt',
        'updated' => ':item erfolgreich aktualisiert',
        'deleted' => ':item erfolgreich gelöscht',
        'saved' => 'Änderungen erfolgreich gespeichert',
        'restored' => ':item erfolgreich wiederhergestellt',
        'imported' => 'Daten erfolgreich importiert',
        'exported' => 'Daten erfolgreich exportiert',
        'sent' => ':item erfolgreich gesendet',
        'uploaded' => 'Datei erfolgreich hochgeladen',
        'downloaded' => 'Datei erfolgreich heruntergeladen',
        'copied' => ':item erfolgreich kopiert',

        // Specific success messages
        'appointment_created' => 'Termin erfolgreich erstellt',
        'appointment_updated' => 'Termin erfolgreich aktualisiert',
        'appointment_deleted' => 'Termin erfolgreich gelöscht',
        'appointment_confirmed' => 'Termin erfolgreich bestätigt',
        'appointment_cancelled' => 'Termin erfolgreich abgesagt',
        'appointment_completed' => 'Termin als abgeschlossen markiert',
        'appointment_rescheduled' => 'Termin erfolgreich verschoben',

        'patient_created' => 'Patient erfolgreich registriert',
        'patient_updated' => 'Patienteninformationen erfolgreich aktualisiert',
        'patient_deleted' => 'Patient erfolgreich gelöscht',
        'patient_restored' => 'Patientenakte erfolgreich wiederhergestellt',

        'doctor_created' => 'Arzt erfolgreich hinzugefügt',
        'doctor_updated' => 'Arztinformationen erfolgreich aktualisiert',
        'doctor_deleted' => 'Arzt erfolgreich entfernt',
        'doctor_activated' => 'Arztkonto aktiviert',
        'doctor_deactivated' => 'Arztkonto deaktiviert',

        'medical_record_created' => 'Krankenakte erfolgreich erstellt',
        'medical_record_updated' => 'Krankenakte erfolgreich aktualisiert',
        'medical_record_deleted' => 'Krankenakte erfolgreich gelöscht',
        'medical_record_locked' => 'Krankenakte erfolgreich gesperrt',

        'prescription_created' => 'Rezept erfolgreich erstellt',
        'prescription_updated' => 'Rezept erfolgreich aktualisiert',
        'prescription_deleted' => 'Rezept erfolgreich gelöscht',
        'prescription_cancelled' => 'Rezept storniert',
        'prescription_renewed' => 'Rezept erfolgreich erneuert',

        'certificate_created' => 'Ärztliche Bescheinigung erfolgreich erstellt',
        'certificate_updated' => 'Ärztliche Bescheinigung erfolgreich aktualisiert',
        'certificate_deleted' => 'Ärztliche Bescheinigung erfolgreich gelöscht',
        'certificate_generated' => 'Ärztliche Bescheinigung erfolgreich generiert',

        'invoice_created' => 'Rechnung erfolgreich erstellt',
        'invoice_updated' => 'Rechnung erfolgreich aktualisiert',
        'invoice_deleted' => 'Rechnung erfolgreich gelöscht',
        'invoice_sent' => 'Rechnung erfolgreich an Patient gesendet',
        'invoice_paid' => 'Zahlung erfolgreich verbucht',
        'invoice_cancelled' => 'Rechnung erfolgreich storniert',

        'payment_recorded' => 'Zahlung erfolgreich verbucht',
        'payment_refunded' => 'Zahlung erfolgreich erstattet',

        'document_uploaded' => 'Dokument erfolgreich hochgeladen',
        'document_deleted' => 'Dokument erfolgreich gelöscht',
        'document_shared' => 'Dokument mit Patient geteilt',

        'settings_updated' => 'Einstellungen erfolgreich aktualisiert',
        'profile_updated' => 'Profil erfolgreich aktualisiert',
        'password_changed' => 'Passwort erfolgreich geändert',
        'email_verified' => 'E-Mail erfolgreich verifiziert',
        'photo_updated' => 'Foto erfolgreich aktualisiert',

        'time_slot_created' => 'Zeitslot erfolgreich erstellt',
        'time_slot_updated' => 'Zeitslot erfolgreich aktualisiert',
        'time_slot_deleted' => 'Zeitslot erfolgreich gelöscht',

        'inventory_item_added' => 'Inventarartikel erfolgreich hinzugefügt',
        'inventory_item_updated' => 'Inventarartikel erfolgreich aktualisiert',
        'inventory_item_deleted' => 'Inventarartikel erfolgreich gelöscht',

        'message_sent' => 'Nachricht erfolgreich gesendet',
        'message_deleted' => 'Nachricht erfolgreich gelöscht',

        'video_conference_scheduled' => 'Videokonferenz erfolgreich geplant',
        'video_conference_started' => 'Videokonferenz gestartet',
        'video_conference_ended' => 'Videokonferenz beendet',
        'video_conference_cancelled' => 'Videokonferenz abgesagt',

        'consent_recorded' => 'Einwilligung erfolgreich erfasst',
        'consent_withdrawn' => 'Einwilligung erfolgreich zurückgezogen',

        'family_member_added' => 'Familienmitglied erfolgreich hinzugefügt',
        'family_member_updated' => 'Familienmitglied erfolgreich aktualisiert',
        'family_member_removed' => 'Familienmitglied erfolgreich entfernt',

        'waiting_room_checked_in' => 'Patient erfolgreich eingecheckt',
        'waiting_room_called' => 'Patient erfolgreich aufgerufen',

        'data_exported' => 'Daten erfolgreich exportiert',
        'data_imported' => 'Daten erfolgreich importiert',

        'notification_sent' => 'Benachrichtigung erfolgreich gesendet',
        'email_sent' => 'E-Mail erfolgreich gesendet',
        'sms_sent' => 'SMS erfolgreich gesendet',

        'two_factor_enabled' => 'Zwei-Faktor-Authentifizierung erfolgreich aktiviert',
        'two_factor_disabled' => 'Zwei-Faktor-Authentifizierung erfolgreich deaktiviert',
        'recovery_codes_regenerated' => 'Wiederherstellungscodes erfolgreich neu generiert',
    ],

    // Generic error messages
    'error' => [
        'generic' => 'Ein Fehler ist aufgetreten. Bitte versuchen Sie es erneut.',
        'unauthorized' => 'Sie sind nicht berechtigt, diese Aktion durchzuführen.',
        'forbidden' => 'Zugriff verweigert.',
        'not_found' => 'Die angeforderte Ressource wurde nicht gefunden.',
        'validation' => 'Bitte überprüfen Sie das Formular auf Fehler.',
        'server_error' => 'Ein Serverfehler ist aufgetreten. Bitte kontaktieren Sie den Support.',
        'database_error' => 'Ein Datenbankfehler ist aufgetreten. Bitte versuchen Sie es erneut.',
        'file_upload_error' => 'Datei-Upload fehlgeschlagen. Bitte versuchen Sie es erneut.',
        'file_too_large' => 'Die Dateigröße überschreitet die maximal zulässige Größe.',
        'invalid_file_type' => 'Ungültiger Dateityp. Bitte laden Sie eine gültige Datei hoch.',

        // Specific error messages
        'appointment_conflict' => 'Dieser Zeitslot ist bereits gebucht.',
        'appointment_past' => 'Termine in der Vergangenheit können nicht gebucht werden.',
        'appointment_not_found' => 'Termin nicht gefunden.',
        'appointment_already_confirmed' => 'Dieser Termin ist bereits bestätigt.',
        'appointment_already_cancelled' => 'Dieser Termin ist bereits abgesagt.',
        'appointment_cannot_cancel' => 'Dieser Termin kann nicht abgesagt werden.',

        'patient_not_found' => 'Patient nicht gefunden.',
        'patient_already_exists' => 'Ein Patient mit dieser E-Mail existiert bereits.',
        'patient_has_appointments' => 'Patient mit bestehenden Terminen kann nicht gelöscht werden.',

        'doctor_not_found' => 'Arzt nicht gefunden.',
        'doctor_already_exists' => 'Ein Arzt mit dieser E-Mail existiert bereits.',
        'doctor_has_appointments' => 'Arzt mit geplanten Terminen kann nicht gelöscht werden.',

        'medical_record_not_found' => 'Krankenakte nicht gefunden.',
        'medical_record_locked' => 'Diese Krankenakte ist gesperrt und kann nicht bearbeitet werden.',

        'prescription_not_found' => 'Rezept nicht gefunden.',
        'prescription_expired' => 'Dieses Rezept ist abgelaufen.',
        'prescription_already_dispensed' => 'Dieses Rezept wurde bereits ausgegeben.',

        'certificate_not_found' => 'Ärztliche Bescheinigung nicht gefunden.',

        'invoice_not_found' => 'Rechnung nicht gefunden.',
        'invoice_already_paid' => 'Diese Rechnung ist bereits bezahlt.',
        'invoice_cannot_delete' => 'Eine bezahlte Rechnung kann nicht gelöscht werden.',
        'payment_failed' => 'Zahlungsabwicklung fehlgeschlagen. Bitte versuchen Sie es erneut.',

        'document_not_found' => 'Dokument nicht gefunden.',
        'document_access_denied' => 'Sie haben keinen Zugriff auf dieses Dokument.',

        'time_slot_not_available' => 'Dieser Zeitslot ist nicht verfügbar.',
        'time_slot_conflict' => 'Dieser Zeitslot steht in Konflikt mit einem bestehenden Zeitslot.',

        'inventory_item_not_found' => 'Inventarartikel nicht gefunden.',
        'inventory_insufficient_stock' => 'Unzureichender Lagerbestand verfügbar.',

        'message_not_found' => 'Nachricht nicht gefunden.',
        'recipient_not_found' => 'Empfänger nicht gefunden.',

        'video_conference_not_found' => 'Videokonferenz nicht gefunden.',
        'video_conference_already_started' => 'Diese Videokonferenz hat bereits begonnen.',
        'video_conference_already_ended' => 'Diese Videokonferenz ist bereits beendet.',

        'family_member_not_found' => 'Familienmitglied nicht gefunden.',

        'invalid_credentials' => 'Ungültige Anmeldeinformationen angegeben.',
        'account_locked' => 'Ihr Konto wurde gesperrt. Bitte kontaktieren Sie den Support.',
        'account_inactive' => 'Ihr Konto ist inaktiv. Bitte kontaktieren Sie den Support.',
        'email_not_verified' => 'Bitte verifizieren Sie Ihre E-Mail-Adresse.',

        'two_factor_invalid_code' => 'Ungültiger Zwei-Faktor-Authentifizierungscode.',
        'two_factor_already_enabled' => 'Zwei-Faktor-Authentifizierung ist bereits aktiviert.',
        'two_factor_not_enabled' => 'Zwei-Faktor-Authentifizierung ist nicht aktiviert.',

        'rate_limit_exceeded' => 'Zu viele Anfragen. Bitte verlangsamen Sie.',
        'session_expired' => 'Ihre Sitzung ist abgelaufen. Bitte melden Sie sich erneut an.',

        'export_failed' => 'Datenexport fehlgeschlagen. Bitte versuchen Sie es erneut.',
        'import_failed' => 'Datenimport fehlgeschlagen. Bitte überprüfen Sie Ihre Datei.',

        'gdpr_export_failed' => 'DSGVO-Datenexport fehlgeschlagen.',
        'gdpr_deletion_failed' => 'Verarbeitung der Löschanfrage fehlgeschlagen.',

        // Hospitalization messages
        'hospitalization_created' => 'Hospitalisierung erfolgreich erstellt',
        'hospitalization_updated' => 'Hospitalisierung erfolgreich aktualisiert',
        'hospitalization_deleted' => 'Hospitalisierung erfolgreich gelöscht',
        'hospitalization_not_found' => 'Hospitalisierung nicht gefunden',
        'hospitalization_discharged' => 'Patient erfolgreich entlassen. Rechnung erstellt.',
        'hospitalization_cannot_delete_discharged' => 'Abgeschlossene Hospitalisierung kann nicht gelöscht werden',

        'room_status_updated' => 'Zimmerstatus aktualisiert',
        'room_cannot_mark_occupied' => 'Kann nicht als belegt markiert werden ohne Hospitalisierung',

        // Feature/Module access messages
        'feature_not_enabled' => 'Funktion nicht aktiviert',
        'module_not_enabled_facility' => 'Das Modul ":feature" ist für diese Einrichtung nicht aktiviert. Kontaktieren Sie den Administrator, um es in den Anwendungseinstellungen zu aktivieren.',
        'module_clinic_only' => 'Das Modul ":feature" ist nur für Klinikeinrichtungen verfügbar. Ihre Einrichtung ist als Privatpraxis konfiguriert.',

        // Privacy & GDPR messages
        'consent_updated' => 'Einwilligung erfolgreich aktualisiert',
        'data_export_requested' => 'Datenexport angefordert. Sie erhalten innerhalb von 24 Stunden eine E-Mail mit dem Download-Link.',
        'account_deleted_success' => 'Konto erfolgreich gelöscht. Alle Ihre Daten wurden entfernt.',
        'patient_not_found_for_user' => 'Patient nicht gefunden',
    ],

    // Confirm messages
    'confirm' => [
        'delete' => 'Sind Sie sicher, dass Sie :item löschen möchten?',
        'delete_permanent' => 'Diese Aktion kann nicht rückgängig gemacht werden. Sind Sie sicher?',
        'cancel' => 'Sind Sie sicher, dass Sie abbrechen möchten?',
        'restore' => 'Sind Sie sicher, dass Sie :item wiederherstellen möchten?',
        'archive' => 'Sind Sie sicher, dass Sie :item archivieren möchten?',

        'delete_appointment' => 'Sind Sie sicher, dass Sie diesen Termin löschen möchten?',
        'cancel_appointment' => 'Sind Sie sicher, dass Sie diesen Termin absagen möchten?',
        'delete_patient' => 'Sind Sie sicher, dass Sie diesen Patienten löschen möchten? Diese Aktion kann nicht rückgängig gemacht werden.',
        'delete_doctor' => 'Sind Sie sicher, dass Sie diesen Arzt entfernen möchten?',
        'delete_medical_record' => 'Sind Sie sicher, dass Sie diese Krankenakte löschen möchten?',
        'delete_prescription' => 'Sind Sie sicher, dass Sie dieses Rezept löschen möchten?',
        'cancel_prescription' => 'Sind Sie sicher, dass Sie dieses Rezept stornieren möchten?',
        'delete_certificate' => 'Sind Sie sicher, dass Sie diese Bescheinigung löschen möchten?',
        'delete_invoice' => 'Sind Sie sicher, dass Sie diese Rechnung löschen möchten?',
        'cancel_invoice' => 'Sind Sie sicher, dass Sie diese Rechnung stornieren möchten?',
        'delete_document' => 'Sind Sie sicher, dass Sie dieses Dokument löschen möchten?',
        'delete_time_slot' => 'Sind Sie sicher, dass Sie diesen Zeitslot löschen möchten?',
        'delete_family_member' => 'Sind Sie sicher, dass Sie dieses Familienmitglied entfernen möchten?',
        'cancel_video_conference' => 'Sind Sie sicher, dass Sie diese Videokonferenz absagen möchten?',

        'lock_medical_record' => 'Das Sperren einer Krankenakte verhindert weitere Bearbeitungen. Fortfahren?',
        'deactivate_doctor' => 'Sind Sie sicher, dass Sie dieses Arztkonto deaktivieren möchten?',
        'withdraw_consent' => 'Sind Sie sicher, dass Sie diese Einwilligung zurückziehen möchten?',

        'logout' => 'Sind Sie sicher, dass Sie sich abmelden möchten?',
        'delete_account' => 'Sind Sie sicher, dass Sie Ihr Konto dauerhaft löschen möchten? Diese Aktion kann nicht rückgängig gemacht werden.',
        'disable_two_factor' => 'Sind Sie sicher, dass Sie die Zwei-Faktor-Authentifizierung deaktivieren möchten?',
    ],

    // Warning messages
    'warning' => [
        'unsaved_changes' => 'Sie haben nicht gespeicherte Änderungen. Sind Sie sicher, dass Sie verlassen möchten?',
        'low_stock' => 'Warnung: Niedrige Lagerbestände erkannt.',
        'expired_items' => 'Warnung: Einige Artikel sind abgelaufen.',
        'overdue_invoices' => 'Warnung: Sie haben überfällige Rechnungen.',
        'missing_information' => 'Einige erforderliche Informationen fehlen.',
        'appointment_approaching' => 'Sie haben einen Termin in :minutes Minuten.',
        'prescription_expiring' => 'Dieses Rezept läuft bald ab.',
        'certificate_expiring' => 'Diese Bescheinigung läuft bald ab.',
        'incomplete_profile' => 'Ihr Profil ist unvollständig. Bitte aktualisieren Sie Ihre Informationen.',
    ],

    // Info messages
    'info' => [
        'no_data' => 'Keine Daten verfügbar.',
        'loading' => 'Wird geladen...',
        'processing' => 'Wird verarbeitet...',
        'please_wait' => 'Bitte warten...',
        'search_no_results' => 'Keine Ergebnisse für Ihre Suche gefunden.',
        'filter_no_results' => 'Keine Ergebnisse entsprechen Ihren Filtern.',
        'empty_list' => 'Die Liste ist leer.',
        'coming_soon' => 'Diese Funktion wird bald verfügbar sein.',
        'maintenance_mode' => 'Das System befindet sich derzeit in Wartung.',
        'offline_mode' => 'Sie sind derzeit offline. Einige Funktionen sind möglicherweise nicht verfügbar.',
    ],
];
