<?php

return [
    // Privacy & GDPR Titles
    'title' => 'Confidentialité & RGPD',
    'subtitle' => 'Gérez vos données personnelles et vos consentements',

    // Consent Management
    'consents' => [
        'title' => 'Mes Consentements',
        'no_consents' => 'Aucun consentement à gérer',
        'given' => 'Accordé le',
        'withdrawn' => 'Retiré le',
        'update_success' => 'Consentement mis à jour avec succès',
        'granted' => 'Consentement accordé',
        'revoked' => 'Consentement retiré',

        // Consent Types
        'types' => [
            'data_processing' => 'Traitement des données personnelles',
            'medical_data' => 'Données médicales',
            'marketing' => 'Communications marketing',
            'third_party_sharing' => 'Partage avec tiers',
            'telemedicine' => 'Télémédecine',
        ],

        // Consent Descriptions
        'descriptions' => [
            'data_processing' => 'J\'autorise le traitement de mes données personnelles pour la gestion de mon dossier médical.',
            'medical_data' => 'J\'autorise la collecte et le traitement de mes données médicales.',
            'marketing' => 'J\'accepte de recevoir des communications marketing (newsletters, offres).',
            'third_party_sharing' => 'J\'autorise le partage de mes données avec des partenaires tiers (laboratoires, pharmacies).',
            'telemedicine' => 'J\'accepte l\'utilisation de la télémédecine (consultations vidéo).',
        ],
    ],

    // Data Rights (GDPR Articles)
    'rights' => [
        'title' => 'Mes Droits RGPD',
        'export' => [
            'title' => 'Exporter mes données',
            'description' => 'Recevoir une copie de toutes vos données (Article 15 RGPD)',
            'button' => 'Exporter mes données',
            'modal_title' => 'Exporter mes données',
            'modal_description' => 'Vous allez recevoir une archive contenant toutes vos données personnelles. Choisissez le format :',
            'format_json' => 'JSON',
            'format_pdf' => 'PDF',
            'format_zip' => 'ZIP (Complet)',
            'success_title' => 'Export en cours',
            'success_message' => 'Vos données sont en cours de préparation au format :format. Vous recevrez un email avec le lien de téléchargement sous 24h.',
            'error_message' => 'Impossible d\'exporter les données. Veuillez réessayer.',
        ],
        'delete' => [
            'title' => 'Supprimer mon compte',
            'description' => 'Suppression définitive de toutes vos données (Article 17 RGPD)',
            'button' => 'Supprimer mon compte',
            'confirm_title' => '⚠️ Supprimer mon compte',
            'confirm_message' => 'Cette action est IRRÉVERSIBLE. Toutes vos données seront définitivement supprimées :

• Informations personnelles
• Historique de rendez-vous
• Documents médicaux
• Messages et communications

Êtes-vous absolument sûr(e) de vouloir continuer ?',
            'final_confirm_title' => 'Confirmation finale',
            'final_confirm_message' => 'Tapez "SUPPRIMER" pour confirmer la suppression définitive de votre compte :',
            'confirmation_word' => 'SUPPRIMER',
            'canceled_title' => 'Annulé',
            'canceled_message' => 'Suppression annulée. Texte de confirmation incorrect.',
            'success_title' => 'Compte supprimé',
            'success_message' => 'Votre compte et toutes vos données ont été définitivement supprimés. Vous allez être déconnecté.',
            'error_message' => 'Impossible de supprimer le compte. Veuillez contacter l\'administration.',
        ],
    ],

    // Policies
    'policies' => [
        'title' => 'Politiques & Documents',
        'privacy_policy' => [
            'title' => 'Politique de confidentialité',
            'content' => 'Politique de Confidentialité

Nous prenons la protection de vos données personnelles très au sérieux. Conformément au RGPD, vos données sont collectées uniquement avec votre consentement et utilisées exclusivement pour la gestion de vos soins médicaux.

Vos droits:
- Droit d\'accès à vos données
- Droit de rectification
- Droit à l\'effacement (droit à l\'oubli)
- Droit à la portabilité de vos données
- Droit d\'opposition

Toutes vos données médicales sont chiffrées et stockées de manière sécurisée.',
        ],
        'data_retention' => [
            'title' => 'Politique de conservation des données',
            'content' => 'Politique de Conservation des Données

Conformément aux obligations légales et réglementaires:

- Données médicales: conservées 20 ans après le dernier contact
- Données administratives: conservées 10 ans
- Documents médicaux: conservées selon obligations légales
- Données de facturation: conservées 10 ans (obligations fiscales)

Après ces délais, vos données sont supprimées définitivement de nos systèmes.',
        ],
    ],

    // UI Elements
    'loading' => 'Chargement des paramètres...',
    'error_loading' => 'Impossible de charger les consentements',
    'error_policy' => 'Impossible de charger la politique',
    'cancel' => 'Annuler',
    'confirm' => 'Confirmer',

    // Footer Info
    'footer' => [
        'title' => 'Information RGPD',
        'text' => 'Conformément au RGPD (Règlement Général sur la Protection des Données), vous disposez d\'un droit d\'accès, de rectification, de suppression et de portabilité de vos données personnelles.',
    ],

    // Error Messages
    'errors' => [
        'patient_not_found' => 'Patient non trouvé',
        'consent_update_failed' => 'Impossible de mettre à jour le consentement',
        'export_failed' => 'Impossible d\'exporter les données',
        'deletion_failed' => 'Impossible de supprimer le compte',
    ],
];
