<?php

return [
    'success' => [
        'appointment_created' => 'Appointment created successfully',
        'appointment_updated' => 'Appointment updated successfully',
        'appointment_deleted' => 'Appointment deleted successfully',
        'patient_created' => 'Patient registered successfully',
        'patient_updated' => 'Patient information updated successfully',
        'patient_deleted' => 'Patient deleted successfully',
        'doctor_created' => 'Doctor added successfully',
        'doctor_updated' => 'Doctor information updated successfully',
        'doctor_deleted' => 'Doctor removed successfully',
        'medical_record_created' => 'Medical record created successfully',
        'medical_record_updated' => 'Medical record updated successfully',
        'prescription_created' => 'Prescription created successfully',
        'certificate_created' => 'Medical certificate created successfully',
        'invoice_created' => 'Invoice created successfully',
        'settings_updated' => 'Settings updated successfully',
        'profile_updated' => 'Profile updated successfully',
        'password_changed' => 'Password changed successfully',
    ],

    'error' => [
        'generic' => 'An error occurred. Please try again.',
        'unauthorized' => 'You are not authorized to perform this action.',
        'not_found' => 'The requested resource was not found.',
        'appointment_conflict' => 'This time slot is already booked.',
        'invalid_credentials' => 'Invalid credentials provided.',
        'server_error' => 'Server error occurred. Please contact support.',
    ],

    'confirm' => [
        'delete_appointment' => 'Are you sure you want to delete this appointment?',
        'delete_patient' => 'Are you sure you want to delete this patient? This action cannot be undone.',
        'delete_doctor' => 'Are you sure you want to remove this doctor?',
        'cancel_appointment' => 'Are you sure you want to cancel this appointment?',
    ],
];
