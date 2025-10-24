<?php

return [
    // Common email elements
    'greeting' => 'Bonjour :name,',
    'greeting_default' => 'Bonjour,',
    'regards' => 'Cordialement,',
    'signature' => 'L\'équipe :app',
    'footer' => 'Si vous avez des questions, n\'hésitez pas à nous contacter.',
    'copyright' => '© :year :app. Tous droits réservés.',
    'trouble_clicking' => 'Si vous rencontrez des difficultés à cliquer sur le bouton ":action", copiez et collez l\'URL ci-dessous dans votre navigateur web :',

    // Action buttons
    'action' => [
        'view_appointment' => 'Voir le rendez-vous',
        'confirm_appointment' => 'Confirmer le rendez-vous',
        'cancel_appointment' => 'Annuler le rendez-vous',
        'reschedule_appointment' => 'Reporter le rendez-vous',
        'download_document' => 'Télécharger le document',
        'download_invoice' => 'Télécharger la facture',
        'download_prescription' => 'Télécharger l\'ordonnance',
        'view_document' => 'Voir le document',
        'view_invoice' => 'Voir la facture',
        'view_results' => 'Voir les résultats',
        'access_dashboard' => 'Accéder au tableau de bord',
        'manage_account' => 'Gérer le compte',
        'reset_password' => 'Réinitialiser le mot de passe',
        'verify_email' => 'Vérifier l\'adresse e-mail',
        'view_notification' => 'Voir la notification',
    ],

    // Appointment emails
    'appointment' => [
        'confirmation' => [
            'subject' => 'Confirmation de rendez-vous - :date à :time',
            'title' => 'Votre rendez-vous est confirmé',
            'intro' => 'Merci d\'avoir pris rendez-vous avec nous.',
            'details' => 'Détails du rendez-vous :',
            'date' => 'Date',
            'time' => 'Heure',
            'doctor' => 'Médecin',
            'type' => 'Type',
            'location' => 'Lieu',
            'duration' => 'Durée',
            'notes' => 'Notes',
            'what_to_bring' => 'Documents à apporter :',
            'items_to_bring' => [
                'Carte d\'assurance maladie',
                'Pièce d\'identité avec photo',
                'Liste des médicaments actuels',
                'Dossiers médicaux antérieurs (le cas échéant)',
            ],
            'reminder' => 'Veuillez arriver 10 minutes en avance pour l\'enregistrement.',
            'cancellation_policy' => 'Veuillez nous prévenir au moins 24 heures à l\'avance si vous devez annuler ou reporter votre rendez-vous.',
        ],

        'reminder' => [
            'subject' => 'Rappel de rendez-vous - Demain à :time',
            'subject_today' => 'Rappel de rendez-vous - Aujourd\'hui à :time',
            'title' => 'Rappel de rendez-vous',
            'intro' => 'Ceci est un rappel amical concernant votre prochain rendez-vous.',
            'tomorrow' => 'Votre rendez-vous est prévu pour demain à :time.',
            'today' => 'Votre rendez-vous est prévu pour aujourd\'hui à :time.',
            'prepare' => 'N\'oubliez pas d\'apporter votre carte d\'assurance et votre pièce d\'identité.',
        ],

        'cancellation' => [
            'subject' => 'Rendez-vous annulé - :date à :time',
            'title' => 'Rendez-vous annulé',
            'intro' => 'Votre rendez-vous a été annulé.',
            'reason' => 'Raison de l\'annulation :',
            'rebook' => 'Souhaitez-vous prendre un nouveau rendez-vous ?',
            'contact' => 'Si vous n\'avez pas demandé cette annulation, veuillez nous contacter immédiatement.',
        ],

        'rescheduled' => [
            'subject' => 'Rendez-vous reporté - Nouvelle date : :date à :time',
            'title' => 'Rendez-vous reporté',
            'intro' => 'Votre rendez-vous a été reporté.',
            'old_date' => 'Date précédente :',
            'new_date' => 'Nouvelle date :',
            'confirm' => 'Veuillez confirmer cette nouvelle date de rendez-vous.',
        ],

        'cancelled_by_doctor' => [
            'subject' => 'Avis d\'annulation de rendez-vous',
            'title' => 'Rendez-vous annulé par le médecin',
            'intro' => 'Malheureusement, votre rendez-vous programmé a été annulé par le médecin.',
            'apology' => 'Nous nous excusons sincèrement pour tout désagrément que cela pourrait causer.',
            'reschedule_offer' => 'Nous serions heureux de vous aider à reprendre rendez-vous dès que possible.',
        ],
    ],

    // Invoice emails
    'invoice' => [
        'ready' => [
            'subject' => 'Facture n°:number - Paiement dû',
            'title' => 'Votre facture est disponible',
            'intro' => 'Votre facture pour le rendez-vous du :date est maintenant disponible.',
            'invoice_number' => 'Numéro de facture :',
            'amount_due' => 'Montant dû :',
            'due_date' => 'Date d\'échéance :',
            'payment_methods' => 'Modes de paiement :',
            'late_payment' => 'Les retards de paiement peuvent entraîner des frais supplémentaires.',
        ],

        'payment_received' => [
            'subject' => 'Paiement reçu - Facture n°:number',
            'title' => 'Paiement reçu',
            'intro' => 'Merci ! Nous avons bien reçu votre paiement.',
            'payment_amount' => 'Montant du paiement :',
            'payment_date' => 'Date de paiement :',
            'payment_method' => 'Mode de paiement :',
            'receipt' => 'Reçu :',
            'balance' => 'Solde restant :',
        ],

        'overdue' => [
            'subject' => 'Rappel de facture impayée - Facture n°:number',
            'title' => 'Paiement en retard',
            'intro' => 'Ceci est un rappel que la facture n°:number est maintenant en retard.',
            'original_due_date' => 'Date d\'échéance initiale :',
            'days_overdue' => 'Jours de retard :',
            'late_fee' => 'Frais de retard :',
            'total_amount' => 'Montant total dû :',
            'urgent' => 'Veuillez effectuer le paiement dès que possible pour éviter des frais supplémentaires.',
        ],
    ],

    // Document emails
    'document' => [
        'uploaded' => [
            'subject' => 'Nouveau document disponible',
            'title' => 'Nouveau document téléchargé',
            'intro' => 'Un nouveau document a été ajouté à votre compte.',
            'document_name' => 'Nom du document :',
            'document_type' => 'Type de document :',
            'uploaded_by' => 'Téléchargé par :',
            'uploaded_date' => 'Date de téléchargement :',
            'secure_access' => 'Ce document est stocké de manière sécurisée et accessible uniquement par vous.',
        ],

        'shared' => [
            'subject' => 'Document partagé avec vous',
            'title' => 'Document partagé',
            'intro' => ':sender a partagé un document avec vous.',
            'expires' => 'Ce lien expire le :date.',
        ],
    ],

    // Prescription emails
    'prescription' => [
        'ready' => [
            'subject' => 'Votre ordonnance est prête',
            'title' => 'Ordonnance prête',
            'intro' => 'Votre ordonnance a été préparée et est prête pour le retrait ou la livraison.',
            'prescription_number' => 'Numéro d\'ordonnance :',
            'medication' => 'Médicament :',
            'dosage' => 'Posologie :',
            'quantity' => 'Quantité :',
            'refills' => 'Renouvellements :',
            'pickup_location' => 'Lieu de retrait :',
            'important_instructions' => 'Instructions importantes :',
            'expires' => 'Cette ordonnance expire le :date.',
        ],

        'refill_reminder' => [
            'subject' => 'Rappel de renouvellement d\'ordonnance',
            'title' => 'Il est temps de renouveler votre ordonnance',
            'intro' => 'Votre ordonnance pour :medication va bientôt expirer.',
            'current_supply' => 'Votre stock actuel devrait durer jusqu\'au :date environ.',
            'refills_remaining' => 'Renouvellements restants : :count',
            'contact_doctor' => 'Veuillez contacter votre médecin si vous avez besoin d\'une nouvelle ordonnance.',
        ],
    ],

    // Test results emails
    'test_results' => [
        'available' => [
            'subject' => 'Résultats d\'analyses disponibles',
            'title' => 'Vos résultats d\'analyses sont prêts',
            'intro' => 'Les résultats de vos analyses récentes sont maintenant disponibles.',
            'test_date' => 'Date de l\'analyse :',
            'test_type' => 'Type d\'analyse :',
            'reviewed_by' => 'Examiné par :',
            'follow_up' => 'Rendez-vous de suivi :',
            'urgent' => 'Veuillez prendre rendez-vous de suivi pour discuter de vos résultats.',
            'normal' => 'Vos résultats d\'analyses sont dans les normes.',
        ],
    ],

    // Welcome email
    'welcome' => [
        'subject' => 'Bienvenue sur :app',
        'title' => 'Bienvenue !',
        'intro' => 'Merci de vous être inscrit sur :app.',
        'getting_started' => 'Pour commencer :',
        'features' => [
            'Prenez rendez-vous en ligne 24h/24 et 7j/7',
            'Accédez à votre dossier médical',
            'Recevez des rappels de rendez-vous',
            'Consultez vos résultats d\'analyses et ordonnances',
            'Communiquez en toute sécurité avec vos professionnels de santé',
        ],
        'explore' => 'Explorez votre tableau de bord pour commencer.',
        'support' => 'Si vous avez besoin d\'aide, notre équipe de support est là pour vous aider.',
    ],

    // Account verification
    'verification' => [
        'subject' => 'Vérifiez votre adresse e-mail',
        'title' => 'Vérification de l\'e-mail requise',
        'intro' => 'Veuillez vérifier votre adresse e-mail pour finaliser votre inscription.',
        'expires' => 'Ce lien de vérification expire dans :minutes minutes.',
        'no_action' => 'Si vous n\'avez pas créé de compte, aucune action supplémentaire n\'est requise.',
    ],

    // Password reset
    'password_reset' => [
        'subject' => 'Réinitialisez votre mot de passe',
        'title' => 'Demande de réinitialisation de mot de passe',
        'intro' => 'Vous recevez cet e-mail car nous avons reçu une demande de réinitialisation de mot de passe pour votre compte.',
        'expires' => 'Ce lien de réinitialisation expire dans :minutes minutes.',
        'no_action' => 'Si vous n\'avez pas demandé de réinitialisation de mot de passe, aucune action supplémentaire n\'est requise.',
    ],

    // Two-factor authentication
    'two_factor' => [
        'subject' => 'Code d\'authentification à deux facteurs',
        'title' => 'Votre code de vérification',
        'intro' => 'Votre code d\'authentification à deux facteurs est :',
        'code' => 'Code : :code',
        'expires' => 'Ce code expire dans :minutes minutes.',
        'not_you' => 'Si vous n\'avez pas tenté de vous connecter, veuillez sécuriser votre compte immédiatement.',
    ],

    // Bulk notification
    'bulk_notification' => [
        'subject' => 'Notification importante de :app',
        'title' => 'Notification importante',
        'intro' => 'Nous avons un message important pour vous.',
    ],

    // Waiting room
    'waiting_room' => [
        'checked_in' => [
            'subject' => 'Enregistrement réussi',
            'title' => 'Enregistrement confirmé',
            'intro' => 'Vous avez été enregistré avec succès pour votre rendez-vous.',
            'queue_position' => 'Position actuelle dans la file :',
            'estimated_wait' => 'Temps d\'attente estimé :',
        ],

        'called' => [
            'subject' => 'Vous êtes appelé',
            'title' => 'Veuillez vous rendre en salle d\'examen',
            'intro' => 'Le médecin est prêt à vous recevoir maintenant.',
            'room_number' => 'Numéro de salle :',
        ],
    ],

    // GDPR
    'gdpr' => [
        'export_ready' => [
            'subject' => 'Votre export de données est prêt',
            'title' => 'Export de données terminé',
            'intro' => 'L\'export de données que vous avez demandé est prêt à être téléchargé.',
            'expires' => 'Ce lien de téléchargement expire dans :hours heures.',
            'contents' => 'L\'export contient toutes vos données personnelles stockées dans notre système.',
        ],

        'deletion_confirmation' => [
            'subject' => 'Confirmation de suppression de compte',
            'title' => 'Demande de suppression de compte',
            'intro' => 'Nous avons reçu votre demande de suppression de compte.',
            'warning' => 'Cette action est permanente et ne peut pas être annulée.',
            'confirm_by' => 'Veuillez confirmer avant le :date, sinon cette demande sera annulée.',
            'what_deleted' => 'Les données suivantes seront définitivement supprimées :',
        ],
    ],
];
