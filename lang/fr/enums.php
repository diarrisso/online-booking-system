<?php

return [
    // Gender enum
    'gender' => [
        'male' => 'Homme',
        'female' => 'Femme',
        'other' => 'Autre',
    ],

    // Insurance Type enum
    'insurance_type' => [
        'statutory' => 'Assurance Obligatoire',
        'private' => 'Assurance Privée',
        'self_pay' => 'Payant',
    ],

    // Smoking Status enum
    'smoking_status' => [
        'never' => 'Jamais fumé',
        'former' => 'Ancien fumeur',
        'current' => 'Fumeur actuel',
    ],

    // Alcohol Consumption enum
    'alcohol_consumption' => [
        'never' => 'Jamais',
        'occasional' => 'Occasionnel',
        'regular' => 'Régulier',
        'heavy' => 'Important',
    ],

    // Intake Form Status enum
    'intake_form_status' => [
        'pending' => 'En attente',
        'reviewed' => 'Révisé',
        'approved' => 'Approuvé',
        'rejected' => 'Rejeté',
    ],

    // Appointment Status
    'appointment_status' => [
        'pending' => 'En Attente',
        'confirmed' => 'Confirmé',
        'completed' => 'Terminé',
        'cancelled' => 'Annulé',
        'no_show' => 'Absent',
    ],

    // Waiting Room Status
    'waiting_status' => [
        'checked_in' => 'Enregistré',
        'waiting' => 'En Attente',
        'in_consultation' => 'En Consultation',
        'completed' => 'Terminé',
    ],

    // Prescription Status
    'prescription_status' => [
        'active' => 'Actif',
        'dispensed' => 'Délivré',
        'cancelled' => 'Annulé',
        'expired' => 'Expiré',
    ],

    // Invoice Status
    'invoice_status' => [
        'draft' => 'Brouillon',
        'pending' => 'En Attente',
        'paid' => 'Payée',
        'overdue' => 'En Retard',
        'cancelled' => 'Annulée',
        'partially_paid' => 'Partiellement Payée',
    ],

    // Payment Status
    'payment_status' => [
        'pending' => 'En Attente',
        'completed' => 'Terminé',
        'failed' => 'Échoué',
        'refunded' => 'Remboursé',
    ],

    // Payment Method
    'payment_method' => [
        'cash' => 'Espèces',
        'credit_card' => 'Carte de Crédit',
        'debit_card' => 'Carte de Débit',
        'bank_transfer' => 'Virement Bancaire',
        'insurance' => 'Assurance',
        'other' => 'Autre',
    ],

    // Certificate Types
    'certificate_type' => [
        'sick_leave' => 'Arrêt de Travail',
        'fitness_to_work' => 'Aptitude au Travail',
        'sports' => 'Certificat Sport',
        'school' => 'Certificat Scolaire',
        'disability' => 'Certificat d\'Invalidité',
        'death' => 'Certificat de Décès',
        'birth' => 'Certificat de Naissance',
        'vaccination' => 'Certificat de Vaccination',
        'general' => 'Certificat Général',
        'driving' => 'Certificat Médical Permis de Conduire',
        'travel' => 'Certificat de Voyage',
    ],

    // Document Types
    'document_type' => [
        'prescription' => 'Ordonnance',
        'certificate' => 'Certificat Médical',
        'invoice' => 'Facture',
        'lab_results' => 'Résultats de Laboratoire',
        'imaging' => 'Résultats d\'Imagerie',
        'report' => 'Rapport Médical',
        'consent' => 'Formulaire de Consentement',
        'other' => 'Autre',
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
        'unknown' => 'Inconnu',
    ],

    // Relationship Types (Family Members)
    'relationship' => [
        'spouse' => 'Conjoint(e)',
        'partner' => 'Partenaire',
        'child' => 'Enfant',
        'parent' => 'Parent',
        'sibling' => 'Frère/Sœur',
        'grandparent' => 'Grand-Parent',
        'grandchild' => 'Petit-Enfant',
        'other' => 'Autre',
    ],

    // Consultation Types
    'consultation_type' => [
        'initial' => 'Consultation Initiale',
        'follow_up' => 'Suivi',
        'urgent' => 'Urgence',
        'preventive' => 'Soins Préventifs',
        'vaccination' => 'Vaccination',
        'annual_checkup' => 'Bilan Annuel',
        'specialist' => 'Consultation Spécialisée',
    ],

    // User Roles
    'role' => [
        'admin' => 'Administrateur',
        'doctor' => 'Médecin',
        'secretary' => 'Secrétaire',
        'patient' => 'Patient',
    ],

    // Consent Types
    'consent_type' => [
        'treatment' => 'Consentement au Traitement',
        'data_processing' => 'Consentement Traitement des Données',
        'marketing' => 'Communications Marketing',
        'research' => 'Participation à la Recherche',
        'photo' => 'Consentement Photo/Vidéo',
    ],

    // Notification Channels
    'notification_channel' => [
        'email' => 'Email',
        'sms' => 'SMS',
        'push' => 'Notification Push',
        'in_app' => 'Notification In-App',
    ],

    // Frequency (Recurring Items)
    'frequency' => [
        'daily' => 'Quotidien',
        'weekly' => 'Hebdomadaire',
        'biweekly' => 'Bimensuel',
        'monthly' => 'Mensuel',
        'quarterly' => 'Trimestriel',
        'yearly' => 'Annuel',
    ],

    // Priority Levels
    'priority' => [
        'low' => 'Faible',
        'normal' => 'Normal',
        'high' => 'Élevé',
        'urgent' => 'Urgent',
    ],

    // Access Log Actions
    'access_action' => [
        'view' => 'Consulté',
        'create' => 'Créé',
        'update' => 'Mis à Jour',
        'delete' => 'Supprimé',
        'download' => 'Téléchargé',
        'export' => 'Exporté',
        'print' => 'Imprimé',
    ],

    // Hospitalization Status
    'hospitalization_status' => [
        'admitted' => 'Admis',
        'in_care' => 'En Soins',
        'discharge_pending' => 'Sortie en Attente',
        'discharged' => 'Sorti',
        'transferred' => 'Transféré',
    ],

    // Admission Type
    'admission_type' => [
        'emergency' => 'Urgence',
        'scheduled' => 'Programmée',
        'transfer' => 'Transfert',
        'observation' => 'Observation',
    ],

    // Discharge Type
    'discharge_type' => [
        'normal' => 'Normale',
        'ama' => 'Contre Avis Médical',
        'transferred' => 'Transféré',
        'deceased' => 'Décédé',
    ],

    // Room Status
    'room_status' => [
        'available' => 'Disponible',
        'occupied' => 'Occupée',
        'cleaning' => 'Nettoyage',
        'maintenance' => 'Maintenance',
        'out_of_service' => 'Hors Service',
    ],

    // Room Type
    'room_type' => [
        'single' => 'Chambre Individuelle',
        'double' => 'Chambre Double',
        'triple' => 'Chambre Triple',
        'ward' => 'Salle Commune',
        'icu' => 'Soins Intensifs',
        'isolation' => 'Chambre d\'Isolement',
        'maternity' => 'Maternité',
        'pediatric' => 'Pédiatrie',
    ],
];
