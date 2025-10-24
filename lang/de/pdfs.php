<?php

return [
    // Common PDF elements
    'page' => 'Seite :current von :total',
    'generated_on' => 'Erstellt am :date',
    'confidential' => 'VERTRAULICH',
    'signature' => 'Unterschrift',
    'date' => 'Datum',
    'stamp' => 'Offizieller Stempel',

    // Medical Certificate
    'certificate' => [
        'title' => 'Ärztliche Bescheinigung',
        'certificate_number' => 'Bescheinigungs-Nr.',
        'issue_date' => 'Ausstellungsdatum',
        'patient_info' => 'Patienteninformationen',
        'patient_name' => 'Name',
        'patient_dob' => 'Geburtsdatum',
        'patient_id' => 'Patienten-ID',
        'patient_address' => 'Adresse',

        'doctor_info' => 'Arztinformationen',
        'doctor_name' => 'Arztname',
        'doctor_license' => 'Approbations-Nr.',
        'doctor_specialty' => 'Fachgebiet',
        'doctor_contact' => 'Kontakt',

        'certification' => 'Ärztliche Bescheinigung',
        'examination_date' => 'Untersuchungsdatum',
        'diagnosis' => 'Diagnose',
        'treatment' => 'Behandlung',
        'medications' => 'Verschriebene Medikamente',

        'sick_leave' => [
            'title' => 'Arbeitsunfähigkeitsbescheinigung',
            'unable_to_work' => 'Der oben genannte Patient ist aus medizinischen Gründen arbeitsunfähig.',
            'period' => 'Zeitraum',
            'from' => 'Von',
            'to' => 'Bis',
            'total_days' => 'Gesamttage',
            'work_restrictions' => 'Arbeitsbeschränkungen',
            'follow_up' => 'Nachuntersuchung erforderlich',
            'notes' => 'Zusätzliche Hinweise',
        ],

        'fitness' => [
            'title' => 'Arbeitsunfähigkeitsbescheinigung',
            'fit_for_work' => 'Der Patient ist arbeitsfähig',
            'fit_with_restrictions' => 'Der Patient ist mit folgenden Einschränkungen arbeitsfähig',
            'restrictions' => 'Einschränkungen',
            'effective_date' => 'Gültig ab',
        ],

        'sports' => [
            'title' => 'Sportärztliche Bescheinigung',
            'cleared_for' => 'Freigabe für sportliche Betätigung',
            'sport_type' => 'Sportart/Aktivität',
            'restrictions' => 'Einschränkungen/Beschränkungen',
            'valid_until' => 'Gültig bis',
        ],

        'vaccination' => [
            'title' => 'Impfbescheinigung',
            'vaccine_name' => 'Impfstoffname',
            'batch_number' => 'Chargennummer',
            'vaccination_date' => 'Impfdatum',
            'next_dose' => 'Nächste Dosis fällig',
            'vaccination_site' => 'Impfstelle',
            'adverse_reactions' => 'Unerwünschte Reaktionen',
        ],

        'declaration' => 'Hiermit bescheinige ich, dass die obigen Angaben nach bestem medizinischen Wissen wahrheitsgemäß und korrekt sind.',
        'legal_notice' => 'Diese Bescheinigung wird gemäß den medizinischen Berufsstandards und geltenden Gesetzen ausgestellt.',
        'validity' => 'Diese Bescheinigung ist :days Tage ab Ausstellungsdatum gültig.',
        'verification' => 'Dieses Dokument kann durch Kontaktaufnahme mit dem ausstellenden Arzt verifiziert werden.',
    ],

    // Prescription
    'prescription' => [
        'title' => 'Ärztliche Verordnung',
        'rx_symbol' => 'Rp.',
        'prescription_number' => 'Rezept-Nr.',
        'issue_date' => 'Ausstellungsdatum',
        'expiry_date' => 'Ablaufdatum',

        'patient_info' => 'Patienteninformationen',
        'patient_name' => 'Name',
        'patient_dob' => 'Geburtsdatum',
        'patient_age' => 'Alter',
        'patient_weight' => 'Gewicht',
        'patient_allergies' => 'Bekannte Allergien',

        'medications' => 'Verschriebene Medikamente',
        'medication_name' => 'Medikament',
        'dosage' => 'Dosierung',
        'frequency' => 'Häufigkeit',
        'duration' => 'Dauer',
        'quantity' => 'Menge',
        'route' => 'Verabreichungsweg',
        'refills' => 'Wiederholungen zulässig',
        'substitution' => 'Generische Substitution',
        'substitution_allowed' => 'Zulässig',
        'substitution_not_allowed' => 'Nicht zulässig',

        'instructions' => 'Patientenanweisungen',
        'take_with_food' => 'Mit Nahrung einnehmen',
        'take_on_empty_stomach' => 'Auf nüchternen Magen einnehmen',
        'take_at_bedtime' => 'Vor dem Schlafengehen einnehmen',
        'do_not_crush' => 'Nicht zerkleinern oder kauen',
        'avoid_alcohol' => 'Alkohol vermeiden',
        'may_cause_drowsiness' => 'Kann Schläfrigkeit verursachen',
        'complete_full_course' => 'Vollständige Behandlung wie verschrieben durchführen',

        'warnings' => 'Warnhinweise und Vorsichtsmaßnahmen',
        'side_effects' => 'Mögliche Nebenwirkungen',
        'drug_interactions' => 'Arzneimittelwechselwirkungen',
        'storage' => 'Lagerungshinweise',

        'prescriber_info' => 'Verschreiberinformationen',
        'prescriber_name' => 'Verschreiber',
        'prescriber_license' => 'Approbations-Nr.',
        'prescriber_signature' => 'Unterschrift des Verschreibers',
        'prescriber_stamp' => 'Praxisstempel',

        'pharmacy_info' => 'Nur für Apothekengebrauch',
        'dispensed_by' => 'Ausgegeben von',
        'dispensed_date' => 'Ausgabedatum',
        'pharmacist_signature' => 'Unterschrift des Apothekers',

        'legal_notice' => 'Dieses Rezept ist nur bei Vorlage eines Ausweises gültig.',
        'no_alterations' => 'Jegliche Änderungen machen dieses Rezept ungültig.',
        'controlled_substance' => 'Kontrollierte Substanz',
        'dea_number' => 'DEA-Nummer',
    ],

    // Invoice
    'invoice' => [
        'title' => 'Medizinische Rechnung',
        'invoice' => 'RECHNUNG',
        'invoice_number' => 'Rechnungs-Nr.',
        'invoice_date' => 'Rechnungsdatum',
        'due_date' => 'Fälligkeitsdatum',
        'payment_terms' => 'Zahlungsbedingungen',

        'bill_to' => 'Rechnung an',
        'patient_name' => 'Patientenname',
        'patient_id' => 'Patienten-ID',
        'patient_address' => 'Adresse',
        'insurance_provider' => 'Versicherungsträger',
        'policy_number' => 'Versicherungsnummer',

        'provider_info' => 'Medizinischer Leistungserbringer',
        'provider_name' => 'Name des Leistungserbringers',
        'provider_address' => 'Adresse',
        'provider_phone' => 'Telefon',
        'provider_email' => 'E-Mail',
        'tax_id' => 'Steuernummer',

        'services' => 'Erbrachte Leistungen',
        'service_date' => 'Leistungsdatum',
        'description' => 'Beschreibung',
        'procedure_code' => 'Leistungsziffer',
        'diagnosis_code' => 'Diagnoseschlüssel',
        'quantity' => 'Anz.',
        'unit_price' => 'Einzelpreis',
        'total' => 'Gesamt',

        'summary' => 'Rechnungszusammenfassung',
        'subtotal' => 'Zwischensumme',
        'tax' => 'Steuer',
        'discount' => 'Rabatt',
        'insurance_coverage' => 'Versicherungsleistung',
        'patient_responsibility' => 'Eigenanteil Patient',
        'amount_paid' => 'Gezahlter Betrag',
        'balance_due' => 'Fälliger Saldo',
        'total_amount' => 'Gesamtbetrag',

        'payment_info' => 'Zahlungsinformationen',
        'payment_methods' => 'Akzeptierte Zahlungsmethoden',
        'payment_methods_list' => [
            'Bargeld',
            'Kredit-/Debitkarte',
            'Banküberweisung',
            'Versicherung',
            'Scheck',
        ],
        'bank_details' => 'Bankverbindung',
        'bank_name' => 'Bankname',
        'account_number' => 'Kontonummer',
        'routing_number' => 'Bankleitzahl',
        'swift_code' => 'SWIFT-Code',

        'notes' => 'Hinweise',
        'terms' => 'Geschäftsbedingungen',
        'late_payment' => 'Verspätete Zahlungen unterliegen :percent% monatlichen Zinsen.',
        'payment_due' => 'Zahlung fällig innerhalb von :days Tagen.',
        'questions' => 'Fragen? Kontaktieren Sie uns unter :email oder :phone',

        'paid_stamp' => 'BEZAHLT',
        'overdue_stamp' => 'ÜBERFÄLLIG',
        'cancelled_stamp' => 'STORNIERT',

        'thank_you' => 'Vielen Dank für Ihre Zahlung!',
    ],

    // Patient History Report
    'patient_history' => [
        'title' => 'Patientenakte',
        'report_date' => 'Berichtsdatum',
        'report_period' => 'Erfasster Zeitraum',

        'patient_demographics' => 'Patientendaten',
        'patient_name' => 'Name',
        'patient_dob' => 'Geburtsdatum',
        'patient_age' => 'Alter',
        'patient_gender' => 'Geschlecht',
        'patient_blood_type' => 'Blutgruppe',
        'patient_contact' => 'Kontaktinformationen',
        'emergency_contact' => 'Notfallkontakt',

        'insurance_info' => 'Versicherungsinformationen',
        'insurance_provider' => 'Versicherungsträger',
        'policy_number' => 'Versicherungsnummer',
        'group_number' => 'Gruppennummer',
        'coverage_type' => 'Versicherungsart',

        'medical_history' => 'Krankengeschichte',
        'chronic_conditions' => 'Chronische Erkrankungen',
        'past_surgeries' => 'Frühere Operationen',
        'hospitalizations' => 'Frühere Krankenhausaufenthalte',
        'family_history' => 'Familienanamnese',

        'medications' => 'Aktuelle Medikation',
        'medication_name' => 'Medikament',
        'dosage' => 'Dosierung',
        'prescriber' => 'Verschrieben von',
        'start_date' => 'Startdatum',

        'allergies' => 'Allergien und Unverträglichkeiten',
        'allergy_type' => 'Allergen',
        'reaction' => 'Reaktion',
        'severity' => 'Schweregrad',

        'immunizations' => 'Impfhistorie',
        'vaccine' => 'Impfstoff',
        'date_administered' => 'Verabreichungsdatum',
        'next_due' => 'Nächste Fälligkeit',

        'visits' => 'Bisherige Besuche',
        'visit_date' => 'Besuchsdatum',
        'visit_type' => 'Typ',
        'provider' => 'Behandler',
        'chief_complaint' => 'Hauptbeschwerde',
        'diagnosis' => 'Diagnose',

        'lab_results' => 'Laborergebnisse',
        'test_name' => 'Test',
        'test_date' => 'Datum',
        'result' => 'Ergebnis',
        'reference_range' => 'Referenzbereich',
        'status' => 'Status',

        'vital_signs' => 'Vitalzeichen-Historie',
        'blood_pressure' => 'Blutdruck',
        'heart_rate' => 'Herzfrequenz',
        'temperature' => 'Temperatur',
        'weight' => 'Gewicht',
        'height' => 'Größe',
        'bmi' => 'BMI',

        'lifestyle' => 'Lebensstil-Informationen',
        'smoking_status' => 'Raucherstatus',
        'alcohol_consumption' => 'Alkoholkonsum',
        'exercise_frequency' => 'Bewegungshäufigkeit',

        'confidentiality' => 'Dieses Dokument enthält vertrauliche Patientengesundheitsinformationen, die gesetzlich geschützt sind.',
    ],

    // GDPR Export
    'gdpr_export' => [
        'title' => 'Export personenbezogener Daten',
        'subtitle' => 'Gemäß Artikel 15 DSGVO',
        'export_date' => 'Exportdatum',
        'request_date' => 'Antragsdatum',
        'subject_name' => 'Betroffene Person',

        'introduction' => 'Dieses Dokument enthält alle personenbezogenen Daten, die wir über Sie in unseren Systemen speichern.',

        'sections' => [
            'account_information' => 'Kontoinformationen',
            'personal_details' => 'Persönliche Angaben',
            'medical_records' => 'Krankenakten',
            'appointments' => 'Terminhistorie',
            'prescriptions' => 'Rezepte',
            'invoices' => 'Rechnungsinformationen',
            'documents' => 'Dokumente',
            'communications' => 'Kommunikation',
            'access_logs' => 'Zugriffsprotokolle',
            'consents' => 'Erteilte Einwilligungen',
        ],

        'data_categories' => 'Enthaltene Datenkategorien',
        'data_retention' => 'Datenspeicherungsrichtlinie',
        'data_sharing' => 'Informationen zur Datenfreigabe',
        'your_rights' => 'Ihre Rechte',
        'rights_list' => [
            'Recht auf Auskunft',
            'Recht auf Berichtigung',
            'Recht auf Löschung',
            'Recht auf Einschränkung der Verarbeitung',
            'Recht auf Datenübertragbarkeit',
            'Widerspruchsrecht',
        ],

        'contact_info' => 'Datenschutzkontakt',
        'dpo' => 'Datenschutzbeauftragter',
        'complaint_right' => 'Sie haben das Recht, sich bei einer Aufsichtsbehörde zu beschweren.',
    ],

    // Common footer elements
    'footer' => [
        'confidential_notice' => 'Dieses Dokument enthält vertrauliche medizinische Informationen.',
        'unauthorized_access' => 'Unbefugter Zugriff oder Weitergabe ist untersagt.',
        'contact_us' => 'Kontakt',
        'phone' => 'Telefon',
        'email' => 'E-Mail',
        'website' => 'Website',
        'address' => 'Adresse',
    ],
];
