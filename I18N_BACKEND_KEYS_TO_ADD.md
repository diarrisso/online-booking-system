# Backend Translation Keys To Add
**Quick Reference for Remaining i18n Implementation**

---

## Appointments Module

### Add to `ui.admin.appointments` section in all 3 language files

```php
// EN (/lang/en/ui.php)
'search_label' => 'Search',
'all_statuses' => 'All',
'start_date' => 'Start Date',
'end_date' => 'End Date',
'filter_button' => 'Filter',
'reset_button' => 'Reset',
'table_patient' => 'Patient',
'table_type' => 'Type',
'table_date' => 'Date',
'table_time' => 'Time',
'table_doctor' => 'Doctor',
'table_status' => 'Status',
'table_actions' => 'Actions',
'showing_from_to' => 'Showing :from to :to of :total appointments',
'appointment_details' => 'Appointment Details',
'first_visit' => 'First Visit',
'patient_label' => 'Patient',
'date_label' => 'Date',
'time_label' => 'Time',
'appointment_type_label' => 'Appointment Type',
'doctor_label' => 'Doctor',
'insurance_label' => 'Insurance',
'note_label' => 'Note',
'change_status' => 'Change Status',
'update_status_description' => 'Update the appointment status',
'new_status_label' => 'New Status',
'cancel_button' => 'Cancel',
'save_button' => 'Save',
'loading' => 'Loading...',
'select_doctor_and_date' => 'Please select a doctor and date first',
'no_slots_available' => 'No time slots available for this date',
'no_insurance' => 'No insurance',

// FR (/lang/fr/ui.php)
'search_label' => 'Rechercher',
'all_statuses' => 'Tous',
'start_date' => 'Date Début',
'end_date' => 'Date Fin',
'filter_button' => 'Filtrer',
'reset_button' => 'Réinitialiser',
'table_patient' => 'Patient',
'table_type' => 'Type',
'table_date' => 'Date',
'table_time' => 'Heure',
'table_doctor' => 'Médecin',
'table_status' => 'Statut',
'table_actions' => 'Actions',
'showing_from_to' => 'Affichage de :from à :to sur :total rendez-vous',
'appointment_details' => 'Détails du Rendez-vous',
'first_visit' => 'Première Visite',
'patient_label' => 'Patient',
'date_label' => 'Date',
'time_label' => 'Heure',
'appointment_type_label' => 'Type de Rendez-vous',
'doctor_label' => 'Médecin',
'insurance_label' => 'Assurance',
'note_label' => 'Note',
'change_status' => 'Changer le Statut',
'update_status_description' => 'Mettez à jour le statut du rendez-vous',
'new_status_label' => 'Nouveau Statut',
'cancel_button' => 'Annuler',
'save_button' => 'Enregistrer',
'loading' => 'Chargement...',
'select_doctor_and_date' => 'Veuillez d\'abord sélectionner un médecin et une date',
'no_slots_available' => 'Aucun créneau disponible pour cette date',
'no_insurance' => 'Sans assurance',

// DE (/lang/de/ui.php)
'search_label' => 'Suchen',
'all_statuses' => 'Alle',
'start_date' => 'Startdatum',
'end_date' => 'Enddatum',
'filter_button' => 'Filtern',
'reset_button' => 'Zurücksetzen',
'table_patient' => 'Patient',
'table_type' => 'Typ',
'table_date' => 'Datum',
'table_time' => 'Uhrzeit',
'table_doctor' => 'Arzt',
'table_status' => 'Status',
'table_actions' => 'Aktionen',
'showing_from_to' => 'Anzeige von :from bis :to von :total Terminen',
'appointment_details' => 'Termindetails',
'first_visit' => 'Erster Besuch',
'patient_label' => 'Patient',
'date_label' => 'Datum',
'time_label' => 'Uhrzeit',
'appointment_type_label' => 'Termintyp',
'doctor_label' => 'Arzt',
'insurance_label' => 'Versicherung',
'note_label' => 'Notiz',
'change_status' => 'Status Ändern',
'update_status_description' => 'Terminstatus aktualisieren',
'new_status_label' => 'Neuer Status',
'cancel_button' => 'Abbrechen',
'save_button' => 'Speichern',
'loading' => 'Laden...',
'select_doctor_and_date' => 'Bitte wählen Sie zuerst einen Arzt und ein Datum',
'no_slots_available' => 'Keine Zeitfenster für dieses Datum verfügbar',
'no_insurance' => 'Keine Versicherung',
```

---

## Medical Records Module

### Add new section `ui.admin.medical_records` in all 3 language files

```php
// EN
'medical_records' => [
    'title' => 'Medical Records',
    'subtitle' => 'Consultation and patient record management',
    'create' => 'New Record',
    'edit' => 'Edit Record',
    'view' => 'View Record',
    'delete_confirm' => 'Are you sure you want to delete this record?',
    'no_records_found' => 'No records found',
    'no_records_message' => 'Create your first medical record to get started',
    'create_record' => 'Create Record',
    'record_list' => 'Record List',
    'record_count' => 'medical record(s)',
    'patient' => 'Patient',
    'doctor' => 'Doctor',
    'visit_date' => 'Visit Date',
    'chief_complaint' => 'Chief Complaint',
    'diagnosis' => 'Diagnosis',
    'diagnosis_not_provided' => 'Not provided',
    'locked' => 'Locked',
    'search_placeholder' => 'Search by patient, diagnosis...',
    'search_and_filters' => 'Search and Filters',
    'advanced_filters' => 'Advanced Filters',
    'record_details' => 'Record Details',
    'consultation_notes' => 'Consultation Notes',
    'vital_signs' => 'Vital Signs',
    'examination' => 'Examination',
    'treatment_plan' => 'Treatment Plan',
    'follow_up' => 'Follow-up',
],

// FR
'medical_records' => [
    'title' => 'Dossiers Médicaux',
    'subtitle' => 'Gestion des consultations et dossiers patients',
    'create' => 'Nouveau Dossier',
    'edit' => 'Modifier le Dossier',
    'view' => 'Voir le Dossier',
    'delete_confirm' => 'Êtes-vous sûr de vouloir supprimer ce dossier ?',
    'no_records_found' => 'Aucun dossier trouvé',
    'no_records_message' => 'Créez votre premier dossier médical pour commencer',
    'create_record' => 'Créer un Dossier',
    'record_list' => 'Liste des Dossiers',
    'record_count' => 'dossier(s) médical/médicaux',
    'patient' => 'Patient',
    'doctor' => 'Médecin',
    'visit_date' => 'Date de Visite',
    'chief_complaint' => 'Motif de Consultation',
    'diagnosis' => 'Diagnostic',
    'diagnosis_not_provided' => 'Non fourni',
    'locked' => 'Verrouillé',
    'search_placeholder' => 'Rechercher par patient, diagnostic...',
    'search_and_filters' => 'Recherche et Filtres',
    'advanced_filters' => 'Filtres Avancés',
    'record_details' => 'Détails du Dossier',
    'consultation_notes' => 'Notes de Consultation',
    'vital_signs' => 'Signes Vitaux',
    'examination' => 'Examen',
    'treatment_plan' => 'Plan de Traitement',
    'follow_up' => 'Suivi',
],

// DE
'medical_records' => [
    'title' => 'Krankenakten',
    'subtitle' => 'Konsultations- und Patientenaktenverwaltung',
    'create' => 'Neue Akte',
    'edit' => 'Akte Bearbeiten',
    'view' => 'Akte Ansehen',
    'delete_confirm' => 'Sind Sie sicher, dass Sie diese Akte löschen möchten?',
    'no_records_found' => 'Keine Akten gefunden',
    'no_records_message' => 'Erstellen Sie Ihre erste Krankenakte, um zu beginnen',
    'create_record' => 'Akte Erstellen',
    'record_list' => 'Aktenliste',
    'record_count' => 'Krankenakte(n)',
    'patient' => 'Patient',
    'doctor' => 'Arzt',
    'visit_date' => 'Besuchsdatum',
    'chief_complaint' => 'Hauptbeschwerde',
    'diagnosis' => 'Diagnose',
    'diagnosis_not_provided' => 'Nicht angegeben',
    'locked' => 'Gesperrt',
    'search_placeholder' => 'Nach Patient, Diagnose suchen...',
    'search_and_filters' => 'Suche und Filter',
    'advanced_filters' => 'Erweiterte Filter',
    'record_details' => 'Aktendetails',
    'consultation_notes' => 'Konsultationsnotizen',
    'vital_signs' => 'Vitalzeichen',
    'examination' => 'Untersuchung',
    'treatment_plan' => 'Behandlungsplan',
    'follow_up' => 'Nachsorge',
],
```

---

## Doctor Portal Module

### Add new section `ui.doctor` in all 3 language files

```php
// EN
'doctor' => [
    'dashboard' => [
        'title' => 'Doctor Dashboard',
        'welcome' => 'Welcome, Dr. :name',
        'appointments_today' => 'Appointments Today',
        'patients_seen' => 'Patients Seen',
        'upcoming' => 'Upcoming',
        'completed' => 'Completed',
    ],
    'appointments' => [
        'title' => 'My Appointments',
        'today' => 'Today\'s Schedule',
        'upcoming' => 'Upcoming Appointments',
        'past' => 'Past Appointments',
        'no_appointments' => 'No appointments',
        'start_consultation' => 'Start Consultation',
        'view_details' => 'View Details',
    ],
    'patients' => [
        'title' => 'My Patients',
        'patient_list' => 'Patient List',
        'patient_details' => 'Patient Details',
        'medical_history' => 'Medical History',
        'recent_visits' => 'Recent Visits',
        'allergies' => 'Allergies',
        'chronic_conditions' => 'Chronic Conditions',
        'medications' => 'Current Medications',
    ],
    'consultation' => [
        'in_progress' => 'Consultation in Progress',
        'start' => 'Start Consultation',
        'end' => 'End Consultation',
        'notes' => 'Consultation Notes',
        'diagnosis' => 'Diagnosis',
        'treatment_plan' => 'Treatment Plan',
        'prescriptions' => 'Prescriptions',
        'certificates' => 'Medical Certificates',
        'save' => 'Save Consultation',
    ],
    'waiting_room' => [
        'title' => 'Waiting Room',
        'patients_waiting' => 'Patients Waiting',
        'call_next' => 'Call Next Patient',
        'queue_empty' => 'No patients waiting',
        'queue_position' => 'Position',
        'waiting_time' => 'Waiting Time',
    ],
    'profile' => [
        'title' => 'My Profile',
        'edit_profile' => 'Edit Profile',
        'specialization' => 'Specialization',
        'license_number' => 'License Number',
        'consultation_fee' => 'Consultation Fee',
        'working_hours' => 'Working Hours',
        'bio' => 'Biography',
    ],
    'agenda' => [
        'title' => 'My Agenda',
        'calendar_view' => 'Calendar View',
        'list_view' => 'List View',
        'today' => 'Today',
        'week' => 'Week',
        'month' => 'Month',
    ],
],

// FR
'doctor' => [
    'dashboard' => [
        'title' => 'Tableau de Bord Médecin',
        'welcome' => 'Bienvenue, Dr. :name',
        'appointments_today' => 'Rendez-vous Aujourd\'hui',
        'patients_seen' => 'Patients Vus',
        'upcoming' => 'À venir',
        'completed' => 'Terminés',
    ],
    'appointments' => [
        'title' => 'Mes Rendez-vous',
        'today' => 'Agenda du Jour',
        'upcoming' => 'Rendez-vous à Venir',
        'past' => 'Rendez-vous Passés',
        'no_appointments' => 'Aucun rendez-vous',
        'start_consultation' => 'Démarrer la Consultation',
        'view_details' => 'Voir Détails',
    ],
    'patients' => [
        'title' => 'Mes Patients',
        'patient_list' => 'Liste des Patients',
        'patient_details' => 'Détails du Patient',
        'medical_history' => 'Historique Médical',
        'recent_visits' => 'Visites Récentes',
        'allergies' => 'Allergies',
        'chronic_conditions' => 'Maladies Chroniques',
        'medications' => 'Médicaments Actuels',
    ],
    'consultation' => [
        'in_progress' => 'Consultation en Cours',
        'start' => 'Démarrer la Consultation',
        'end' => 'Terminer la Consultation',
        'notes' => 'Notes de Consultation',
        'diagnosis' => 'Diagnostic',
        'treatment_plan' => 'Plan de Traitement',
        'prescriptions' => 'Ordonnances',
        'certificates' => 'Certificats Médicaux',
        'save' => 'Enregistrer la Consultation',
    ],
    'waiting_room' => [
        'title' => 'Salle d\'Attente',
        'patients_waiting' => 'Patients en Attente',
        'call_next' => 'Appeler le Prochain Patient',
        'queue_empty' => 'Aucun patient en attente',
        'queue_position' => 'Position',
        'waiting_time' => 'Temps d\'Attente',
    ],
    'profile' => [
        'title' => 'Mon Profil',
        'edit_profile' => 'Modifier le Profil',
        'specialization' => 'Spécialisation',
        'license_number' => 'Numéro de Licence',
        'consultation_fee' => 'Tarif de Consultation',
        'working_hours' => 'Horaires de Travail',
        'bio' => 'Biographie',
    ],
    'agenda' => [
        'title' => 'Mon Agenda',
        'calendar_view' => 'Vue Calendrier',
        'list_view' => 'Vue Liste',
        'today' => 'Aujourd\'hui',
        'week' => 'Semaine',
        'month' => 'Mois',
    ],
],

// DE
'doctor' => [
    'dashboard' => [
        'title' => 'Arzt-Dashboard',
        'welcome' => 'Willkommen, Dr. :name',
        'appointments_today' => 'Termine Heute',
        'patients_seen' => 'Behandelte Patienten',
        'upcoming' => 'Bevorstehend',
        'completed' => 'Abgeschlossen',
    ],
    'appointments' => [
        'title' => 'Meine Termine',
        'today' => 'Heutiger Zeitplan',
        'upcoming' => 'Bevorstehende Termine',
        'past' => 'Vergangene Termine',
        'no_appointments' => 'Keine Termine',
        'start_consultation' => 'Konsultation Starten',
        'view_details' => 'Details Ansehen',
    ],
    'patients' => [
        'title' => 'Meine Patienten',
        'patient_list' => 'Patientenliste',
        'patient_details' => 'Patientendetails',
        'medical_history' => 'Krankengeschichte',
        'recent_visits' => 'Kürzliche Besuche',
        'allergies' => 'Allergien',
        'chronic_conditions' => 'Chronische Erkrankungen',
        'medications' => 'Aktuelle Medikamente',
    ],
    'consultation' => [
        'in_progress' => 'Konsultation läuft',
        'start' => 'Konsultation Starten',
        'end' => 'Konsultation Beenden',
        'notes' => 'Konsultationsnotizen',
        'diagnosis' => 'Diagnose',
        'treatment_plan' => 'Behandlungsplan',
        'prescriptions' => 'Rezepte',
        'certificates' => 'Ärztliche Bescheinigungen',
        'save' => 'Konsultation Speichern',
    ],
    'waiting_room' => [
        'title' => 'Wartezimmer',
        'patients_waiting' => 'Wartende Patienten',
        'call_next' => 'Nächsten Patienten Rufen',
        'queue_empty' => 'Keine wartenden Patienten',
        'queue_position' => 'Position',
        'waiting_time' => 'Wartezeit',
    ],
    'profile' => [
        'title' => 'Mein Profil',
        'edit_profile' => 'Profil Bearbeiten',
        'specialization' => 'Fachgebiet',
        'license_number' => 'Approbationsnummer',
        'consultation_fee' => 'Konsultationsgebühr',
        'working_hours' => 'Arbeitszeiten',
        'bio' => 'Biographie',
    ],
    'agenda' => [
        'title' => 'Mein Kalender',
        'calendar_view' => 'Kalenderansicht',
        'list_view' => 'Listenansicht',
        'today' => 'Heute',
        'week' => 'Woche',
        'month' => 'Monat',
    ],
],
```

---

## Patient Portal Module

### Add new section `ui.patient` in all 3 language files

```php
// EN
'patient' => [
    'dashboard' => [
        'title' => 'My Dashboard',
        'welcome' => 'Welcome, :name',
        'upcoming_appointments' => 'Upcoming Appointments',
        'recent_documents' => 'Recent Documents',
        'my_health' => 'My Health Information',
        'book_appointment' => 'Book Appointment',
        'view_documents' => 'View Documents',
        'send_message' => 'Send Message to Doctor',
        'no_upcoming_appointments' => 'No upcoming appointments',
        'view_all_appointments' => 'View All Appointments',
        'view_all_documents' => 'View All Documents',
    ],
    'appointments' => [
        'title' => 'My Appointments',
        'book_new' => 'Book New Appointment',
        'no_appointments' => 'No appointments scheduled',
        'upcoming' => 'Upcoming',
        'past' => 'Past Appointments',
        'cancel' => 'Cancel Appointment',
        'reschedule' => 'Reschedule',
        'confirm_cancel' => 'Are you sure you want to cancel this appointment?',
    ],
    'profile' => [
        'title' => 'My Profile',
        'personal_info' => 'Personal Information',
        'emergency_contact' => 'Emergency Contact',
        'medical_info' => 'Medical Information',
        'update_profile' => 'Update Profile',
        'change_password' => 'Change Password',
    ],
],

// FR
'patient' => [
    'dashboard' => [
        'title' => 'Mon Tableau de Bord',
        'welcome' => 'Bienvenue, :name',
        'upcoming_appointments' => 'Rendez-vous à Venir',
        'recent_documents' => 'Documents Récents',
        'my_health' => 'Mes Informations de Santé',
        'book_appointment' => 'Prendre Rendez-vous',
        'view_documents' => 'Voir Documents',
        'send_message' => 'Envoyer un Message au Médecin',
        'no_upcoming_appointments' => 'Aucun rendez-vous à venir',
        'view_all_appointments' => 'Voir Tous les Rendez-vous',
        'view_all_documents' => 'Voir Tous les Documents',
    ],
    'appointments' => [
        'title' => 'Mes Rendez-vous',
        'book_new' => 'Nouveau Rendez-vous',
        'no_appointments' => 'Aucun rendez-vous programmé',
        'upcoming' => 'À venir',
        'past' => 'Rendez-vous Passés',
        'cancel' => 'Annuler le Rendez-vous',
        'reschedule' => 'Reprogrammer',
        'confirm_cancel' => 'Êtes-vous sûr de vouloir annuler ce rendez-vous ?',
    ],
    'profile' => [
        'title' => 'Mon Profil',
        'personal_info' => 'Informations Personnelles',
        'emergency_contact' => 'Contact d\'Urgence',
        'medical_info' => 'Informations Médicales',
        'update_profile' => 'Mettre à Jour le Profil',
        'change_password' => 'Changer le Mot de Passe',
    ],
],

// DE
'patient' => [
    'dashboard' => [
        'title' => 'Mein Dashboard',
        'welcome' => 'Willkommen, :name',
        'upcoming_appointments' => 'Bevorstehende Termine',
        'recent_documents' => 'Aktuelle Dokumente',
        'my_health' => 'Meine Gesundheitsinformationen',
        'book_appointment' => 'Termin Buchen',
        'view_documents' => 'Dokumente Ansehen',
        'send_message' => 'Nachricht an Arzt Senden',
        'no_upcoming_appointments' => 'Keine bevorstehenden Termine',
        'view_all_appointments' => 'Alle Termine Ansehen',
        'view_all_documents' => 'Alle Dokumente Ansehen',
    ],
    'appointments' => [
        'title' => 'Meine Termine',
        'book_new' => 'Neuen Termin Buchen',
        'no_appointments' => 'Keine Termine geplant',
        'upcoming' => 'Bevorstehend',
        'past' => 'Vergangene Termine',
        'cancel' => 'Termin Absagen',
        'reschedule' => 'Umbuchen',
        'confirm_cancel' => 'Sind Sie sicher, dass Sie diesen Termin absagen möchten?',
    ],
    'profile' => [
        'title' => 'Mein Profil',
        'personal_info' => 'Persönliche Informationen',
        'emergency_contact' => 'Notfallkontakt',
        'medical_info' => 'Medizinische Informationen',
        'update_profile' => 'Profil Aktualisieren',
        'change_password' => 'Passwort Ändern',
    ],
],
```

---

## HOW TO USE THIS DOCUMENT

1. **Copy the entire section** for the module you're working on
2. **Paste into the appropriate position** in `/lang/en/ui.php`, `/lang/fr/ui.php`, `/lang/de/ui.php`
3. **Verify the section name** matches the Vue file's translation key usage (e.g., `ui.admin.appointments.*`)
4. **Adjust keys as needed** based on actual hardcoded strings found in the Vue files
5. **Add any additional keys** discovered during implementation

---

## QUICK IMPLEMENTATION CHECKLIST

For each module:
- [ ] Copy backend keys from this document
- [ ] Paste into EN lang file
- [ ] Paste into FR lang file
- [ ] Paste into DE lang file
- [ ] Update Vue files to use `t()` calls
- [ ] Test in all 3 languages
- [ ] Mark module as complete

---

**These keys are ready to paste - just copy, paste, test!**
