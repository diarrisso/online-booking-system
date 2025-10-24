<?php

return [
    // Common attributes
    'name' => 'Name',
    'email' => 'E-Mail-Adresse',
    'password' => 'Passwort',
    'password_confirmation' => 'Passwort-Bestätigung',
    'phone' => 'Telefonnummer',
    'address' => 'Adresse',
    'city' => 'Stadt',
    'postal_code' => 'Postleitzahl',
    'date' => 'Datum',
    'time' => 'Uhrzeit',
    'status' => 'Status',
    'description' => 'Beschreibung',
    'notes' => 'Notizen',
    'type' => 'Typ',

    // User attributes
    'first_name' => 'Vorname',
    'last_name' => 'Nachname',
    'full_name' => 'vollständiger Name',
    'date_of_birth' => 'Geburtsdatum',
    'gender' => 'Geschlecht',
    'national_id' => 'Personalausweisnummer',

    // Patient attributes
    'blood_type' => 'Blutgruppe',
    'allergies' => 'Allergien',
    'chronic_diseases' => 'chronische Krankheiten',
    'emergency_contact_name' => 'Name des Notfallkontakts',
    'emergency_contact_phone' => 'Telefon des Notfallkontakts',
    'insurance_type' => 'Versicherungstyp',
    'insurance_number' => 'Versicherungsnummer',
    'insurance_provider' => 'Versicherungsanbieter',

    // Doctor attributes
    'specialization' => 'Fachgebiet',
    'license_number' => 'Approbationsnummer',
    'consultation_fee' => 'Beratungsgebühr',
    'bio' => 'Biografie',
    'years_of_experience' => 'Jahre Berufserfahrung',
    'education' => 'Ausbildung',
    'certifications' => 'Zertifikate',

    // Appointment attributes
    'appointment_date' => 'Termin Datum',
    'appointment_time' => 'Termin Uhrzeit',
    'appointment_type' => 'Terminart',
    'patient_id' => 'Patient',
    'doctor_id' => 'Arzt',
    'time_slot_id' => 'Zeitfenster',
    'reason' => 'Grund für den Besuch',
    'note' => 'Notiz',
    'first_visit' => 'Erstbesuch',
    'duration' => 'Dauer',

    // Medical Record attributes
    'chief_complaint' => 'Hauptbeschwerde',
    'diagnosis' => 'Diagnose',
    'symptoms' => 'Symptome',
    'treatment_plan' => 'Behandlungsplan',
    'vital_signs' => 'Vitalzeichen',
    'temperature' => 'Temperatur',
    'blood_pressure' => 'Blutdruck',
    'heart_rate' => 'Herzfrequenz',
    'respiratory_rate' => 'Atemfrequenz',
    'weight' => 'Gewicht',
    'height' => 'Größe',
    'bmi' => 'BMI',

    // Prescription attributes
    'medication_name' => 'Medikamentenname',
    'dosage' => 'Dosierung',
    'frequency' => 'Häufigkeit',
    'quantity' => 'Menge',
    'instructions' => 'Anweisungen',
    'valid_until' => 'gültig bis',
    'renewable' => 'verlängerbar',
    'refills' => 'Wiederholungen',

    // Certificate attributes
    'certificate_type' => 'Bescheinigungstyp',
    'issue_date' => 'Ausstellungsdatum',
    'expiry_date' => 'Ablaufdatum',
    'diagnosis_code' => 'Diagnosecode',
    'sick_leave_from' => 'Krankschreibung von',
    'sick_leave_to' => 'Krankschreibung bis',

    // Invoice attributes
    'invoice_number' => 'Rechnungsnummer',
    'invoice_date' => 'Rechnungsdatum',
    'due_date' => 'Fälligkeitsdatum',
    'subtotal' => 'Zwischensumme',
    'tax' => 'Steuer',
    'discount' => 'Rabatt',
    'total' => 'Gesamtbetrag',
    'amount_paid' => 'gezahlter Betrag',
    'balance' => 'Saldo',
    'payment_method' => 'Zahlungsmethode',
    'payment_status' => 'Zahlungsstatus',

    // Document attributes
    'document_title' => 'Dokumenttitel',
    'document_type' => 'Dokumenttyp',
    'document_date' => 'Dokumentdatum',
    'file' => 'Datei',
    'file_name' => 'Dateiname',
    'file_size' => 'Dateigröße',
    'mime_type' => 'Dateityp',
    'shared_with_patient' => 'mit Patient geteilt',

    // Time Slot attributes
    'start_time' => 'Startzeit',
    'end_time' => 'Endzeit',
    'day_of_week' => 'Wochentag',
    'is_available' => 'verfügbar',
    'max_patients' => 'maximale Patientenzahl',

    // Waiting Room attributes
    'check_in_time' => 'Check-in-Zeit',
    'queue_position' => 'Position in der Warteschlange',
    'estimated_wait_time' => 'geschätzte Wartezeit',

    // Inventory attributes
    'item_name' => 'Artikelname',
    'item_code' => 'Artikelcode',
    'category' => 'Kategorie',
    'supplier' => 'Lieferant',
    'quantity' => 'Menge',
    'unit_price' => 'Stückpreis',
    'expiry_date' => 'Ablaufdatum',
    'reorder_level' => 'Nachbestelllevel',
    'location' => 'Standort',

    // Family Member attributes
    'relationship' => 'Beziehung',
    'guardian_name' => 'Name des Vormunds',
    'guardian_phone' => 'Telefon des Vormunds',

    // Consent attributes
    'consent_type' => 'Einwilligungstyp',
    'given_at' => 'erteilt am',
    'withdrawn_at' => 'widerrufen am',
    'consent_text' => 'Einwilligungstext',

    // Message/Communication attributes
    'subject' => 'Betreff',
    'message' => 'Nachricht',
    'recipient_id' => 'Empfänger',
    'sender_id' => 'Absender',
    'read_at' => 'gelesen am',

    // Video Conference attributes
    'meeting_id' => 'Meeting-ID',
    'meeting_link' => 'Meeting-Link',
    'scheduled_at' => 'geplant für',
    'started_at' => 'gestartet um',
    'ended_at' => 'beendet um',

    // Settings attributes
    'timezone' => 'Zeitzone',
    'language' => 'Sprache',
    'theme' => 'Design',
    'notifications_enabled' => 'Benachrichtigungen aktiviert',
    'email_notifications' => 'E-Mail-Benachrichtigungen',
    'sms_notifications' => 'SMS-Benachrichtigungen',

    // System attributes
    'created_at' => 'erstellt am',
    'updated_at' => 'aktualisiert am',
    'deleted_at' => 'gelöscht am',
    'created_by' => 'erstellt von',
    'updated_by' => 'aktualisiert von',
];
