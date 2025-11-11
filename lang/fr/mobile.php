<?php

return [
    // Authentication
    'auth' => [
        'register_success' => 'Inscription réussie',
        'register_error' => 'Erreur lors de l\'inscription',
        'login_success' => 'Connexion réussie',
        'logout_success' => 'Déconnexion réussie',
        'invalid_credentials' => 'Les identifiants fournis sont incorrects.',
        'access_denied_patient_only' => 'Accès réservé aux patients uniquement',
        'token_refreshed' => 'Token rafraîchi avec succès',
    ],

    // Appointments
    'appointment' => [
        'created' => 'Rendez-vous créé avec succès',
        'cancelled' => 'Rendez-vous annulé avec succès',
        'slot_unavailable' => 'Ce créneau horaire n\'est pas disponible',
        'cannot_cancel' => 'Ce rendez-vous ne peut pas être annulé',
        'cancel_24h_required' => 'Les rendez-vous ne peuvent être annulés que 24h à l\'avance',
        'cancelled_by_patient' => 'Annulé par le patient',
    ],

    // Profile
    'profile' => [
        'updated' => 'Profil mis à jour avec succès',
        'password_incorrect' => 'Le mot de passe actuel est incorrect',
        'password_changed' => 'Mot de passe modifié avec succès',
        'preferences_updated' => 'Préférences mises à jour avec succès',
        'account_deleted' => 'Compte supprimé avec succès',
        'photo_updated' => 'Photo de profil mise à jour avec succès',
        'photo_deleted' => 'Photo de profil supprimée avec succès',
    ],

    // Documents
    'document' => [
        'file_not_found' => 'Fichier introuvable',
        'pdf_unavailable' => 'PDF non disponible',
    ],

    // Messages
    'message' => [
        'sent' => 'Message envoyé avec succès',
        'unauthorized' => 'Non autorisé',
        'marked_read' => 'Message marqué comme lu',
    ],

    // Family Members
    'family' => [
        'added' => 'Membre de la famille ajouté avec succès',
        'updated' => 'Membre de la famille mis à jour',
        'removed' => 'Membre de la famille supprimé',
    ],

    // Privacy & GDPR
    'privacy' => [
        'consent_updated' => 'Consentement mis à jour avec succès',
        'data_export_requested' => 'Export de données demandé. Vous recevrez un email avec le lien de téléchargement sous 24 heures.',
        'account_deleted' => 'Compte supprimé avec succès. Toutes vos données ont été supprimées.',

        // Privacy Policy
        'policy_title' => 'Politique de Confidentialité',
        'policy_content' => 'Nous prenons la protection de vos données personnelles très au sérieux. Conformément au RGPD, vos données sont collectées uniquement avec votre consentement et utilisées exclusivement pour la gestion de vos soins médicaux.

Vos droits:
- Droit d\'accès à vos données
- Droit de rectification
- Droit à l\'effacement (droit à l\'oubli)
- Droit à la portabilité de vos données
- Droit d\'opposition

Toutes vos données médicales sont chiffrées et stockées de manière sécurisée.',

        // Data Retention Policy
        'retention_title' => 'Politique de Conservation des Données',
        'retention_content' => 'Conformément aux obligations légales et réglementaires:

- Données médicales: conservées 20 ans après le dernier contact
- Données administratives: conservées 10 ans
- Documents médicaux: conservées selon obligations légales
- Données de facturation: conservées 10 ans (obligations fiscales)

Après ces délais, vos données sont supprimées définitivement de nos systèmes.',

        // Consent Types
        'consent_type' => [
            'data_processing' => 'Traitement des données personnelles',
            'medical_data' => 'Données médicales',
            'marketing' => 'Communications marketing',
            'third_party_sharing' => 'Partage avec tiers',
            'telemedicine' => 'Télémédecine',
        ],

        // Consent Descriptions
        'consent_description' => [
            'data_processing' => 'J\'autorise le traitement de mes données personnelles pour la gestion de mon dossier médical.',
            'medical_data' => 'J\'autorise la collecte et le traitement de mes données médicales.',
            'marketing' => 'J\'accepte de recevoir des communications marketing (newsletters, offres).',
            'third_party_sharing' => 'J\'autorise le partage de mes données avec des partenaires tiers (laboratoires, pharmacies).',
            'telemedicine' => 'J\'accepte l\'utilisation de la télémédecine (consultations vidéo).',
            'default' => 'Consentement pour :type',
        ],
    ],

    // Video Conferences
    'video' => [
        'not_found' => 'Visioconférence non trouvée',
        'not_available' => 'Cette visioconférence n\'est pas disponible',
    ],

    // Doctor (mobile app for doctors)
    'doctor' => [
        'not_associated' => 'Utilisateur non associé à un médecin',
        'invalid_date_format' => 'Format de date invalide',
    ],

    // Generic errors
    'error' => [
        'patient_not_found' => 'Patient non trouvé',
        'generic' => 'Une erreur est survenue. Veuillez réessayer.',
    ],
];
