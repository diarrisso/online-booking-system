<?php

return [
    // Common attributes
    'name' => 'nom',
    'email' => 'adresse email',
    'password' => 'mot de passe',
    'password_confirmation' => 'confirmation du mot de passe',
    'phone' => 'numéro de téléphone',
    'address' => 'adresse',
    'city' => 'ville',
    'postal_code' => 'code postal',
    'date' => 'date',
    'time' => 'heure',
    'status' => 'statut',
    'description' => 'description',
    'notes' => 'notes',
    'type' => 'type',

    // User attributes
    'first_name' => 'prénom',
    'last_name' => 'nom',
    'full_name' => 'nom complet',
    'date_of_birth' => 'date de naissance',
    'gender' => 'genre',
    'national_id' => 'numéro d\'identification national',

    // Patient attributes
    'blood_type' => 'groupe sanguin',
    'allergies' => 'allergies',
    'chronic_diseases' => 'maladies chroniques',
    'emergency_contact_name' => 'nom du contact d\'urgence',
    'emergency_contact_phone' => 'téléphone du contact d\'urgence',
    'insurance_type' => 'type d\'assurance',
    'insurance_number' => 'numéro d\'assurance',
    'insurance_provider' => 'fournisseur d\'assurance',

    // Doctor attributes
    'specialization' => 'spécialité',
    'license_number' => 'numéro de licence',
    'consultation_fee' => 'tarif de consultation',
    'bio' => 'biographie',
    'years_of_experience' => 'années d\'expérience',
    'education' => 'formation',
    'certifications' => 'certifications',

    // Appointment attributes
    'appointment_date' => 'date du rendez-vous',
    'appointment_time' => 'heure du rendez-vous',
    'appointment_type' => 'type de rendez-vous',
    'patient_id' => 'patient',
    'doctor_id' => 'médecin',
    'time_slot_id' => 'créneau horaire',
    'reason' => 'motif de la visite',
    'note' => 'note',
    'first_visit' => 'première visite',
    'duration' => 'durée',

    // Medical Record attributes
    'chief_complaint' => 'motif de consultation',
    'diagnosis' => 'diagnostic',
    'symptoms' => 'symptômes',
    'treatment_plan' => 'plan de traitement',
    'vital_signs' => 'signes vitaux',
    'temperature' => 'température',
    'blood_pressure' => 'tension artérielle',
    'heart_rate' => 'fréquence cardiaque',
    'respiratory_rate' => 'fréquence respiratoire',
    'weight' => 'poids',
    'height' => 'taille',
    'bmi' => 'IMC',

    // Prescription attributes
    'medication_name' => 'nom du médicament',
    'dosage' => 'dosage',
    'frequency' => 'fréquence',
    'quantity' => 'quantité',
    'instructions' => 'instructions',
    'valid_until' => 'valable jusqu\'au',
    'renewable' => 'renouvelable',
    'refills' => 'renouvellements',

    // Certificate attributes
    'certificate_type' => 'type de certificat',
    'issue_date' => 'date d\'émission',
    'expiry_date' => 'date d\'expiration',
    'diagnosis_code' => 'code de diagnostic',
    'sick_leave_from' => 'arrêt de travail du',
    'sick_leave_to' => 'arrêt de travail au',

    // Invoice attributes
    'invoice_number' => 'numéro de facture',
    'invoice_date' => 'date de facture',
    'due_date' => 'date d\'échéance',
    'subtotal' => 'sous-total',
    'tax' => 'taxe',
    'discount' => 'remise',
    'total' => 'montant total',
    'amount_paid' => 'montant payé',
    'balance' => 'solde',
    'payment_method' => 'mode de paiement',
    'payment_status' => 'statut de paiement',

    // Document attributes
    'document_title' => 'titre du document',
    'document_type' => 'type de document',
    'document_date' => 'date du document',
    'file' => 'fichier',
    'file_name' => 'nom du fichier',
    'file_size' => 'taille du fichier',
    'mime_type' => 'type de fichier',
    'shared_with_patient' => 'partagé avec le patient',

    // Time Slot attributes
    'start_time' => 'heure de début',
    'end_time' => 'heure de fin',
    'day_of_week' => 'jour de la semaine',
    'is_available' => 'disponible',
    'max_patients' => 'nombre maximum de patients',

    // Waiting Room attributes
    'check_in_time' => 'heure d\'enregistrement',
    'queue_position' => 'position dans la file',
    'estimated_wait_time' => 'temps d\'attente estimé',

    // Inventory attributes
    'item_name' => 'nom de l\'article',
    'item_code' => 'code de l\'article',
    'category' => 'catégorie',
    'supplier' => 'fournisseur',
    'quantity' => 'quantité',
    'unit_price' => 'prix unitaire',
    'expiry_date' => 'date d\'expiration',
    'reorder_level' => 'niveau de réapprovisionnement',
    'location' => 'emplacement',

    // Family Member attributes
    'relationship' => 'relation',
    'guardian_name' => 'nom du tuteur',
    'guardian_phone' => 'téléphone du tuteur',

    // Consent attributes
    'consent_type' => 'type de consentement',
    'given_at' => 'donné le',
    'withdrawn_at' => 'retiré le',
    'consent_text' => 'texte du consentement',

    // Message/Communication attributes
    'subject' => 'sujet',
    'message' => 'message',
    'recipient_id' => 'destinataire',
    'sender_id' => 'expéditeur',
    'read_at' => 'lu le',

    // Video Conference attributes
    'meeting_id' => 'ID de réunion',
    'meeting_link' => 'lien de réunion',
    'scheduled_at' => 'planifié pour',
    'started_at' => 'démarré à',
    'ended_at' => 'terminé à',

    // Settings attributes
    'timezone' => 'fuseau horaire',
    'language' => 'langue',
    'theme' => 'thème',
    'notifications_enabled' => 'notifications activées',
    'email_notifications' => 'notifications par email',
    'sms_notifications' => 'notifications SMS',

    // System attributes
    'created_at' => 'créé le',
    'updated_at' => 'mis à jour le',
    'deleted_at' => 'supprimé le',
    'created_by' => 'créé par',
    'updated_by' => 'mis à jour par',
];
