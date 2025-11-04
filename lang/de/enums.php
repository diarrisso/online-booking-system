<?php

return [
    // Gender enum
    'gender' => [
        'male' => 'Männlich',
        'female' => 'Weiblich',
        'other' => 'Divers',
    ],

    // Insurance Type enum
    'insurance_type' => [
        'statutory' => 'Gesetzliche Versicherung',
        'private' => 'Private Versicherung',
        'self_pay' => 'Selbstzahler',
    ],

    // Smoking Status enum
    'smoking_status' => [
        'never' => 'Nie geraucht',
        'former' => 'Ehemaliger Raucher',
        'current' => 'Aktueller Raucher',
    ],

    // Alcohol Consumption enum
    'alcohol_consumption' => [
        'never' => 'Nie',
        'occasional' => 'Gelegentlich',
        'regular' => 'Regelmäßig',
        'heavy' => 'Stark',
    ],

    // Intake Form Status enum
    'intake_form_status' => [
        'pending' => 'Ausstehend',
        'reviewed' => 'Überprüft',
        'approved' => 'Genehmigt',
        'rejected' => 'Abgelehnt',
    ],

    // Appointment Status
    'appointment_status' => [
        'pending' => 'Ausstehend',
        'confirmed' => 'Bestätigt',
        'completed' => 'Abgeschlossen',
        'cancelled' => 'Abgesagt',
        'no_show' => 'Nicht Erschienen',
    ],

    // Waiting Room Status
    'waiting_status' => [
        'checked_in' => 'Eingecheckt',
        'waiting' => 'Wartend',
        'in_consultation' => 'In Behandlung',
        'completed' => 'Abgeschlossen',
    ],

    // Prescription Status
    'prescription_status' => [
        'active' => 'Aktiv',
        'dispensed' => 'Ausgegeben',
        'cancelled' => 'Abgesagt',
        'expired' => 'Abgelaufen',
    ],

    // Invoice Status
    'invoice_status' => [
        'draft' => 'Entwurf',
        'pending' => 'Ausstehend',
        'paid' => 'Bezahlt',
        'overdue' => 'Überfällig',
        'cancelled' => 'Storniert',
        'partially_paid' => 'Teilweise Bezahlt',
    ],

    // Payment Status
    'payment_status' => [
        'pending' => 'Ausstehend',
        'completed' => 'Abgeschlossen',
        'failed' => 'Fehlgeschlagen',
        'refunded' => 'Erstattet',
    ],

    // Payment Method
    'payment_method' => [
        'cash' => 'Bargeld',
        'credit_card' => 'Kreditkarte',
        'debit_card' => 'EC-Karte',
        'bank_transfer' => 'Banküberweisung',
        'insurance' => 'Versicherung',
        'other' => 'Sonstiges',
    ],

    // Certificate Types
    'certificate_type' => [
        'sick_leave' => 'Krankschreibung',
        'fitness_to_work' => 'Arbeitsfähigkeitsbescheinigung',
        'sports' => 'Sportbescheinigung',
        'school' => 'Schulbescheinigung',
        'disability' => 'Behinderungsbescheinigung',
        'death' => 'Todesbescheinigung',
        'birth' => 'Geburtsbescheinigung',
        'vaccination' => 'Impfbescheinigung',
        'general' => 'Allgemeine Bescheinigung',
        'driving' => 'Führerschein Ärztliches Attest',
        'travel' => 'Reisebescheinigung',
    ],

    // Document Types
    'document_type' => [
        'prescription' => 'Rezept',
        'certificate' => 'Ärztliche Bescheinigung',
        'invoice' => 'Rechnung',
        'lab_results' => 'Laborbefunde',
        'imaging' => 'Bildergebnisse',
        'report' => 'Ärztlicher Bericht',
        'consent' => 'Einwilligungsformular',
        'other' => 'Sonstiges',
    ],

    // Blood Types
    'blood_type' => [
        'a_positive' => 'A+',
        'a_negative' => 'A-',
        'b_positive' => 'B+',
        'b_negative' => 'B-',
        'ab_positive' => 'AB+',
        'ab_negative' => 'AB-',
        'o_positive' => 'O+',
        'o_negative' => 'O-',
        'unknown' => 'Unbekannt',
    ],

    // Relationship Types (Family Members)
    'relationship' => [
        'spouse' => 'Ehepartner(in)',
        'partner' => 'Partner(in)',
        'child' => 'Kind',
        'parent' => 'Elternteil',
        'sibling' => 'Geschwister',
        'grandparent' => 'Großelternteil',
        'grandchild' => 'Enkelkind',
        'other' => 'Andere',
    ],

    // Consultation Types
    'consultation_type' => [
        'initial' => 'Erstkonsultation',
        'follow_up' => 'Nachsorge',
        'urgent' => 'Notfallversorgung',
        'preventive' => 'Vorsorgeuntersuchung',
        'vaccination' => 'Impfung',
        'annual_checkup' => 'Jahresuntersuchung',
        'specialist' => 'Facharztkonsultation',
    ],

    // User Roles
    'role' => [
        'admin' => 'Administrator',
        'doctor' => 'Arzt',
        'secretary' => 'Sekretärin',
        'patient' => 'Patient',
    ],

    // Consent Types
    'consent_type' => [
        'treatment' => 'Behandlungseinwilligung',
        'data_processing' => 'Einwilligung Datenverarbeitung',
        'marketing' => 'Marketingkommunikation',
        'research' => 'Forschungsteilnahme',
        'photo' => 'Foto-/Videoeinwilligung',
    ],

    // Notification Channels
    'notification_channel' => [
        'email' => 'E-Mail',
        'sms' => 'SMS',
        'push' => 'Push-Benachrichtigung',
        'in_app' => 'In-App-Benachrichtigung',
    ],

    // Frequency (Recurring Items)
    'frequency' => [
        'daily' => 'Täglich',
        'weekly' => 'Wöchentlich',
        'biweekly' => 'Zweiwöchentlich',
        'monthly' => 'Monatlich',
        'quarterly' => 'Vierteljährlich',
        'yearly' => 'Jährlich',
    ],

    // Priority Levels
    'priority' => [
        'low' => 'Niedrig',
        'normal' => 'Normal',
        'high' => 'Hoch',
        'urgent' => 'Dringend',
    ],

    // Access Log Actions
    'access_action' => [
        'view' => 'Angesehen',
        'create' => 'Erstellt',
        'update' => 'Aktualisiert',
        'delete' => 'Gelöscht',
        'download' => 'Heruntergeladen',
        'export' => 'Exportiert',
        'print' => 'Gedruckt',
    ],

    // Hospitalization Status
    'hospitalization_status' => [
        'admitted' => 'Aufgenommen',
        'in_care' => 'In Behandlung',
        'discharge_pending' => 'Entlassung Ausstehend',
        'discharged' => 'Entlassen',
        'transferred' => 'Verlegt',
    ],

    // Admission Type
    'admission_type' => [
        'emergency' => 'Notfall',
        'scheduled' => 'Geplant',
        'transfer' => 'Verlegung',
        'observation' => 'Beobachtung',
    ],

    // Discharge Type
    'discharge_type' => [
        'normal' => 'Normal',
        'ama' => 'Gegen Ärztlichen Rat',
        'transferred' => 'Verlegt',
        'deceased' => 'Verstorben',
    ],

    // Room Status
    'room_status' => [
        'available' => 'Verfügbar',
        'occupied' => 'Belegt',
        'cleaning' => 'Reinigung',
        'maintenance' => 'Wartung',
        'out_of_service' => 'Außer Betrieb',
    ],

    // Room Type
    'room_type' => [
        'single' => 'Einzelzimmer',
        'double' => 'Doppelzimmer',
        'triple' => 'Dreierzimmer',
        'ward' => 'Station',
        'icu' => 'Intensivstation',
        'isolation' => 'Isolationszimmer',
        'maternity' => 'Entbindungsstation',
        'pediatric' => 'Kinderstation',
    ],
];
