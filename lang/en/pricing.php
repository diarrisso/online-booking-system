<?php

return [
    // Page titles
    'title' => 'Pricing Management',
    'subtitle' => 'Pricing and rate configuration',
    'new_service_title' => 'New Service',
    'new_service_subtitle' => 'Add a new service with pricing',
    'edit_service_title' => 'Edit Service',
    'page_title_new' => 'New Service - Pricing',

    // Facility types
    'clinic' => 'Clinic',
    'private_practice' => 'Private Practice',

    // Buttons
    'history' => 'History',
    'new_service' => 'New Service',
    'manage' => 'Manage',
    'cancel' => 'Cancel',
    'create_service' => 'Create Service',
    'save' => 'Save',
    'saving' => 'Saving...',
    'delete' => 'Delete',
    'previous' => 'Previous',
    'next' => 'Next',
    'search' => 'Search...',

    // Stats cards
    'total_services' => 'Total Services',
    'active' => 'active',
    'packages' => 'Packages',
    'discounts' => 'Discounts',
    'doctor_rates' => 'Doctor Rates',
    'default_vat' => 'Default VAT',

    // Table headers
    'services_and_rates' => 'Services and Rates',
    'services_list_description' => 'List of all services with their prices and VAT',
    'code' => 'Code',
    'service' => 'Service',
    'category' => 'Category',
    'price_excl_vat' => 'Price excl. VAT',
    'vat' => 'VAT',
    'price_incl_vat' => 'Price incl. VAT',
    'status' => 'Status',
    'actions' => 'Actions',

    // Status
    'active_status' => 'Active',
    'inactive_status' => 'Inactive',

    // Messages
    'no_service_found' => 'No service found',
    'custom_rates_count' => ':count custom rate(s)',
    'page_info' => 'Page :current of :last (:total services)',

    // Categories
    'categories' => [
        'consultation' => 'Consultation',
        'procedure' => 'Procedure',
        'surgery' => 'Surgery',
        'delivery' => 'Delivery',
        'emergency' => 'Emergency',
        'hospitalization' => 'Hospitalization',
        'imaging' => 'Imaging',
        'laboratory' => 'Laboratory',
        'other' => 'Other',
    ],

    // Form sections
    'basic_info' => 'Basic Information',
    'basic_info_description' => 'Service details and identification',
    'service_details' => 'Service details',
    'pricing' => 'Pricing',
    'pricing_description' => 'Prices and taxes',
    'medical_codes' => 'Medical Codes',
    'medical_codes_description' => 'For insurance billing (Germany/Europe)',
    'additional_settings' => 'Additional Settings',
    'additional_settings_description' => 'Configuration and resources',
    'parameters' => 'Parameters',

    // Form fields
    'service_code' => 'Service Code',
    'service_name' => 'Service Name',
    'description' => 'Description',
    'select_category' => 'Select a category',
    'base_price' => 'Base Price excl. VAT',
    'vat_rate' => 'VAT Rate (%)',
    'currency' => 'Currency',
    'price_incl_vat_calculated' => 'Price incl. VAT (calculated)',
    'insurance_reimbursement_rate' => 'Insurance Reimbursement Rate (%)',
    'goe_code' => 'GOA Code (Germany)',
    'ebm_code' => 'EBM Code (Germany)',
    'duration_minutes' => 'Estimated Duration (minutes)',
    'duration' => 'Duration (minutes)',
    'requires_room' => 'Requires Room',
    'requires_room_description' => 'Operating room or specialized room',
    'requires_anesthesia' => 'Requires Anesthesia',
    'requires_anesthesia_description' => 'General or local anesthesia',
    'internal_notes' => 'Internal Notes',
    'optional' => 'Optional',
    'service_active' => 'Service Active',
    'service_active_description' => 'Disable to stop billing',
    'change_reason' => 'Price Change Reason',
    'change_reason_placeholder' => 'Explain why the price is changing...',

    // Placeholders
    'placeholder_code' => 'CONS-001',
    'placeholder_name' => 'General consultation',
    'placeholder_description' => 'Detailed description of the service...',
    'placeholder_duration' => 'Ex: 30',
    'placeholder_goe' => 'Ex: 5',
    'placeholder_ebm' => 'Ex: 03000',
    'placeholder_notes' => 'Notes for internal use...',

    // Sidebar
    'custom_rates' => 'Custom Rates',
    'pricing_history' => 'Pricing History',
    'by' => 'By:',

    // Confirmations
    'confirm_delete' => 'Are you sure you want to delete this service?',
];
