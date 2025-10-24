<?php

return [
    // Common email elements
    'greeting' => 'Hallo :name,',
    'greeting_default' => 'Guten Tag,',
    'regards' => 'Mit freundlichen Grüßen,',
    'signature' => 'Das :app Team',
    'footer' => 'Bei Fragen können Sie sich gerne an uns wenden.',
    'copyright' => '© :year :app. Alle Rechte vorbehalten.',
    'trouble_clicking' => 'Wenn Sie Probleme beim Klicken auf die Schaltfläche ":action" haben, kopieren Sie die folgende URL und fügen Sie sie in Ihren Webbrowser ein:',

    // Action buttons
    'action' => [
        'view_appointment' => 'Termin ansehen',
        'confirm_appointment' => 'Termin bestätigen',
        'cancel_appointment' => 'Termin absagen',
        'reschedule_appointment' => 'Termin verschieben',
        'download_document' => 'Dokument herunterladen',
        'download_invoice' => 'Rechnung herunterladen',
        'download_prescription' => 'Rezept herunterladen',
        'view_document' => 'Dokument ansehen',
        'view_invoice' => 'Rechnung ansehen',
        'view_results' => 'Ergebnisse ansehen',
        'access_dashboard' => 'Zum Dashboard',
        'manage_account' => 'Konto verwalten',
        'reset_password' => 'Passwort zurücksetzen',
        'verify_email' => 'E-Mail-Adresse verifizieren',
        'view_notification' => 'Benachrichtigung ansehen',
    ],

    // Appointment emails
    'appointment' => [
        'confirmation' => [
            'subject' => 'Terminbestätigung - :date um :time',
            'title' => 'Ihr Termin ist bestätigt',
            'intro' => 'Vielen Dank, dass Sie einen Termin bei uns gebucht haben.',
            'details' => 'Termindetails:',
            'date' => 'Datum',
            'time' => 'Uhrzeit',
            'doctor' => 'Arzt',
            'type' => 'Typ',
            'location' => 'Standort',
            'duration' => 'Dauer',
            'notes' => 'Notizen',
            'what_to_bring' => 'Bitte mitbringen:',
            'items_to_bring' => [
                'Versichertenkarte',
                'Personalausweis',
                'Liste der aktuellen Medikamente',
                'Vorherige Krankenakten (falls vorhanden)',
            ],
            'reminder' => 'Bitte erscheinen Sie 10 Minuten vor Terminbeginn zur Anmeldung.',
            'cancellation_policy' => 'Bitte teilen Sie uns mindestens 24 Stunden im Voraus mit, wenn Sie den Termin absagen oder verschieben möchten.',
        ],

        'reminder' => [
            'subject' => 'Terminerinnerung - Morgen um :time',
            'subject_today' => 'Terminerinnerung - Heute um :time',
            'title' => 'Terminerinnerung',
            'intro' => 'Dies ist eine freundliche Erinnerung an Ihren bevorstehenden Termin.',
            'tomorrow' => 'Ihr Termin ist für morgen um :time geplant.',
            'today' => 'Ihr Termin ist für heute um :time geplant.',
            'prepare' => 'Bitte denken Sie daran, Ihre Versichertenkarte und Ihren Personalausweis mitzubringen.',
        ],

        'cancellation' => [
            'subject' => 'Termin abgesagt - :date um :time',
            'title' => 'Termin abgesagt',
            'intro' => 'Ihr Termin wurde abgesagt.',
            'reason' => 'Grund für die Absage:',
            'rebook' => 'Möchten Sie einen neuen Termin vereinbaren?',
            'contact' => 'Wenn Sie diese Absage nicht angefordert haben, kontaktieren Sie uns bitte umgehend.',
        ],

        'rescheduled' => [
            'subject' => 'Termin verschoben - Neues Datum: :date um :time',
            'title' => 'Termin verschoben',
            'intro' => 'Ihr Termin wurde verschoben.',
            'old_date' => 'Bisheriges Datum:',
            'new_date' => 'Neues Datum:',
            'confirm' => 'Bitte bestätigen Sie diesen neuen Termin.',
        ],

        'cancelled_by_doctor' => [
            'subject' => 'Terminabsage',
            'title' => 'Termin vom Arzt abgesagt',
            'intro' => 'Leider wurde Ihr geplanter Termin vom Arzt abgesagt.',
            'apology' => 'Wir entschuldigen uns aufrichtig für alle Unannehmlichkeiten, die dies verursachen könnte.',
            'reschedule_offer' => 'Wir helfen Ihnen gerne, so bald wie möglich einen neuen Termin zu vereinbaren.',
        ],
    ],

    // Invoice emails
    'invoice' => [
        'ready' => [
            'subject' => 'Rechnung Nr. :number - Zahlung fällig',
            'title' => 'Ihre Rechnung ist bereit',
            'intro' => 'Ihre Rechnung für den Termin am :date ist jetzt verfügbar.',
            'invoice_number' => 'Rechnungsnummer:',
            'amount_due' => 'Fälliger Betrag:',
            'due_date' => 'Fälligkeitsdatum:',
            'payment_methods' => 'Zahlungsmethoden:',
            'late_payment' => 'Verspätete Zahlungen können zusätzliche Gebühren verursachen.',
        ],

        'payment_received' => [
            'subject' => 'Zahlung erhalten - Rechnung Nr. :number',
            'title' => 'Zahlung erhalten',
            'intro' => 'Vielen Dank! Wir haben Ihre Zahlung erhalten.',
            'payment_amount' => 'Zahlungsbetrag:',
            'payment_date' => 'Zahlungsdatum:',
            'payment_method' => 'Zahlungsmethode:',
            'receipt' => 'Quittung:',
            'balance' => 'Verbleibender Saldo:',
        ],

        'overdue' => [
            'subject' => 'Erinnerung überfällige Rechnung - Rechnung Nr. :number',
            'title' => 'Zahlung überfällig',
            'intro' => 'Dies ist eine Erinnerung, dass Rechnung Nr. :number jetzt überfällig ist.',
            'original_due_date' => 'Ursprüngliches Fälligkeitsdatum:',
            'days_overdue' => 'Tage überfällig:',
            'late_fee' => 'Verzugsgebühr:',
            'total_amount' => 'Gesamtbetrag fällig:',
            'urgent' => 'Bitte leisten Sie die Zahlung so bald wie möglich, um zusätzliche Gebühren zu vermeiden.',
        ],
    ],

    // Document emails
    'document' => [
        'uploaded' => [
            'subject' => 'Neues Dokument verfügbar',
            'title' => 'Neues Dokument hochgeladen',
            'intro' => 'Ein neues Dokument wurde zu Ihrem Konto hinzugefügt.',
            'document_name' => 'Dokumentname:',
            'document_type' => 'Dokumenttyp:',
            'uploaded_by' => 'Hochgeladen von:',
            'uploaded_date' => 'Upload-Datum:',
            'secure_access' => 'Dieses Dokument wird sicher gespeichert und ist nur für Sie zugänglich.',
        ],

        'shared' => [
            'subject' => 'Dokument mit Ihnen geteilt',
            'title' => 'Dokument geteilt',
            'intro' => ':sender hat ein Dokument mit Ihnen geteilt.',
            'expires' => 'Dieser Link läuft am :date ab.',
        ],
    ],

    // Prescription emails
    'prescription' => [
        'ready' => [
            'subject' => 'Ihr Rezept ist bereit',
            'title' => 'Rezept bereit',
            'intro' => 'Ihr Rezept wurde vorbereitet und ist zur Abholung oder Lieferung bereit.',
            'prescription_number' => 'Rezeptnummer:',
            'medication' => 'Medikament:',
            'dosage' => 'Dosierung:',
            'quantity' => 'Menge:',
            'refills' => 'Wiederholungen:',
            'pickup_location' => 'Abholort:',
            'important_instructions' => 'Wichtige Anweisungen:',
            'expires' => 'Dieses Rezept läuft am :date ab.',
        ],

        'refill_reminder' => [
            'subject' => 'Erinnerung Rezeptverlängerung',
            'title' => 'Zeit für eine Rezeptverlängerung',
            'intro' => 'Ihr Rezept für :medication läuft bald ab.',
            'current_supply' => 'Ihr aktueller Vorrat sollte bis etwa :date reichen.',
            'refills_remaining' => 'Verbleibende Wiederholungen: :count',
            'contact_doctor' => 'Bitte kontaktieren Sie Ihren Arzt, wenn Sie ein neues Rezept benötigen.',
        ],
    ],

    // Test results emails
    'test_results' => [
        'available' => [
            'subject' => 'Testergebnisse verfügbar',
            'title' => 'Ihre Testergebnisse sind bereit',
            'intro' => 'Die Ergebnisse Ihrer kürzlichen Tests sind jetzt verfügbar.',
            'test_date' => 'Testdatum:',
            'test_type' => 'Testtyp:',
            'reviewed_by' => 'Überprüft von:',
            'follow_up' => 'Folgetermin:',
            'urgent' => 'Bitte vereinbaren Sie einen Folgetermin, um Ihre Ergebnisse zu besprechen.',
            'normal' => 'Ihre Testergebnisse liegen im Normbereich.',
        ],
    ],

    // Welcome email
    'welcome' => [
        'subject' => 'Willkommen bei :app',
        'title' => 'Willkommen!',
        'intro' => 'Vielen Dank für Ihre Registrierung bei :app.',
        'getting_started' => 'Erste Schritte:',
        'features' => [
            'Termine online 24/7 buchen',
            'Auf Ihre Krankenakte zugreifen',
            'Terminerinnerungen erhalten',
            'Testergebnisse und Rezepte einsehen',
            'Sicher mit Ihren Gesundheitsdienstleistern kommunizieren',
        ],
        'explore' => 'Erkunden Sie Ihr Dashboard, um loszulegen.',
        'support' => 'Wenn Sie Hilfe benötigen, steht Ihnen unser Support-Team gerne zur Verfügung.',
    ],

    // Account verification
    'verification' => [
        'subject' => 'Verifizieren Sie Ihre E-Mail-Adresse',
        'title' => 'E-Mail-Verifizierung erforderlich',
        'intro' => 'Bitte verifizieren Sie Ihre E-Mail-Adresse, um Ihre Registrierung abzuschließen.',
        'expires' => 'Dieser Verifizierungslink läuft in :minutes Minuten ab.',
        'no_action' => 'Wenn Sie kein Konto erstellt haben, ist keine weitere Aktion erforderlich.',
    ],

    // Password reset
    'password_reset' => [
        'subject' => 'Passwort zurücksetzen',
        'title' => 'Anfrage zur Passwortzurücksetzung',
        'intro' => 'Sie erhalten diese E-Mail, weil wir eine Anfrage zur Passwortzurücksetzung für Ihr Konto erhalten haben.',
        'expires' => 'Dieser Link zur Passwortzurücksetzung läuft in :minutes Minuten ab.',
        'no_action' => 'Wenn Sie keine Passwortzurücksetzung angefordert haben, ist keine weitere Aktion erforderlich.',
    ],

    // Two-factor authentication
    'two_factor' => [
        'subject' => 'Zwei-Faktor-Authentifizierungscode',
        'title' => 'Ihr Verifizierungscode',
        'intro' => 'Ihr Zwei-Faktor-Authentifizierungscode lautet:',
        'code' => 'Code: :code',
        'expires' => 'Dieser Code läuft in :minutes Minuten ab.',
        'not_you' => 'Wenn Sie nicht versucht haben, sich anzumelden, sichern Sie bitte umgehend Ihr Konto.',
    ],

    // Bulk notification
    'bulk_notification' => [
        'subject' => 'Wichtige Benachrichtigung von :app',
        'title' => 'Wichtige Benachrichtigung',
        'intro' => 'Wir haben eine wichtige Nachricht für Sie.',
    ],

    // Waiting room
    'waiting_room' => [
        'checked_in' => [
            'subject' => 'Erfolgreich eingecheckt',
            'title' => 'Check-in bestätigt',
            'intro' => 'Sie wurden erfolgreich für Ihren Termin eingecheckt.',
            'queue_position' => 'Aktuelle Warteschlangenposition:',
            'estimated_wait' => 'Geschätzte Wartezeit:',
        ],

        'called' => [
            'subject' => 'Sie werden aufgerufen',
            'title' => 'Bitte begeben Sie sich zum Behandlungsraum',
            'intro' => 'Der Arzt ist jetzt bereit, Sie zu sehen.',
            'room_number' => 'Raumnummer:',
        ],
    ],

    // GDPR
    'gdpr' => [
        'export_ready' => [
            'subject' => 'Ihr Datenexport ist bereit',
            'title' => 'Datenexport abgeschlossen',
            'intro' => 'Ihr angeforderter Datenexport steht zum Download bereit.',
            'expires' => 'Dieser Download-Link läuft in :hours Stunden ab.',
            'contents' => 'Der Export enthält alle Ihre in unserem System gespeicherten persönlichen Daten.',
        ],

        'deletion_confirmation' => [
            'subject' => 'Bestätigung der Kontolöschung',
            'title' => 'Antrag auf Kontolöschung',
            'intro' => 'Wir haben Ihren Antrag auf Löschung Ihres Kontos erhalten.',
            'warning' => 'Diese Aktion ist dauerhaft und kann nicht rückgängig gemacht werden.',
            'confirm_by' => 'Bitte bestätigen Sie bis :date, sonst wird dieser Antrag storniert.',
            'what_deleted' => 'Die folgenden Daten werden dauerhaft gelöscht:',
        ],
    ],
];
