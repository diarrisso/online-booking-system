<?php

return [
    // Gender enum
    'gender' => [
        'male' => 'Male',
        'female' => 'Female',
        'other' => 'Other',
    ],

    // Insurance Type enum
    'insurance_type' => [
        'statutory' => 'Statutory Insurance',
        'private' => 'Private Insurance',
        'self_pay' => 'Self-Pay',
    ],

    // Smoking Status enum
    'smoking_status' => [
        'never' => 'Never Smoked',
        'former' => 'Former Smoker',
        'current' => 'Current Smoker',
    ],

    // Alcohol Consumption enum
    'alcohol_consumption' => [
        'never' => 'Never',
        'occasional' => 'Occasional',
        'regular' => 'Regular',
        'heavy' => 'Heavy',
    ],

    // Intake Form Status enum
    'intake_form_status' => [
        'pending' => 'Pending',
        'reviewed' => 'Reviewed',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
    ],

    // Appointment Status (duplicate from ui.php for consistency)
    'appointment_status' => [
        'pending' => 'Pending',
        'confirmed' => 'Confirmed',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
        'no_show' => 'No Show',
    ],

    // Waiting Room Status
    'waiting_status' => [
        'checked_in' => 'Checked In',
        'waiting' => 'Waiting',
        'in_consultation' => 'In Consultation',
        'completed' => 'Completed',
    ],

    // Prescription Status
    'prescription_status' => [
        'active' => 'Active',
        'dispensed' => 'Dispensed',
        'cancelled' => 'Cancelled',
        'expired' => 'Expired',
    ],

    // Invoice Status
    'invoice_status' => [
        'draft' => 'Draft',
        'pending' => 'Pending',
        'paid' => 'Paid',
        'overdue' => 'Overdue',
        'cancelled' => 'Cancelled',
        'partially_paid' => 'Partially Paid',
    ],

    // Payment Status
    'payment_status' => [
        'pending' => 'Pending',
        'completed' => 'Completed',
        'failed' => 'Failed',
        'refunded' => 'Refunded',
    ],

    // Payment Method
    'payment_method' => [
        'cash' => 'Cash',
        'credit_card' => 'Credit Card',
        'debit_card' => 'Debit Card',
        'bank_transfer' => 'Bank Transfer',
        'insurance' => 'Insurance',
        'other' => 'Other',
    ],

    // Certificate Types
    'certificate_type' => [
        'sick_leave' => 'Sick Leave Certificate',
        'fitness_to_work' => 'Fitness to Work',
        'sports' => 'Sports Certificate',
        'school' => 'School Certificate',
        'disability' => 'Disability Certificate',
        'death' => 'Death Certificate',
        'birth' => 'Birth Certificate',
        'vaccination' => 'Vaccination Certificate',
        'general' => 'General Certificate',
        'driving' => 'Driving License Medical',
        'travel' => 'Travel Certificate',
    ],

    // Document Types
    'document_type' => [
        'prescription' => 'Prescription',
        'certificate' => 'Medical Certificate',
        'invoice' => 'Invoice',
        'lab_results' => 'Lab Results',
        'imaging' => 'Imaging Results',
        'report' => 'Medical Report',
        'consent' => 'Consent Form',
        'other' => 'Other',
    ],

    // Blood Types
    'blood_type' => [
        'a_positive' => 'A+',
        'a_negative' => 'A-',
        'b_positive' => 'B+',
        'b_negative' => 'B-',
        'ab_positive' => 'AB+',
        'ab_negative' => 'AB-',
        'o_positive' => 'O+',
        'o_negative' => 'O-',
        'unknown' => 'Unknown',
    ],

    // Relationship Types (Family Members)
    'relationship' => [
        'spouse' => 'Spouse',
        'partner' => 'Partner',
        'child' => 'Child',
        'parent' => 'Parent',
        'sibling' => 'Sibling',
        'grandparent' => 'Grandparent',
        'grandchild' => 'Grandchild',
        'other' => 'Other',
    ],

    // Consultation Types
    'consultation_type' => [
        'initial' => 'Initial Consultation',
        'follow_up' => 'Follow-up',
        'urgent' => 'Urgent Care',
        'preventive' => 'Preventive Care',
        'vaccination' => 'Vaccination',
        'annual_checkup' => 'Annual Checkup',
        'specialist' => 'Specialist Consultation',
    ],

    // User Roles
    'role' => [
        'admin' => 'Administrator',
        'doctor' => 'Doctor',
        'secretary' => 'Secretary',
        'patient' => 'Patient',
    ],

    // Consent Types
    'consent_type' => [
        'treatment' => 'Treatment Consent',
        'data_processing' => 'Data Processing Consent',
        'marketing' => 'Marketing Communications',
        'research' => 'Research Participation',
        'photo' => 'Photo/Video Consent',
    ],

    // Notification Channels
    'notification_channel' => [
        'email' => 'Email',
        'sms' => 'SMS',
        'push' => 'Push Notification',
        'in_app' => 'In-App Notification',
    ],

    // Frequency (Recurring Items)
    'frequency' => [
        'daily' => 'Daily',
        'weekly' => 'Weekly',
        'biweekly' => 'Biweekly',
        'monthly' => 'Monthly',
        'quarterly' => 'Quarterly',
        'yearly' => 'Yearly',
    ],

    // Priority Levels
    'priority' => [
        'low' => 'Low',
        'normal' => 'Normal',
        'high' => 'High',
        'urgent' => 'Urgent',
    ],

    // Access Log Actions
    'access_action' => [
        'view' => 'Viewed',
        'create' => 'Created',
        'update' => 'Updated',
        'delete' => 'Deleted',
        'download' => 'Downloaded',
        'export' => 'Exported',
        'print' => 'Printed',
    ],

    // Hospitalization Status
    'hospitalization_status' => [
        'admitted' => 'Admitted',
        'in_care' => 'In Care',
        'discharge_pending' => 'Discharge Pending',
        'discharged' => 'Discharged',
        'transferred' => 'Transferred',
    ],

    // Admission Type
    'admission_type' => [
        'emergency' => 'Emergency',
        'scheduled' => 'Scheduled',
        'transfer' => 'Transfer',
        'observation' => 'Observation',
    ],

    // Discharge Type
    'discharge_type' => [
        'normal' => 'Normal',
        'ama' => 'Against Medical Advice',
        'transferred' => 'Transferred',
        'deceased' => 'Deceased',
    ],

    // Room Status
    'room_status' => [
        'available' => 'Available',
        'occupied' => 'Occupied',
        'cleaning' => 'Cleaning',
        'maintenance' => 'Maintenance',
        'out_of_service' => 'Out of Service',
    ],

    // Room Type
    'room_type' => [
        'single' => 'Single Room',
        'double' => 'Double Room',
        'triple' => 'Triple Room',
        'ward' => 'Ward',
        'icu' => 'Intensive Care Unit',
        'isolation' => 'Isolation Room',
        'maternity' => 'Maternity',
        'pediatric' => 'Pediatric',
    ],
];
