<?php

return [
    // Common PDF elements
    'page' => 'Page :current sur :total',
    'generated_on' => 'Généré le :date',
    'confidential' => 'CONFIDENTIEL',
    'signature' => 'Signature',
    'date' => 'Date',
    'stamp' => 'Cachet officiel',

    // Medical Certificate
    'certificate' => [
        'title' => 'Certificat médical',
        'certificate_number' => 'N° de certificat',
        'issue_date' => 'Date d\'émission',
        'patient_info' => 'Informations du patient',
        'patient_name' => 'Nom',
        'patient_dob' => 'Date de naissance',
        'patient_id' => 'N° de patient',
        'patient_address' => 'Adresse',

        'doctor_info' => 'Informations du médecin',
        'doctor_name' => 'Nom du médecin',
        'doctor_license' => 'N° d\'ordre',
        'doctor_specialty' => 'Spécialité',
        'doctor_contact' => 'Contact',

        'certification' => 'Certification médicale',
        'examination_date' => 'Date d\'examen',
        'diagnosis' => 'Diagnostic',
        'treatment' => 'Traitement',
        'medications' => 'Médicaments prescrits',

        'sick_leave' => [
            'title' => 'Arrêt de travail',
            'unable_to_work' => 'Le patient susmentionné est inapte au travail pour raisons médicales.',
            'period' => 'Période d\'arrêt',
            'from' => 'Du',
            'to' => 'Au',
            'total_days' => 'Nombre total de jours',
            'work_restrictions' => 'Restrictions de travail',
            'follow_up' => 'Suivi requis',
            'notes' => 'Notes supplémentaires',
        ],

        'fitness' => [
            'title' => 'Certificat d\'aptitude au travail',
            'fit_for_work' => 'Le patient est apte à reprendre le travail',
            'fit_with_restrictions' => 'Le patient est apte au travail avec les restrictions suivantes',
            'restrictions' => 'Restrictions',
            'effective_date' => 'Date d\'effet',
        ],

        'sports' => [
            'title' => 'Certificat de non-contre-indication à la pratique sportive',
            'cleared_for' => 'Autorisé pour la pratique sportive',
            'sport_type' => 'Type de sport/activité',
            'restrictions' => 'Restrictions/Limitations',
            'valid_until' => 'Valable jusqu\'au',
        ],

        'vaccination' => [
            'title' => 'Certificat de vaccination',
            'vaccine_name' => 'Nom du vaccin',
            'batch_number' => 'N° de lot',
            'vaccination_date' => 'Date de vaccination',
            'next_dose' => 'Prochaine dose prévue',
            'vaccination_site' => 'Site de vaccination',
            'adverse_reactions' => 'Réactions indésirables',
        ],

        'declaration' => 'Je certifie par la présente que les informations ci-dessus sont vraies et exactes selon mes connaissances médicales.',
        'legal_notice' => 'Ce certificat est délivré conformément aux normes professionnelles médicales et aux lois applicables.',
        'validity' => 'Ce certificat est valable :days jours à compter de la date d\'émission.',
        'verification' => 'Ce document peut être vérifié en contactant le médecin émetteur.',
    ],

    // Prescription
    'prescription' => [
        'title' => 'Ordonnance médicale',
        'rx_symbol' => 'Rx',
        'prescription_number' => 'N° d\'ordonnance',
        'issue_date' => 'Date d\'émission',
        'expiry_date' => 'Date d\'expiration',

        'patient_info' => 'Informations du patient',
        'patient_name' => 'Nom',
        'patient_dob' => 'Date de naissance',
        'patient_age' => 'Âge',
        'patient_weight' => 'Poids',
        'patient_allergies' => 'Allergies connues',

        'medications' => 'Médicaments prescrits',
        'medication_name' => 'Médicament',
        'dosage' => 'Posologie',
        'frequency' => 'Fréquence',
        'duration' => 'Durée',
        'quantity' => 'Quantité',
        'route' => 'Voie d\'administration',
        'refills' => 'Renouvellements autorisés',
        'substitution' => 'Substitution générique',
        'substitution_allowed' => 'Autorisée',
        'substitution_not_allowed' => 'Non autorisée',

        'instructions' => 'Instructions au patient',
        'take_with_food' => 'À prendre avec de la nourriture',
        'take_on_empty_stomach' => 'À prendre à jeun',
        'take_at_bedtime' => 'À prendre au coucher',
        'do_not_crush' => 'Ne pas écraser ni mâcher',
        'avoid_alcohol' => 'Éviter l\'alcool',
        'may_cause_drowsiness' => 'Peut causer de la somnolence',
        'complete_full_course' => 'Terminer le traitement complet comme prescrit',

        'warnings' => 'Avertissements et précautions',
        'side_effects' => 'Effets secondaires possibles',
        'drug_interactions' => 'Interactions médicamenteuses',
        'storage' => 'Instructions de conservation',

        'prescriber_info' => 'Informations du prescripteur',
        'prescriber_name' => 'Prescripteur',
        'prescriber_license' => 'N° d\'ordre',
        'prescriber_signature' => 'Signature du prescripteur',
        'prescriber_stamp' => 'Cachet professionnel',

        'pharmacy_info' => 'Réservé à la pharmacie',
        'dispensed_by' => 'Délivré par',
        'dispensed_date' => 'Date de délivrance',
        'pharmacist_signature' => 'Signature du pharmacien',

        'legal_notice' => 'Cette ordonnance n\'est valable que si présentée avec une pièce d\'identité.',
        'no_alterations' => 'Toute altération annule cette ordonnance.',
        'controlled_substance' => 'Substance contrôlée',
        'dea_number' => 'Numéro DEA',
    ],

    // Invoice
    'invoice' => [
        'title' => 'Facture médicale',
        'invoice' => 'FACTURE',
        'invoice_number' => 'N° de facture',
        'invoice_date' => 'Date de facture',
        'due_date' => 'Date d\'échéance',
        'payment_terms' => 'Conditions de paiement',

        'bill_to' => 'Facturé à',
        'patient_name' => 'Nom du patient',
        'patient_id' => 'N° de patient',
        'patient_address' => 'Adresse',
        'insurance_provider' => 'Assurance maladie',
        'policy_number' => 'N° de police',

        'provider_info' => 'Prestataire médical',
        'provider_name' => 'Nom du prestataire',
        'provider_address' => 'Adresse',
        'provider_phone' => 'Téléphone',
        'provider_email' => 'E-mail',
        'tax_id' => 'N° fiscal',

        'services' => 'Services fournis',
        'service_date' => 'Date du service',
        'description' => 'Description',
        'procedure_code' => 'Code d\'acte',
        'diagnosis_code' => 'Code de diagnostic',
        'quantity' => 'Qté',
        'unit_price' => 'Prix unitaire',
        'total' => 'Total',

        'summary' => 'Récapitulatif de la facture',
        'subtotal' => 'Sous-total',
        'tax' => 'Taxes',
        'discount' => 'Remise',
        'insurance_coverage' => 'Prise en charge assurance',
        'patient_responsibility' => 'Reste à charge patient',
        'amount_paid' => 'Montant payé',
        'balance_due' => 'Solde dû',
        'total_amount' => 'Montant total',

        'payment_info' => 'Informations de paiement',
        'payment_methods' => 'Modes de paiement acceptés',
        'payment_methods_list' => [
            'Espèces',
            'Carte bancaire',
            'Virement bancaire',
            'Assurance',
            'Chèque',
        ],
        'bank_details' => 'Coordonnées bancaires',
        'bank_name' => 'Nom de la banque',
        'account_number' => 'N° de compte',
        'routing_number' => 'Code banque',
        'swift_code' => 'Code SWIFT',

        'notes' => 'Notes',
        'terms' => 'Conditions générales',
        'late_payment' => 'Les paiements en retard sont soumis à :percent% d\'intérêts mensuels.',
        'payment_due' => 'Paiement dû sous :days jours.',
        'questions' => 'Questions ? Contactez-nous à :email ou :phone',

        'paid_stamp' => 'PAYÉ',
        'overdue_stamp' => 'EN RETARD',
        'cancelled_stamp' => 'ANNULÉ',

        'thank_you' => 'Merci pour votre paiement !',
    ],

    // Patient History Report
    'patient_history' => [
        'title' => 'Rapport d\'historique médical du patient',
        'report_date' => 'Date du rapport',
        'report_period' => 'Période couverte',

        'patient_demographics' => 'Informations démographiques du patient',
        'patient_name' => 'Nom',
        'patient_dob' => 'Date de naissance',
        'patient_age' => 'Âge',
        'patient_gender' => 'Sexe',
        'patient_blood_type' => 'Groupe sanguin',
        'patient_contact' => 'Coordonnées',
        'emergency_contact' => 'Contact d\'urgence',

        'insurance_info' => 'Informations d\'assurance',
        'insurance_provider' => 'Assureur',
        'policy_number' => 'N° de police',
        'group_number' => 'N° de groupe',
        'coverage_type' => 'Type de couverture',

        'medical_history' => 'Antécédents médicaux',
        'chronic_conditions' => 'Affections chroniques',
        'past_surgeries' => 'Chirurgies passées',
        'hospitalizations' => 'Hospitalisations antérieures',
        'family_history' => 'Antécédents familiaux',

        'medications' => 'Médicaments actuels',
        'medication_name' => 'Médicament',
        'dosage' => 'Posologie',
        'prescriber' => 'Prescrit par',
        'start_date' => 'Date de début',

        'allergies' => 'Allergies et réactions indésirables',
        'allergy_type' => 'Allergène',
        'reaction' => 'Réaction',
        'severity' => 'Gravité',

        'immunizations' => 'Historique de vaccination',
        'vaccine' => 'Vaccin',
        'date_administered' => 'Date d\'administration',
        'next_due' => 'Prochaine échéance',

        'visits' => 'Consultations récentes',
        'visit_date' => 'Date de consultation',
        'visit_type' => 'Type',
        'provider' => 'Professionnel',
        'chief_complaint' => 'Motif principal',
        'diagnosis' => 'Diagnostic',

        'lab_results' => 'Résultats d\'analyses',
        'test_name' => 'Analyse',
        'test_date' => 'Date',
        'result' => 'Résultat',
        'reference_range' => 'Valeurs de référence',
        'status' => 'Statut',

        'vital_signs' => 'Historique des signes vitaux',
        'blood_pressure' => 'Tension artérielle',
        'heart_rate' => 'Fréquence cardiaque',
        'temperature' => 'Température',
        'weight' => 'Poids',
        'height' => 'Taille',
        'bmi' => 'IMC',

        'lifestyle' => 'Informations de mode de vie',
        'smoking_status' => 'Statut tabagique',
        'alcohol_consumption' => 'Consommation d\'alcool',
        'exercise_frequency' => 'Fréquence d\'exercice',

        'confidentiality' => 'Ce document contient des informations de santé confidentielles protégées par la loi.',
    ],

    // GDPR Export
    'gdpr_export' => [
        'title' => 'Export de données personnelles',
        'subtitle' => 'Conformément à l\'article 15 du RGPD',
        'export_date' => 'Date d\'export',
        'request_date' => 'Date de demande',
        'subject_name' => 'Personne concernée',

        'introduction' => 'Ce document contient toutes les données personnelles que nous détenons à votre sujet dans nos systèmes.',

        'sections' => [
            'account_information' => 'Informations de compte',
            'personal_details' => 'Détails personnels',
            'medical_records' => 'Dossiers médicaux',
            'appointments' => 'Historique des rendez-vous',
            'prescriptions' => 'Ordonnances',
            'invoices' => 'Informations de facturation',
            'documents' => 'Documents',
            'communications' => 'Communications',
            'access_logs' => 'Journaux d\'accès',
            'consents' => 'Consentements donnés',
        ],

        'data_categories' => 'Catégories de données incluses',
        'data_retention' => 'Politique de conservation des données',
        'data_sharing' => 'Informations sur le partage des données',
        'your_rights' => 'Vos droits',
        'rights_list' => [
            'Droit d\'accès',
            'Droit de rectification',
            'Droit à l\'effacement',
            'Droit de limitation du traitement',
            'Droit à la portabilité des données',
            'Droit d\'opposition',
        ],

        'contact_info' => 'Contact protection des données',
        'dpo' => 'Délégué à la protection des données',
        'complaint_right' => 'Vous avez le droit de déposer une plainte auprès d\'une autorité de contrôle.',
    ],

    // Common footer elements
    'footer' => [
        'confidential_notice' => 'Ce document contient des informations médicales confidentielles.',
        'unauthorized_access' => 'L\'accès ou la divulgation non autorisés sont interdits.',
        'contact_us' => 'Nous contacter',
        'phone' => 'Téléphone',
        'email' => 'E-mail',
        'website' => 'Site web',
        'address' => 'Adresse',
    ],
];
