<?php

return [
    // Generic success messages
    'success' => [
        'created' => ':item créé avec succès',
        'updated' => ':item mis à jour avec succès',
        'deleted' => ':item supprimé avec succès',
        'saved' => 'Modifications enregistrées avec succès',
        'restored' => ':item restauré avec succès',
        'imported' => 'Données importées avec succès',
        'exported' => 'Données exportées avec succès',
        'sent' => ':item envoyé avec succès',
        'uploaded' => 'Fichier téléchargé avec succès',
        'downloaded' => 'Fichier téléchargé avec succès',
        'copied' => ':item copié avec succès',

        // Specific success messages
        'appointment_created' => 'Rendez-vous créé avec succès',
        'appointment_updated' => 'Rendez-vous mis à jour avec succès',
        'appointment_deleted' => 'Rendez-vous supprimé avec succès',
        'appointment_confirmed' => 'Rendez-vous confirmé avec succès',
        'appointment_cancelled' => 'Rendez-vous annulé avec succès',
        'appointment_completed' => 'Rendez-vous marqué comme terminé',
        'appointment_rescheduled' => 'Rendez-vous reporté avec succès',

        'patient_created' => 'Patient enregistré avec succès',
        'patient_updated' => 'Informations du patient mises à jour avec succès',
        'patient_deleted' => 'Patient supprimé avec succès',
        'patient_restored' => 'Dossier patient restauré avec succès',

        'doctor_created' => 'Médecin ajouté avec succès',
        'doctor_updated' => 'Informations du médecin mises à jour avec succès',
        'doctor_deleted' => 'Médecin supprimé avec succès',
        'doctor_activated' => 'Compte médecin activé',
        'doctor_deactivated' => 'Compte médecin désactivé',

        'medical_record_created' => 'Dossier médical créé avec succès',
        'medical_record_updated' => 'Dossier médical mis à jour avec succès',
        'medical_record_deleted' => 'Dossier médical supprimé avec succès',
        'medical_record_locked' => 'Dossier médical verrouillé avec succès',

        'prescription_created' => 'Ordonnance créée avec succès',
        'prescription_updated' => 'Ordonnance mise à jour avec succès',
        'prescription_deleted' => 'Ordonnance supprimée avec succès',
        'prescription_cancelled' => 'Ordonnance annulée',
        'prescription_renewed' => 'Ordonnance renouvelée avec succès',

        'certificate_created' => 'Certificat médical créé avec succès',
        'certificate_updated' => 'Certificat médical mis à jour avec succès',
        'certificate_deleted' => 'Certificat médical supprimé avec succès',
        'certificate_generated' => 'Certificat médical généré avec succès',

        'invoice_created' => 'Facture créée avec succès',
        'invoice_updated' => 'Facture mise à jour avec succès',
        'invoice_deleted' => 'Facture supprimée avec succès',
        'invoice_sent' => 'Facture envoyée au patient avec succès',
        'invoice_paid' => 'Paiement enregistré avec succès',
        'invoice_cancelled' => 'Facture annulée avec succès',

        'payment_recorded' => 'Paiement enregistré avec succès',
        'payment_refunded' => 'Paiement remboursé avec succès',

        'document_uploaded' => 'Document téléchargé avec succès',
        'document_deleted' => 'Document supprimé avec succès',
        'document_shared' => 'Document partagé avec le patient',

        'settings_updated' => 'Paramètres mis à jour avec succès',
        'profile_updated' => 'Profil mis à jour avec succès',
        'password_changed' => 'Mot de passe modifié avec succès',
        'email_verified' => 'Email vérifié avec succès',
        'photo_updated' => 'Photo mise à jour avec succès',

        'time_slot_created' => 'Créneau horaire créé avec succès',
        'time_slot_updated' => 'Créneau horaire mis à jour avec succès',
        'time_slot_deleted' => 'Créneau horaire supprimé avec succès',

        'inventory_item_added' => 'Article d\'inventaire ajouté avec succès',
        'inventory_item_updated' => 'Article d\'inventaire mis à jour avec succès',
        'inventory_item_deleted' => 'Article d\'inventaire supprimé avec succès',

        'message_sent' => 'Message envoyé avec succès',
        'message_deleted' => 'Message supprimé avec succès',

        'video_conference_scheduled' => 'Visioconférence programmée avec succès',
        'video_conference_started' => 'Visioconférence démarrée',
        'video_conference_ended' => 'Visioconférence terminée',
        'video_conference_cancelled' => 'Visioconférence annulée',

        'consent_recorded' => 'Consentement enregistré avec succès',
        'consent_withdrawn' => 'Consentement retiré avec succès',

        'family_member_added' => 'Membre de la famille ajouté avec succès',
        'family_member_updated' => 'Membre de la famille mis à jour avec succès',
        'family_member_removed' => 'Membre de la famille supprimé avec succès',

        'waiting_room_checked_in' => 'Patient enregistré avec succès',
        'waiting_room_called' => 'Patient appelé avec succès',

        'data_exported' => 'Données exportées avec succès',
        'data_imported' => 'Données importées avec succès',

        'notification_sent' => 'Notification envoyée avec succès',
        'email_sent' => 'Email envoyé avec succès',
        'sms_sent' => 'SMS envoyé avec succès',

        'two_factor_enabled' => 'Authentification à deux facteurs activée avec succès',
        'two_factor_disabled' => 'Authentification à deux facteurs désactivée avec succès',
        'recovery_codes_regenerated' => 'Codes de récupération régénérés avec succès',
    ],

    // Generic error messages
    'error' => [
        'generic' => 'Une erreur est survenue. Veuillez réessayer.',
        'unauthorized' => 'Vous n\'êtes pas autorisé à effectuer cette action.',
        'forbidden' => 'Accès interdit.',
        'not_found' => 'La ressource demandée n\'a pas été trouvée.',
        'validation' => 'Veuillez vérifier les erreurs dans le formulaire.',
        'server_error' => 'Une erreur serveur est survenue. Veuillez contacter le support.',
        'database_error' => 'Une erreur de base de données est survenue. Veuillez réessayer.',
        'file_upload_error' => 'Le téléchargement du fichier a échoué. Veuillez réessayer.',
        'file_too_large' => 'La taille du fichier dépasse la taille maximale autorisée.',
        'invalid_file_type' => 'Type de fichier invalide. Veuillez télécharger un fichier valide.',

        // Specific error messages
        'appointment_conflict' => 'Ce créneau horaire est déjà réservé.',
        'appointment_past' => 'Impossible de réserver des rendez-vous dans le passé.',
        'appointment_not_found' => 'Rendez-vous non trouvé.',
        'appointment_already_confirmed' => 'Ce rendez-vous est déjà confirmé.',
        'appointment_already_cancelled' => 'Ce rendez-vous est déjà annulé.',
        'appointment_cannot_cancel' => 'Impossible d\'annuler ce rendez-vous.',

        'patient_not_found' => 'Patient non trouvé.',
        'patient_already_exists' => 'Un patient avec cet email existe déjà.',
        'patient_has_appointments' => 'Impossible de supprimer un patient ayant des rendez-vous existants.',

        'doctor_not_found' => 'Médecin non trouvé.',
        'doctor_already_exists' => 'Un médecin avec cet email existe déjà.',
        'doctor_has_appointments' => 'Impossible de supprimer un médecin ayant des rendez-vous programmés.',

        'medical_record_not_found' => 'Dossier médical non trouvé.',
        'medical_record_locked' => 'Ce dossier médical est verrouillé et ne peut pas être modifié.',

        'prescription_not_found' => 'Ordonnance non trouvée.',
        'prescription_expired' => 'Cette ordonnance a expiré.',
        'prescription_already_dispensed' => 'Cette ordonnance a déjà été délivrée.',

        'certificate_not_found' => 'Certificat médical non trouvé.',

        'invoice_not_found' => 'Facture non trouvée.',
        'invoice_already_paid' => 'Cette facture est déjà payée.',
        'invoice_cannot_delete' => 'Impossible de supprimer une facture payée.',
        'payment_failed' => 'Le traitement du paiement a échoué. Veuillez réessayer.',

        'document_not_found' => 'Document non trouvé.',
        'document_access_denied' => 'Vous n\'avez pas accès à ce document.',

        'time_slot_not_available' => 'Ce créneau horaire n\'est pas disponible.',
        'time_slot_conflict' => 'Ce créneau horaire entre en conflit avec un créneau existant.',

        'inventory_item_not_found' => 'Article d\'inventaire non trouvé.',
        'inventory_insufficient_stock' => 'Stock insuffisant disponible.',

        'message_not_found' => 'Message non trouvé.',
        'recipient_not_found' => 'Destinataire non trouvé.',

        'video_conference_not_found' => 'Visioconférence non trouvée.',
        'video_conference_already_started' => 'Cette visioconférence a déjà commencé.',
        'video_conference_already_ended' => 'Cette visioconférence est déjà terminée.',

        'family_member_not_found' => 'Membre de la famille non trouvé.',

        'invalid_credentials' => 'Identifiants invalides fournis.',
        'account_locked' => 'Votre compte a été verrouillé. Veuillez contacter le support.',
        'account_inactive' => 'Votre compte est inactif. Veuillez contacter le support.',
        'email_not_verified' => 'Veuillez vérifier votre adresse email.',

        'two_factor_invalid_code' => 'Code d\'authentification à deux facteurs invalide.',
        'two_factor_already_enabled' => 'L\'authentification à deux facteurs est déjà activée.',
        'two_factor_not_enabled' => 'L\'authentification à deux facteurs n\'est pas activée.',

        'rate_limit_exceeded' => 'Trop de requêtes. Veuillez ralentir.',
        'session_expired' => 'Votre session a expiré. Veuillez vous reconnecter.',

        'export_failed' => 'L\'exportation des données a échoué. Veuillez réessayer.',
        'import_failed' => 'L\'importation des données a échoué. Veuillez vérifier votre fichier.',

        'gdpr_export_failed' => 'Échec de l\'exportation des données RGPD.',
        'gdpr_deletion_failed' => 'Échec du traitement de la demande de suppression.',

        // Hospitalization messages
        'hospitalization_created' => 'Hospitalisation créée avec succès',
        'hospitalization_updated' => 'Hospitalisation mise à jour avec succès',
        'hospitalization_deleted' => 'Hospitalisation supprimée avec succès',
        'hospitalization_not_found' => 'Hospitalisation non trouvée',
        'hospitalization_discharged' => 'Patient sorti avec succès. Facture générée.',
        'hospitalization_cannot_delete_discharged' => 'Impossible de supprimer une hospitalisation terminée',

        'room_status_updated' => 'Statut de la chambre mis à jour',
        'room_cannot_mark_occupied' => 'Impossible de marquer comme occupée sans hospitalisation',

        // Feature/Module access messages
        'feature_not_enabled' => 'Fonctionnalité non activée',
        'module_not_enabled_facility' => 'Le module ":feature" n\'est pas activé pour cet établissement. Contactez l\'administrateur pour l\'activer dans les paramètres de l\'application.',
        'module_clinic_only' => 'Le module ":feature" est uniquement disponible pour les cliniques. Votre établissement est configuré comme Cabinet Privé.',

        // Privacy & GDPR messages
        'consent_updated' => 'Consentement mis à jour avec succès',
        'data_export_requested' => 'Export de données demandé. Vous recevrez un email avec le lien de téléchargement sous 24 heures.',
        'account_deleted_success' => 'Compte supprimé avec succès. Toutes vos données ont été supprimées.',
        'patient_not_found_for_user' => 'Patient non trouvé',
    ],

    // Confirm messages
    'confirm' => [
        'delete' => 'Êtes-vous sûr de vouloir supprimer ce :item ?',
        'delete_permanent' => 'Cette action est irréversible. Êtes-vous sûr ?',
        'cancel' => 'Êtes-vous sûr de vouloir annuler ?',
        'restore' => 'Êtes-vous sûr de vouloir restaurer ce :item ?',
        'archive' => 'Êtes-vous sûr de vouloir archiver ce :item ?',

        'delete_appointment' => 'Êtes-vous sûr de vouloir supprimer ce rendez-vous ?',
        'cancel_appointment' => 'Êtes-vous sûr de vouloir annuler ce rendez-vous ?',
        'delete_patient' => 'Êtes-vous sûr de vouloir supprimer ce patient ? Cette action est irréversible.',
        'delete_doctor' => 'Êtes-vous sûr de vouloir retirer ce médecin ?',
        'delete_medical_record' => 'Êtes-vous sûr de vouloir supprimer ce dossier médical ?',
        'delete_prescription' => 'Êtes-vous sûr de vouloir supprimer cette ordonnance ?',
        'cancel_prescription' => 'Êtes-vous sûr de vouloir annuler cette ordonnance ?',
        'delete_certificate' => 'Êtes-vous sûr de vouloir supprimer ce certificat ?',
        'delete_invoice' => 'Êtes-vous sûr de vouloir supprimer cette facture ?',
        'cancel_invoice' => 'Êtes-vous sûr de vouloir annuler cette facture ?',
        'delete_document' => 'Êtes-vous sûr de vouloir supprimer ce document ?',
        'delete_time_slot' => 'Êtes-vous sûr de vouloir supprimer ce créneau horaire ?',
        'delete_family_member' => 'Êtes-vous sûr de vouloir retirer ce membre de la famille ?',
        'cancel_video_conference' => 'Êtes-vous sûr de vouloir annuler cette visioconférence ?',

        'lock_medical_record' => 'Le verrouillage d\'un dossier médical empêche toute modification ultérieure. Continuer ?',
        'deactivate_doctor' => 'Êtes-vous sûr de vouloir désactiver ce compte médecin ?',
        'withdraw_consent' => 'Êtes-vous sûr de vouloir retirer ce consentement ?',

        'logout' => 'Êtes-vous sûr de vouloir vous déconnecter ?',
        'delete_account' => 'Êtes-vous sûr de vouloir supprimer définitivement votre compte ? Cette action est irréversible.',
        'disable_two_factor' => 'Êtes-vous sûr de vouloir désactiver l\'authentification à deux facteurs ?',
    ],

    // Warning messages
    'warning' => [
        'unsaved_changes' => 'Vous avez des modifications non enregistrées. Êtes-vous sûr de vouloir quitter ?',
        'low_stock' => 'Attention : Niveaux de stock faibles détectés.',
        'expired_items' => 'Attention : Certains articles ont expiré.',
        'overdue_invoices' => 'Attention : Vous avez des factures en retard.',
        'missing_information' => 'Certaines informations requises sont manquantes.',
        'appointment_approaching' => 'Vous avez un rendez-vous dans :minutes minutes.',
        'prescription_expiring' => 'Cette ordonnance expirera bientôt.',
        'certificate_expiring' => 'Ce certificat expirera bientôt.',
        'incomplete_profile' => 'Votre profil est incomplet. Veuillez mettre à jour vos informations.',
    ],

    // Info messages
    'info' => [
        'no_data' => 'Aucune donnée disponible.',
        'loading' => 'Chargement...',
        'processing' => 'Traitement en cours...',
        'please_wait' => 'Veuillez patienter...',
        'search_no_results' => 'Aucun résultat trouvé pour votre recherche.',
        'filter_no_results' => 'Aucun résultat ne correspond à vos filtres.',
        'empty_list' => 'La liste est vide.',
        'coming_soon' => 'Cette fonctionnalité sera bientôt disponible.',
        'maintenance_mode' => 'Le système est actuellement en maintenance.',
        'offline_mode' => 'Vous êtes actuellement hors ligne. Certaines fonctionnalités peuvent ne pas être disponibles.',
    ],
];
