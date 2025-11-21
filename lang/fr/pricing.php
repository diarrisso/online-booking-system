<?php

return [
    // Page titles
    'title' => 'Gestion des Tarifs',
    'subtitle' => 'Configuration des prix et tarification',
    'new_service_title' => 'Nouveau Service',
    'new_service_subtitle' => 'Ajouter un nouveau service avec tarification',
    'edit_service_title' => 'Modifier le Service',
    'page_title_new' => 'Nouveau Service - Tarification',

    // Facility types
    'clinic' => 'Clinique',
    'private_practice' => 'Cabinet Prive',

    // Buttons
    'history' => 'Historique',
    'new_service' => 'Nouveau Service',
    'manage' => 'Gerer',
    'cancel' => 'Annuler',
    'create_service' => 'Creer le Service',
    'save' => 'Enregistrer',
    'saving' => 'Enregistrement...',
    'delete' => 'Supprimer',
    'previous' => 'Precedent',
    'next' => 'Suivant',
    'search' => 'Rechercher...',

    // Stats cards
    'total_services' => 'Total Services',
    'active' => 'actifs',
    'packages' => 'Packages',
    'discounts' => 'Remises',
    'doctor_rates' => 'Tarifs Medecins',
    'default_vat' => 'TVA par defaut',

    // Table headers
    'services_and_rates' => 'Services et Tarifs',
    'services_list_description' => 'Liste de tous les services avec leurs prix et TVA',
    'code' => 'Code',
    'service' => 'Service',
    'category' => 'Categorie',
    'price_excl_vat' => 'Prix HT',
    'vat' => 'TVA',
    'price_incl_vat' => 'Prix TTC',
    'status' => 'Statut',
    'actions' => 'Actions',

    // Status
    'active_status' => 'Actif',
    'inactive_status' => 'Inactif',

    // Messages
    'no_service_found' => 'Aucun service trouve',
    'custom_rates_count' => ':count tarif(s) personnalise(s)',
    'page_info' => 'Page :current sur :last (:total services)',

    // Categories
    'categories' => [
        'consultation' => 'Consultation',
        'procedure' => 'Procedure/Acte',
        'surgery' => 'Chirurgie',
        'delivery' => 'Accouchement',
        'emergency' => 'Urgence',
        'hospitalization' => 'Hospitalisation',
        'imaging' => 'Imagerie',
        'laboratory' => 'Laboratoire',
        'other' => 'Autre',
    ],

    // Form sections
    'basic_info' => 'Informations de Base',
    'basic_info_description' => 'Details du service et identification',
    'service_details' => 'Details du service',
    'pricing' => 'Tarification',
    'pricing_description' => 'Prix et taxes',
    'medical_codes' => 'Codes Medicaux',
    'medical_codes_description' => 'Pour la facturation assurance (Allemagne/Europe)',
    'additional_settings' => 'Parametres Additionnels',
    'additional_settings_description' => 'Configuration et ressources',
    'parameters' => 'Parametres',

    // Form fields
    'service_code' => 'Code Service',
    'service_name' => 'Nom du Service',
    'description' => 'Description',
    'select_category' => 'Selectionner une categorie',
    'base_price' => 'Prix de Base HT',
    'vat_rate' => 'Taux TVA (%)',
    'currency' => 'Devise',
    'price_incl_vat_calculated' => 'Prix TTC (calcule)',
    'insurance_reimbursement_rate' => 'Taux de Remboursement Assurance (%)',
    'goe_code' => 'Code GOA (Allemagne)',
    'ebm_code' => 'Code EBM (Allemagne)',
    'duration_minutes' => 'Duree Estimee (minutes)',
    'duration' => 'Duree (minutes)',
    'requires_room' => 'Necessite une Salle',
    'requires_room_description' => "Salle d'operation ou salle specialisee",
    'requires_anesthesia' => 'Necessite une Anesthesie',
    'requires_anesthesia_description' => 'Anesthesie generale ou locale',
    'internal_notes' => 'Notes Internes',
    'optional' => 'Optionnel',
    'service_active' => 'Service Actif',
    'service_active_description' => 'Desactivez pour arreter la facturation',
    'change_reason' => 'Raison du Changement de Prix',
    'change_reason_placeholder' => 'Expliquez pourquoi le prix change...',

    // Placeholders
    'placeholder_code' => 'CONS-001',
    'placeholder_name' => 'Consultation generale',
    'placeholder_description' => 'Description detaillee du service...',
    'placeholder_duration' => 'Ex: 30',
    'placeholder_goe' => 'Ex: 5',
    'placeholder_ebm' => 'Ex: 03000',
    'placeholder_notes' => 'Notes pour usage interne...',

    // Sidebar
    'custom_rates' => 'Tarifs Personnalises',
    'pricing_history' => 'Historique des Prix',
    'by' => 'Par:',

    // Confirmations
    'confirm_delete' => 'Etes-vous sur de vouloir supprimer ce service ?',
];
