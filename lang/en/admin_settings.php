<?php

return [
    // Page titles
    'title' => 'Settings',
    'application_title' => 'Application Settings',
    'subtitle' => 'System Configuration',
    'application_subtitle' => 'Global system configuration',
    'complete_subtitle' => 'Complete system configuration',

    // Tabs
    'tabs' => [
        'general' => 'General',
        'application' => 'Application',
        'appearance' => 'Appearance',
        'ai' => 'AI',
        'partners' => 'Partners',
    ],

    // Clinic information
    'clinic' => [
        'title' => 'Clinic Information',
        'description' => 'General information about your facility',
        'name' => 'Clinic Name',
        'name_placeholder' => 'Medical Center...',
        'email' => 'Email',
        'email_placeholder' => 'contact@clinic.com',
        'phone' => 'Phone',
        'phone_placeholder' => '+1 234 567 8900',
        'website' => 'Website',
        'website_placeholder' => 'https://www.clinic.com',
        'address' => 'Address',
        'address_placeholder' => '123 Health Street, City 12345',
        'opening_hours' => 'Opening Hours',
        'opening_hours_placeholder' => "Monday - Friday: 9:00 AM - 6:00 PM\nSaturday: 9:00 AM - 1:00 PM",
    ],

    // Appointments settings
    'appointments' => [
        'title' => 'Appointment Settings',
        'description' => 'Configure time slots and booking deadlines',
        'config_title' => 'Appointment Configuration',
        'duration' => 'Default duration (minutes)',
        'booking_advance' => 'Booking in advance (days)',
        'cancel_hours' => 'Minimum cancellation (hours before)',
        'reminder_hours' => 'Reminder (hours before)',
        'max_per_day' => 'Max Appointments per Day',
        'unlimited' => 'Unlimited',
    ],

    // Notifications
    'notifications' => [
        'title' => 'Notifications',
        'description' => 'Notification settings',
        'email' => 'Email Notifications',
        'email_description' => 'Send notifications by email',
        'sms' => 'SMS Notifications',
        'sms_description' => 'Send notifications by SMS',
    ],

    // Facility type
    'facility' => [
        'title' => 'Facility Type',
        'description' => 'Private practice or full clinic',
        'config_description' => 'Medical facility type configuration',
        'type' => 'Facility Type',
        'name' => 'Facility Name',
        'name_placeholder' => 'Dr. Smith Medical Office',
        'clinic' => 'Clinic',
        'private_practice' => 'Private Practice',
        'current_type' => 'Current type:',
        'clinic_features' => 'Clinic features enabled (hospitalizations, operating rooms, etc.)',
        'private_features' => 'Private practice configuration (consultations, appointments)',
        'change_type' => 'Change Type',
    ],

    // Localization
    'localization' => [
        'title' => 'Localization & Currency',
        'description' => 'Regional and monetary settings',
        'country' => 'Country',
        'currency' => 'Currency',
        'timezone' => 'Timezone',
        'default_language' => 'Default Language',
        'enabled_languages' => 'Enabled Languages',
        'select' => 'Select',
    ],

    // VAT
    'vat' => [
        'title' => 'VAT Configuration',
        'description' => 'Value added tax rates',
        'default_rate' => 'Default VAT Rate (%)',
        'note' => 'You can configure specific VAT rates per service category in the Pricing section.',
    ],

    // Clinic features
    'clinic_features' => [
        'title' => 'Clinic Features',
        'description' => 'Clinic-specific modules',
        'hospitalizations' => 'Hospitalizations',
        'hospitalizations_description' => 'Patient admission and discharge management',
        'operating_rooms' => 'Operating Rooms',
        'operating_rooms_description' => 'Surgery and operating theater',
        'delivery_rooms' => 'Delivery Rooms',
        'delivery_rooms_description' => 'Maternity and deliveries',
        'emergency_rooms' => 'Emergency Services',
        'emergency_rooms_description' => 'Emergency with triage',
    ],

    // General options
    'options' => [
        'title' => 'General Options',
        'description' => 'Feature configuration',
        'features' => 'Features',
        'features_description' => 'Enable or disable modules',
        'german_insurance' => 'German Insurance',
        'german_insurance_description' => 'GOA/EBM support and German insurance',
        'inventory' => 'Inventory Management',
        'inventory_description' => 'Medication and supplies stock',
        'auto_invoice' => 'Automatic Invoicing',
        'auto_invoice_description' => 'Auto-generate invoices after consultation',
        'payment_before' => 'Payment Before Consultation',
        'payment_before_description' => 'Required for countries without insurance (Guinea)',
        'operating_block' => 'Operating Block',
        'operating_block_description' => 'Operating room management',
        'maternity' => 'Maternity',
        'maternity_description' => 'Delivery rooms',
        'emergency_service' => 'Emergency Service',
        'emergency_service_description' => 'Emergency module',
        'medical_inventory' => 'Medical Inventory',
        'medical_inventory_description' => 'Stock management',
        'hospitalization_module' => 'Hospitalization management module',
    ],

    // Appearance
    'appearance' => [
        'title' => 'Appearance',
        'description' => 'Customize colors and theme',
        'app_name' => 'Application Name',
        'default_theme' => 'Default Theme',
        'default_locale' => 'Default Language',
        'theme_light' => 'Light',
        'theme_dark' => 'Dark',
        'theme_system' => 'System',
    ],

    // AI
    'ai' => [
        'title' => 'AI Medical Assistant',
        'description' => 'Artificial intelligence configuration for medical analysis',
        'enable' => 'Enable AI',
        'enable_description' => 'Enable analysis and medical report generation features',
        'provider' => 'AI Provider',
        'provider_placeholder' => 'Select a provider',
        'ollama_label' => 'Ollama (Local - 100% GDPR)',
        'ollama_description' => 'Local AI - Data NEVER leaves your server (100% GDPR compliant)',
        'anthropic_description' => 'Anthropic Claude is recommended for better GDPR compliance in Europe',
        'openai_description' => 'OpenAI (USA) - Caution with medical data (GDPR)',
        'ollama_url' => 'Ollama Server URL',
        'ollama_url_placeholder' => 'http://localhost:11434',
        'ollama_url_description' => 'URL of your local Ollama server (default: http://localhost:11434)',
        'api_key' => 'API Key',
        'api_key_masked' => 'Key masked (not modified)',
        'get_key_openai' => 'Get your key at platform.openai.com',
        'get_key_anthropic' => 'Get your key at console.anthropic.com',
        'model' => 'AI Model',
        'model_placeholder' => 'Select a model',
        'model_tip_ollama' => 'Llama 3 70B offers the best quality. Make sure you have downloaded the model:',
        'model_tip_cloud' => '"Turbo" and "Haiku" models are more economical but slightly less accurate',
        'features_title' => 'Available AI Features',
        'feature_analysis' => 'Complete patient record analysis',
        'feature_reports' => 'Medical report generation',
        'feature_interactions' => 'Drug interaction detection',
        'feature_diagnostics' => 'Differential diagnosis suggestions',
        'feature_summaries' => 'Transmission summaries',
        'feature_trends' => 'Vital parameter trend analysis',
        'access_note' => 'Access AI features via the AI & Analytics menu after activation',
    ],

    // Partners
    'partners' => [
        'title' => 'External Partners',
        'description' => 'Laboratories, imaging centers, pharmacies',
        'portal' => 'Partners Portal',
        'management' => 'Partner Management',
        'management_description' => 'Manage your external partners (laboratories, imaging centers, pharmacies) who can access results and documents.',
        'access_portal' => 'Access Portal',
    ],

    // Dialog
    'dialog' => [
        'change_type_title' => 'Change Facility Type',
        'change_type_description' => 'This action will modify the global system configuration',
        'attention' => 'Attention!',
        'switch_from_to' => 'Switching from :from to :to will:',
        'disable_clinic_features' => 'Automatically disable all clinic features',
        'enable_clinic_modules' => 'Enable clinic management modules (hospitalizations, operating rooms, etc.)',
        'modify_ui' => 'Modify the user interface and available menus',
        'adjust_pricing' => 'Adjust pricing and invoicing options',
        'confirm_understanding' => 'I understand the implications and wish to make this change',
        'confirm_change' => 'Confirm Change',
    ],

    // Actions
    'actions' => [
        'save' => 'Save',
        'saving' => 'Saving...',
        'save_settings' => 'Save Settings',
        'cancel' => 'Cancel',
    ],
];
