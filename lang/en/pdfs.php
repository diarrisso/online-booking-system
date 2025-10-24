<?php

return [
    // Common PDF elements
    'page' => 'Page :current of :total',
    'generated_on' => 'Generated on :date',
    'confidential' => 'CONFIDENTIAL',
    'signature' => 'Signature',
    'date' => 'Date',
    'stamp' => 'Official Stamp',

    // Medical Certificate
    'certificate' => [
        'title' => 'Medical Certificate',
        'certificate_number' => 'Certificate No.',
        'issue_date' => 'Issue Date',
        'patient_info' => 'Patient Information',
        'patient_name' => 'Name',
        'patient_dob' => 'Date of Birth',
        'patient_id' => 'Patient ID',
        'patient_address' => 'Address',

        'doctor_info' => 'Physician Information',
        'doctor_name' => 'Physician Name',
        'doctor_license' => 'Medical License No.',
        'doctor_specialty' => 'Specialty',
        'doctor_contact' => 'Contact',

        'certification' => 'Medical Certification',
        'examination_date' => 'Examination Date',
        'diagnosis' => 'Diagnosis',
        'treatment' => 'Treatment',
        'medications' => 'Prescribed Medications',

        'sick_leave' => [
            'title' => 'Sick Leave Certificate',
            'unable_to_work' => 'The above-named patient is unable to work due to medical reasons.',
            'period' => 'Leave Period',
            'from' => 'From',
            'to' => 'To',
            'total_days' => 'Total Days',
            'work_restrictions' => 'Work Restrictions',
            'follow_up' => 'Follow-up Required',
            'notes' => 'Additional Notes',
        ],

        'fitness' => [
            'title' => 'Fitness to Work Certificate',
            'fit_for_work' => 'The patient is fit to return to work',
            'fit_with_restrictions' => 'The patient is fit to work with the following restrictions',
            'restrictions' => 'Restrictions',
            'effective_date' => 'Effective Date',
        ],

        'sports' => [
            'title' => 'Sports Participation Certificate',
            'cleared_for' => 'Cleared for Sports Participation',
            'sport_type' => 'Sport/Activity Type',
            'restrictions' => 'Restrictions/Limitations',
            'valid_until' => 'Valid Until',
        ],

        'vaccination' => [
            'title' => 'Vaccination Certificate',
            'vaccine_name' => 'Vaccine Name',
            'batch_number' => 'Batch/Lot Number',
            'vaccination_date' => 'Vaccination Date',
            'next_dose' => 'Next Dose Due',
            'vaccination_site' => 'Vaccination Site',
            'adverse_reactions' => 'Adverse Reactions',
        ],

        'declaration' => 'I hereby certify that the above information is true and accurate to the best of my medical knowledge.',
        'legal_notice' => 'This certificate is issued in accordance with medical professional standards and applicable laws.',
        'validity' => 'This certificate is valid for :days days from the date of issue.',
        'verification' => 'This document can be verified by contacting the issuing physician.',
    ],

    // Prescription
    'prescription' => [
        'title' => 'Medical Prescription',
        'rx_symbol' => 'Rx',
        'prescription_number' => 'Prescription No.',
        'issue_date' => 'Issue Date',
        'expiry_date' => 'Expiry Date',

        'patient_info' => 'Patient Information',
        'patient_name' => 'Name',
        'patient_dob' => 'Date of Birth',
        'patient_age' => 'Age',
        'patient_weight' => 'Weight',
        'patient_allergies' => 'Known Allergies',

        'medications' => 'Prescribed Medications',
        'medication_name' => 'Medication',
        'dosage' => 'Dosage',
        'frequency' => 'Frequency',
        'duration' => 'Duration',
        'quantity' => 'Quantity',
        'route' => 'Route of Administration',
        'refills' => 'Refills Allowed',
        'substitution' => 'Generic Substitution',
        'substitution_allowed' => 'Allowed',
        'substitution_not_allowed' => 'Not Allowed',

        'instructions' => 'Patient Instructions',
        'take_with_food' => 'Take with food',
        'take_on_empty_stomach' => 'Take on empty stomach',
        'take_at_bedtime' => 'Take at bedtime',
        'do_not_crush' => 'Do not crush or chew',
        'avoid_alcohol' => 'Avoid alcohol',
        'may_cause_drowsiness' => 'May cause drowsiness',
        'complete_full_course' => 'Complete full course as prescribed',

        'warnings' => 'Warnings and Precautions',
        'side_effects' => 'Possible Side Effects',
        'drug_interactions' => 'Drug Interactions',
        'storage' => 'Storage Instructions',

        'prescriber_info' => 'Prescriber Information',
        'prescriber_name' => 'Prescriber',
        'prescriber_license' => 'License No.',
        'prescriber_signature' => 'Prescriber Signature',
        'prescriber_stamp' => 'Professional Stamp',

        'pharmacy_info' => 'For Pharmacy Use Only',
        'dispensed_by' => 'Dispensed By',
        'dispensed_date' => 'Date Dispensed',
        'pharmacist_signature' => 'Pharmacist Signature',

        'legal_notice' => 'This prescription is valid only when presented with proper identification.',
        'no_alterations' => 'Any alterations will void this prescription.',
        'controlled_substance' => 'Controlled Substance',
        'dea_number' => 'DEA Number',
    ],

    // Invoice
    'invoice' => [
        'title' => 'Medical Invoice',
        'invoice' => 'INVOICE',
        'invoice_number' => 'Invoice No.',
        'invoice_date' => 'Invoice Date',
        'due_date' => 'Due Date',
        'payment_terms' => 'Payment Terms',

        'bill_to' => 'Bill To',
        'patient_name' => 'Patient Name',
        'patient_id' => 'Patient ID',
        'patient_address' => 'Address',
        'insurance_provider' => 'Insurance Provider',
        'policy_number' => 'Policy Number',

        'provider_info' => 'Medical Provider',
        'provider_name' => 'Provider Name',
        'provider_address' => 'Address',
        'provider_phone' => 'Phone',
        'provider_email' => 'Email',
        'tax_id' => 'Tax ID',

        'services' => 'Services Provided',
        'service_date' => 'Date of Service',
        'description' => 'Description',
        'procedure_code' => 'Procedure Code',
        'diagnosis_code' => 'Diagnosis Code',
        'quantity' => 'Qty',
        'unit_price' => 'Unit Price',
        'total' => 'Total',

        'summary' => 'Invoice Summary',
        'subtotal' => 'Subtotal',
        'tax' => 'Tax',
        'discount' => 'Discount',
        'insurance_coverage' => 'Insurance Coverage',
        'patient_responsibility' => 'Patient Responsibility',
        'amount_paid' => 'Amount Paid',
        'balance_due' => 'Balance Due',
        'total_amount' => 'Total Amount',

        'payment_info' => 'Payment Information',
        'payment_methods' => 'Accepted Payment Methods',
        'payment_methods_list' => [
            'Cash',
            'Credit/Debit Card',
            'Bank Transfer',
            'Insurance',
            'Check',
        ],
        'bank_details' => 'Bank Transfer Details',
        'bank_name' => 'Bank Name',
        'account_number' => 'Account Number',
        'routing_number' => 'Routing Number',
        'swift_code' => 'SWIFT Code',

        'notes' => 'Notes',
        'terms' => 'Terms and Conditions',
        'late_payment' => 'Late payments subject to :percent% monthly interest.',
        'payment_due' => 'Payment due within :days days.',
        'questions' => 'Questions? Contact us at :email or :phone',

        'paid_stamp' => 'PAID',
        'overdue_stamp' => 'OVERDUE',
        'cancelled_stamp' => 'CANCELLED',

        'thank_you' => 'Thank you for your payment!',
    ],

    // Patient History Report
    'patient_history' => [
        'title' => 'Patient Medical History Report',
        'report_date' => 'Report Date',
        'report_period' => 'Period Covered',

        'patient_demographics' => 'Patient Demographics',
        'patient_name' => 'Name',
        'patient_dob' => 'Date of Birth',
        'patient_age' => 'Age',
        'patient_gender' => 'Gender',
        'patient_blood_type' => 'Blood Type',
        'patient_contact' => 'Contact Information',
        'emergency_contact' => 'Emergency Contact',

        'insurance_info' => 'Insurance Information',
        'insurance_provider' => 'Insurance Provider',
        'policy_number' => 'Policy Number',
        'group_number' => 'Group Number',
        'coverage_type' => 'Coverage Type',

        'medical_history' => 'Medical History',
        'chronic_conditions' => 'Chronic Conditions',
        'past_surgeries' => 'Past Surgeries',
        'hospitalizations' => 'Previous Hospitalizations',
        'family_history' => 'Family Medical History',

        'medications' => 'Current Medications',
        'medication_name' => 'Medication',
        'dosage' => 'Dosage',
        'prescriber' => 'Prescribed By',
        'start_date' => 'Start Date',

        'allergies' => 'Allergies and Adverse Reactions',
        'allergy_type' => 'Allergen',
        'reaction' => 'Reaction',
        'severity' => 'Severity',

        'immunizations' => 'Immunization History',
        'vaccine' => 'Vaccine',
        'date_administered' => 'Date Administered',
        'next_due' => 'Next Due',

        'visits' => 'Recent Visits',
        'visit_date' => 'Visit Date',
        'visit_type' => 'Type',
        'provider' => 'Provider',
        'chief_complaint' => 'Chief Complaint',
        'diagnosis' => 'Diagnosis',

        'lab_results' => 'Laboratory Results',
        'test_name' => 'Test',
        'test_date' => 'Date',
        'result' => 'Result',
        'reference_range' => 'Reference Range',
        'status' => 'Status',

        'vital_signs' => 'Vital Signs History',
        'blood_pressure' => 'Blood Pressure',
        'heart_rate' => 'Heart Rate',
        'temperature' => 'Temperature',
        'weight' => 'Weight',
        'height' => 'Height',
        'bmi' => 'BMI',

        'lifestyle' => 'Lifestyle Information',
        'smoking_status' => 'Smoking Status',
        'alcohol_consumption' => 'Alcohol Consumption',
        'exercise_frequency' => 'Exercise Frequency',

        'confidentiality' => 'This document contains confidential patient health information protected by law.',
    ],

    // GDPR Export
    'gdpr_export' => [
        'title' => 'Personal Data Export',
        'subtitle' => 'As Requested Under GDPR Article 15',
        'export_date' => 'Export Date',
        'request_date' => 'Request Date',
        'subject_name' => 'Data Subject',

        'introduction' => 'This document contains all personal data we hold about you in our systems.',

        'sections' => [
            'account_information' => 'Account Information',
            'personal_details' => 'Personal Details',
            'medical_records' => 'Medical Records',
            'appointments' => 'Appointment History',
            'prescriptions' => 'Prescriptions',
            'invoices' => 'Billing Information',
            'documents' => 'Documents',
            'communications' => 'Communications',
            'access_logs' => 'Access Logs',
            'consents' => 'Consents Given',
        ],

        'data_categories' => 'Data Categories Included',
        'data_retention' => 'Data Retention Policy',
        'data_sharing' => 'Data Sharing Information',
        'your_rights' => 'Your Rights',
        'rights_list' => [
            'Right to Access',
            'Right to Rectification',
            'Right to Erasure',
            'Right to Restrict Processing',
            'Right to Data Portability',
            'Right to Object',
        ],

        'contact_info' => 'Data Protection Contact',
        'dpo' => 'Data Protection Officer',
        'complaint_right' => 'You have the right to lodge a complaint with a supervisory authority.',
    ],

    // Common footer elements
    'footer' => [
        'confidential_notice' => 'This document contains confidential medical information.',
        'unauthorized_access' => 'Unauthorized access or disclosure is prohibited.',
        'contact_us' => 'Contact Us',
        'phone' => 'Phone',
        'email' => 'Email',
        'website' => 'Website',
        'address' => 'Address',
    ],
];
