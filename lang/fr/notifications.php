<?php

return [
    // Toast notifications (in-app)
    'toast' => [
        'success' => 'Succès !',
        'error' => 'Erreur !',
        'warning' => 'Attention !',
        'info' => 'Information',
    ],

    // Appointment notifications
    'appointment' => [
        'upcoming' => 'Vous avez un rendez-vous avec Dr :doctor dans :time',
        'confirmed' => 'Votre rendez-vous a été confirmé pour le :date à :time',
        'cancelled' => 'Votre rendez-vous du :date a été annulé',
        'rescheduled' => 'Votre rendez-vous a été reporté au :date à :time',
        'reminder_24h' => 'Rappel : Vous avez un rendez-vous demain à :time',
        'reminder_1h' => 'Rappel : Votre rendez-vous commence dans 1 heure',
        'completed' => 'Votre rendez-vous a été marqué comme terminé',
        'doctor_running_late' => 'Dr :doctor a :minutes minutes de retard',
        'new_appointment_request' => 'Nouvelle demande de rendez-vous de :patient',
    ],

    // Waiting room notifications
    'waiting_room' => [
        'checked_in' => 'Vous êtes enregistré. Position actuelle dans la file : :position',
        'position_update' => 'Mise à jour de la file : Vous êtes maintenant le numéro :position',
        'called' => 'Veuillez vous rendre à la salle :room. Le médecin va vous recevoir.',
        'almost_ready' => 'C\'est presque votre tour ! Le médecin sera bientôt avec vous.',
    ],

    // Medical record notifications
    'medical_record' => [
        'new_entry' => 'Nouvelle entrée ajoutée au dossier médical',
        'updated' => 'Votre dossier médical a été mis à jour',
        'locked' => 'Le dossier médical a été verrouillé',
    ],

    // Prescription notifications
    'prescription' => [
        'new' => 'Nouvelle ordonnance disponible : :medication',
        'ready' => 'Votre ordonnance est prête pour le retrait',
        'expiring_soon' => 'Votre ordonnance pour :medication expire dans :days jours',
        'expired' => 'Votre ordonnance pour :medication a expiré',
        'refill_approved' => 'Votre renouvellement d\'ordonnance a été approuvé',
        'refill_denied' => 'Votre demande de renouvellement d\'ordonnance a été refusée',
    ],

    // Document notifications
    'document' => [
        'new' => 'Nouveau document téléchargé : :document',
        'shared' => ':user a partagé un document avec vous',
        'viewed' => 'Votre document ":document" a été consulté par :user',
        'downloaded' => ':user a téléchargé votre document',
        'expiring' => 'Le document ":document" expire dans :days jours',
    ],

    // Invoice notifications
    'invoice' => [
        'new' => 'Nouvelle facture n°:number disponible',
        'payment_received' => 'Paiement reçu pour la facture n°:number',
        'overdue' => 'La facture n°:number est maintenant en retard',
        'payment_reminder' => 'Rappel de paiement : Facture n°:number échue dans :days jours',
        'refund_processed' => 'Remboursement traité pour la facture n°:number',
    ],

    // Test results notifications
    'test_results' => [
        'available' => 'Vos résultats d\'analyses sont maintenant disponibles',
        'abnormal' => 'Important : Résultats d\'analyses anormaux détectés. Veuillez contacter votre médecin.',
        'reviewed' => 'Vos résultats d\'analyses ont été examinés par Dr :doctor',
    ],

    // Message notifications
    'message' => [
        'new' => 'Nouveau message de :sender',
        'unread' => 'Vous avez :count message(s) non lu(s)',
        'reply' => ':sender a répondu à votre message',
    ],

    // Video conference notifications
    'video_conference' => [
        'starting_soon' => 'Votre consultation vidéo commence dans :minutes minutes',
        'started' => 'Votre consultation vidéo a commencé',
        'participant_joined' => ':user a rejoint l\'appel vidéo',
        'participant_left' => ':user a quitté l\'appel vidéo',
        'ended' => 'La consultation vidéo est terminée',
        'missed' => 'Vous avez manqué votre consultation vidéo programmée',
    ],

    // Account notifications
    'account' => [
        'login_success' => 'Bon retour !',
        'login_failed' => 'Échec de connexion. Veuillez vérifier vos identifiants.',
        'password_changed' => 'Votre mot de passe a été changé avec succès',
        'email_verified' => 'Votre adresse e-mail a été vérifiée',
        'profile_updated' => 'Votre profil a été mis à jour',
        'two_factor_enabled' => 'Authentification à deux facteurs activée',
        'two_factor_disabled' => 'Authentification à deux facteurs désactivée',
        'unusual_activity' => 'Activité inhabituelle détectée sur votre compte',
        'new_device' => 'Nouvelle connexion détectée : :device depuis :location',
    ],

    // System notifications
    'system' => [
        'maintenance' => 'Maintenance système programmée pour le :date',
        'update_available' => 'Une nouvelle mise à jour est disponible',
        'backup_complete' => 'Sauvegarde système terminée avec succès',
        'service_restored' => 'Le service a été rétabli',
        'feature_announcement' => 'Nouvelle fonctionnalité : :feature',
    ],

    // GDPR notifications
    'gdpr' => [
        'export_ready' => 'Votre export de données est prêt à être téléchargé',
        'export_failed' => 'L\'export de données a échoué. Veuillez réessayer.',
        'deletion_request' => 'Demande de suppression de compte reçue',
        'deletion_complete' => 'Votre compte a été définitivement supprimé',
        'consent_updated' => 'Vos préférences de confidentialité ont été mises à jour',
    ],

    // Family member notifications
    'family' => [
        'member_added' => ':name a été ajouté comme membre de la famille',
        'member_removed' => ':name a été retiré de vos membres de famille',
        'appointment_scheduled' => 'Rendez-vous programmé pour :name le :date',
    ],

    // Insurance notifications
    'insurance' => [
        'claim_submitted' => 'Demande de remboursement soumise pour la facture n°:number',
        'claim_approved' => 'Demande de remboursement approuvée',
        'claim_denied' => 'Demande de remboursement refusée. Raison : :reason',
        'coverage_expiring' => 'Votre couverture d\'assurance expire le :date',
    ],

    // Reminder notifications
    'reminder' => [
        'annual_checkup' => 'C\'est l\'heure de votre bilan annuel !',
        'vaccination_due' => 'Vaccination due : :vaccine',
        'medication_refill' => 'Il est temps de renouveler votre médicament : :medication',
        'follow_up_appointment' => 'Rendez-vous de suivi recommandé',
        'lab_work_due' => 'Analyses à faire : :test',
    ],

    // Emergency notifications
    'emergency' => [
        'appointment_urgent' => 'URGENT : Rendez-vous immédiat requis',
        'test_critical' => 'CRITIQUE : Résultats d\'analyses anormaux nécessitant une attention immédiate',
        'medication_recall' => 'RAPPEL : Votre médicament :medication a été rappelé',
        'contact_immediately' => 'Veuillez contacter votre médecin immédiatement',
    ],

    // Broadcast notifications
    'broadcast' => [
        'office_closed' => 'Cabinet fermé : :reason',
        'holiday_hours' => 'Horaires de vacances : :hours',
        'doctor_unavailable' => 'Dr :doctor sera indisponible :dates',
        'new_services' => 'Nouveaux services disponibles : :services',
        'policy_update' => 'Mise à jour importante de la politique',
    ],

    // Payment notifications
    'payment' => [
        'pending' => 'Paiement en attente pour la facture n°:number',
        'processing' => 'Traitement du paiement pour la facture n°:number',
        'successful' => 'Paiement réussi !',
        'failed' => 'Échec du paiement. Veuillez réessayer.',
        'refund_initiated' => 'Remboursement initié',
        'refund_complete' => 'Remboursement terminé',
    ],

    // Consent notifications
    'consent' => [
        'requested' => 'Consentement requis : :type',
        'granted' => 'Consentement accordé pour :type',
        'withdrawn' => 'Consentement retiré pour :type',
        'expiring' => 'Votre consentement pour :type expire dans :days jours',
    ],

    // Notification actions
    'actions' => [
        'view' => 'Voir',
        'dismiss' => 'Ignorer',
        'mark_read' => 'Marquer comme lu',
        'mark_unread' => 'Marquer comme non lu',
        'delete' => 'Supprimer',
        'archive' => 'Archiver',
        'reply' => 'Répondre',
        'download' => 'Télécharger',
        'schedule' => 'Planifier',
        'confirm' => 'Confirmer',
        'cancel' => 'Annuler',
    ],

    // Notification preferences
    'preferences' => [
        'enabled' => 'Notifications activées',
        'disabled' => 'Notifications désactivées',
        'email_enabled' => 'Notifications par e-mail activées',
        'sms_enabled' => 'Notifications SMS activées',
        'push_enabled' => 'Notifications push activées',
    ],
];
