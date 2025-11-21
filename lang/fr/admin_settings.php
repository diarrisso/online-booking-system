<?php

return [
    // Page titles
    'title' => 'Parametres',
    'application_title' => "Parametres de l'Application",
    'subtitle' => 'Configuration du systeme',
    'application_subtitle' => 'Configuration globale du systeme',
    'complete_subtitle' => 'Configuration complete du systeme',

    // Tabs
    'tabs' => [
        'general' => 'General',
        'application' => 'Application',
        'appearance' => 'Apparence',
        'ai' => 'IA',
        'partners' => 'Partenaires',
    ],

    // Clinic information
    'clinic' => [
        'title' => 'Informations de la Clinique',
        'description' => 'Informations generales sur votre etablissement',
        'name' => 'Nom de la Clinique',
        'name_placeholder' => 'Centre Medical...',
        'email' => 'Email',
        'email_placeholder' => 'contact@clinic.com',
        'phone' => 'Telephone',
        'phone_placeholder' => '+33 1 23 45 67 89',
        'website' => 'Site Web',
        'website_placeholder' => 'https://www.clinic.com',
        'address' => 'Adresse',
        'address_placeholder' => '123 Rue de la Sante, 75001 Paris',
        'opening_hours' => "Horaires d'Ouverture",
        'opening_hours_placeholder' => "Lundi - Vendredi: 9h00 - 18h00\nSamedi: 9h00 - 13h00",
    ],

    // Appointments settings
    'appointments' => [
        'title' => 'Parametres des Rendez-vous',
        'description' => 'Configuration des creneaux et delais de reservation',
        'config_title' => 'Configuration des Rendez-vous',
        'duration' => 'Duree par defaut (minutes)',
        'booking_advance' => "Reservation a l'avance (jours)",
        'cancel_hours' => 'Annulation minimale (heures avant)',
        'reminder_hours' => 'Rappel (heures avant)',
        'max_per_day' => 'Max Rendez-vous par Jour',
        'unlimited' => 'Illimite',
    ],

    // Notifications
    'notifications' => [
        'title' => 'Notifications',
        'description' => 'Configuration des notifications',
        'email' => 'Notifications Email',
        'email_description' => 'Envoyer des notifications par email',
        'sms' => 'Notifications SMS',
        'sms_description' => 'Envoyer des notifications par SMS',
    ],

    // Facility type
    'facility' => [
        'title' => "Type d'Etablissement",
        'description' => 'Cabinet prive ou clinique complete',
        'config_description' => 'Configuration du type de facilite medicale',
        'type' => 'Type de Facilite',
        'name' => "Nom de l'Etablissement",
        'name_placeholder' => 'Cabinet Medical Dr. Smith',
        'clinic' => 'Clinique',
        'private_practice' => 'Cabinet Prive',
        'current_type' => 'Type actuel:',
        'clinic_features' => "Fonctionnalites cliniques activees (hospitalisations, salles d'operation, etc.)",
        'private_features' => 'Configuration pour cabinet prive (consultations, rendez-vous)',
        'change_type' => 'Changer de Type',
    ],

    // Localization
    'localization' => [
        'title' => 'Localisation & Devise',
        'description' => 'Parametres regionaux et monetaires',
        'country' => 'Pays',
        'currency' => 'Devise',
        'timezone' => 'Fuseau Horaire',
        'default_language' => 'Langue par Defaut',
        'enabled_languages' => 'Langues Activees',
        'select' => 'Selectionner',
    ],

    // VAT
    'vat' => [
        'title' => 'Configuration de la TVA',
        'description' => 'Taux de taxe sur la valeur ajoutee',
        'default_rate' => 'Taux de TVA par Defaut (%)',
        'note' => 'Vous pouvez configurer des taux de TVA specifiques par categorie de service dans la section Tarification.',
    ],

    // Clinic features
    'clinic_features' => [
        'title' => 'Fonctionnalites Clinique',
        'description' => 'Modules specifiques aux cliniques',
        'hospitalizations' => 'Hospitalisations',
        'hospitalizations_description' => 'Gestion des entrees et sorties de patients',
        'operating_rooms' => "Salles d'Operation",
        'operating_rooms_description' => 'Bloc operatoire et chirurgie',
        'delivery_rooms' => "Salles d'Accouchement",
        'delivery_rooms_description' => 'Maternite et accouchements',
        'emergency_rooms' => "Services d'Urgence",
        'emergency_rooms_description' => 'Urgences avec triage',
    ],

    // General options
    'options' => [
        'title' => 'Options Generales',
        'description' => 'Configuration des fonctionnalites',
        'features' => 'Fonctionnalites',
        'features_description' => 'Activer ou desactiver les modules',
        'german_insurance' => 'Assurance Allemande',
        'german_insurance_description' => 'Support GOA/EBM et assurances allemandes',
        'inventory' => "Gestion d'Inventaire",
        'inventory_description' => 'Stock de medicaments et fournitures',
        'auto_invoice' => 'Facturation Automatique',
        'auto_invoice_description' => 'Generation auto des factures apres consultation',
        'payment_before' => 'Paiement Avant Consultation',
        'payment_before_description' => 'Requis pour pays sans assurance (Guinee)',
        'operating_block' => 'Bloc Operatoire',
        'operating_block_description' => "Gestion des salles d'operation",
        'maternity' => 'Maternite',
        'maternity_description' => "Salles d'accouchement",
        'emergency_service' => 'Service des Urgences',
        'emergency_service_description' => "Module d'urgences",
        'medical_inventory' => 'Inventaire Medical',
        'medical_inventory_description' => 'Gestion des stocks',
        'hospitalization_module' => 'Module de gestion des hospitalisations',
    ],

    // Appearance
    'appearance' => [
        'title' => 'Apparence',
        'description' => 'Personnalisez les couleurs et le theme',
        'app_name' => "Nom de l'Application",
        'default_theme' => 'Theme par Defaut',
        'default_locale' => 'Langue par Defaut',
        'theme_light' => 'Clair',
        'theme_dark' => 'Sombre',
        'theme_system' => 'Systeme',
    ],

    // AI
    'ai' => [
        'title' => 'Assistant Medical IA',
        'description' => "Configuration de l'intelligence artificielle pour l'analyse medicale",
        'enable' => "Activer l'IA",
        'enable_description' => "Active les fonctionnalites d'analyse et de generation de rapports medicaux",
        'provider' => 'Fournisseur IA',
        'provider_placeholder' => 'Selectionner un fournisseur',
        'ollama_label' => 'Ollama (Local - 100% RGPD)',
        'ollama_description' => 'IA locale - Les donnees ne quittent JAMAIS votre serveur (100% RGPD)',
        'anthropic_description' => 'Anthropic Claude est recommande pour une meilleure conformite RGPD en Europe',
        'openai_description' => 'OpenAI (USA) - Attention aux donnees medicales (RGPD)',
        'ollama_url' => 'URL Serveur Ollama',
        'ollama_url_placeholder' => 'http://localhost:11434',
        'ollama_url_description' => 'URL de votre serveur Ollama local (par defaut: http://localhost:11434)',
        'api_key' => 'Cle API',
        'api_key_masked' => 'Cle masquee (non modifiee)',
        'get_key_openai' => 'Obtenez votre cle sur platform.openai.com',
        'get_key_anthropic' => 'Obtenez votre cle sur console.anthropic.com',
        'model' => 'Modele IA',
        'model_placeholder' => 'Selectionner un modele',
        'model_tip_ollama' => "Llama 3 70B offre la meilleure qualite. Assurez-vous d'avoir telecharge le modele:",
        'model_tip_cloud' => 'Les modeles "Turbo" et "Haiku" sont plus economiques mais legerement moins precis',
        'features_title' => 'Fonctionnalites IA Disponibles',
        'feature_analysis' => 'Analyse complete de dossier patient',
        'feature_reports' => 'Generation de rapports medicaux',
        'feature_interactions' => 'Detection d\'interactions medicamenteuses',
        'feature_diagnostics' => 'Suggestions de diagnostics differentiels',
        'feature_summaries' => 'Resumes de transmission',
        'feature_trends' => 'Analyse de tendances des parametres vitaux',
        'access_note' => 'Accedez aux fonctionnalites IA via le menu IA & Analytique apres activation',
    ],

    // Partners
    'partners' => [
        'title' => 'Partenaires Externes',
        'description' => "Laboratoires, centres d'imagerie, pharmacies",
        'portal' => 'Portail Partenaires',
        'management' => 'Gestion des Partenaires',
        'management_description' => "Gerez vos partenaires externes (laboratoires, centres d'imagerie, pharmacies) qui peuvent acceder aux resultats et documents.",
        'access_portal' => 'Acceder au Portail',
    ],

    // Dialog
    'dialog' => [
        'change_type_title' => "Changer le Type d'Etablissement",
        'change_type_description' => 'Cette action modifiera la configuration globale du systeme',
        'attention' => 'Attention!',
        'switch_from_to' => 'Passer de :from a :to va:',
        'disable_clinic_features' => 'Desactiver automatiquement toutes les fonctionnalites de clinique',
        'enable_clinic_modules' => "Activer les modules de gestion clinique (hospitalisations, salles d'operation, etc.)",
        'modify_ui' => "Modifier l'interface utilisateur et les menus disponibles",
        'adjust_pricing' => 'Ajuster les options de tarification et de facturation',
        'confirm_understanding' => 'Je comprends les implications et souhaite effectuer ce changement',
        'confirm_change' => 'Confirmer le Changement',
    ],

    // Actions
    'actions' => [
        'save' => 'Enregistrer',
        'saving' => 'Enregistrement...',
        'save_settings' => 'Enregistrer les Parametres',
        'cancel' => 'Annuler',
    ],
];
