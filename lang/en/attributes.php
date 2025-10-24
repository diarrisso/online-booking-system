<?php

return [
    // Common attributes
    'name' => 'name',
    'email' => 'email address',
    'password' => 'password',
    'password_confirmation' => 'password confirmation',
    'phone' => 'phone number',
    'address' => 'address',
    'city' => 'city',
    'postal_code' => 'postal code',
    'date' => 'date',
    'time' => 'time',
    'status' => 'status',
    'description' => 'description',
    'notes' => 'notes',
    'type' => 'type',

    // User attributes
    'first_name' => 'first name',
    'last_name' => 'last name',
    'full_name' => 'full name',
    'date_of_birth' => 'date of birth',
    'gender' => 'gender',
    'national_id' => 'national ID number',

    // Patient attributes
    'blood_type' => 'blood type',
    'allergies' => 'allergies',
    'chronic_diseases' => 'chronic diseases',
    'emergency_contact_name' => 'emergency contact name',
    'emergency_contact_phone' => 'emergency contact phone',
    'insurance_type' => 'insurance type',
    'insurance_number' => 'insurance number',
    'insurance_provider' => 'insurance provider',

    // Doctor attributes
    'specialization' => 'specialization',
    'license_number' => 'license number',
    'consultation_fee' => 'consultation fee',
    'bio' => 'biography',
    'years_of_experience' => 'years of experience',
    'education' => 'education',
    'certifications' => 'certifications',

    // Appointment attributes
    'appointment_date' => 'appointment date',
    'appointment_time' => 'appointment time',
    'appointment_type' => 'appointment type',
    'patient_id' => 'patient',
    'doctor_id' => 'doctor',
    'time_slot_id' => 'time slot',
    'reason' => 'reason for visit',
    'note' => 'note',
    'first_visit' => 'first visit',
    'duration' => 'duration',

    // Medical Record attributes
    'chief_complaint' => 'chief complaint',
    'diagnosis' => 'diagnosis',
    'symptoms' => 'symptoms',
    'treatment_plan' => 'treatment plan',
    'vital_signs' => 'vital signs',
    'temperature' => 'temperature',
    'blood_pressure' => 'blood pressure',
    'heart_rate' => 'heart rate',
    'respiratory_rate' => 'respiratory rate',
    'weight' => 'weight',
    'height' => 'height',
    'bmi' => 'BMI',

    // Prescription attributes
    'medication_name' => 'medication name',
    'dosage' => 'dosage',
    'frequency' => 'frequency',
    'quantity' => 'quantity',
    'instructions' => 'instructions',
    'valid_until' => 'valid until',
    'renewable' => 'renewable',
    'refills' => 'refills',

    // Certificate attributes
    'certificate_type' => 'certificate type',
    'issue_date' => 'issue date',
    'expiry_date' => 'expiry date',
    'diagnosis_code' => 'diagnosis code',
    'sick_leave_from' => 'sick leave from',
    'sick_leave_to' => 'sick leave to',

    // Invoice attributes
    'invoice_number' => 'invoice number',
    'invoice_date' => 'invoice date',
    'due_date' => 'due date',
    'subtotal' => 'subtotal',
    'tax' => 'tax',
    'discount' => 'discount',
    'total' => 'total amount',
    'amount_paid' => 'amount paid',
    'balance' => 'balance',
    'payment_method' => 'payment method',
    'payment_status' => 'payment status',

    // Document attributes
    'document_title' => 'document title',
    'document_type' => 'document type',
    'document_date' => 'document date',
    'file' => 'file',
    'file_name' => 'file name',
    'file_size' => 'file size',
    'mime_type' => 'file type',
    'shared_with_patient' => 'shared with patient',

    // Time Slot attributes
    'start_time' => 'start time',
    'end_time' => 'end time',
    'day_of_week' => 'day of week',
    'is_available' => 'is available',
    'max_patients' => 'maximum patients',

    // Waiting Room attributes
    'check_in_time' => 'check-in time',
    'queue_position' => 'queue position',
    'estimated_wait_time' => 'estimated wait time',

    // Inventory attributes
    'item_name' => 'item name',
    'item_code' => 'item code',
    'category' => 'category',
    'supplier' => 'supplier',
    'quantity' => 'quantity',
    'unit_price' => 'unit price',
    'expiry_date' => 'expiry date',
    'reorder_level' => 'reorder level',
    'location' => 'location',

    // Family Member attributes
    'relationship' => 'relationship',
    'guardian_name' => 'guardian name',
    'guardian_phone' => 'guardian phone',

    // Consent attributes
    'consent_type' => 'consent type',
    'given_at' => 'given at',
    'withdrawn_at' => 'withdrawn at',
    'consent_text' => 'consent text',

    // Message/Communication attributes
    'subject' => 'subject',
    'message' => 'message',
    'recipient_id' => 'recipient',
    'sender_id' => 'sender',
    'read_at' => 'read at',

    // Video Conference attributes
    'meeting_id' => 'meeting ID',
    'meeting_link' => 'meeting link',
    'scheduled_at' => 'scheduled at',
    'started_at' => 'started at',
    'ended_at' => 'ended at',

    // Settings attributes
    'timezone' => 'timezone',
    'language' => 'language',
    'theme' => 'theme',
    'notifications_enabled' => 'notifications enabled',
    'email_notifications' => 'email notifications',
    'sms_notifications' => 'SMS notifications',

    // System attributes
    'created_at' => 'created at',
    'updated_at' => 'updated at',
    'deleted_at' => 'deleted at',
    'created_by' => 'created by',
    'updated_by' => 'updated by',
];
