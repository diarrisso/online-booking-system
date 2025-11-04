<?php

return [
    // Generic success messages
    'success' => [
        'created' => ':item created successfully',
        'updated' => ':item updated successfully',
        'deleted' => ':item deleted successfully',
        'saved' => 'Changes saved successfully',
        'restored' => ':item restored successfully',
        'imported' => 'Data imported successfully',
        'exported' => 'Data exported successfully',
        'sent' => ':item sent successfully',
        'uploaded' => 'File uploaded successfully',
        'downloaded' => 'File downloaded successfully',
        'copied' => ':item copied successfully',

        // Specific success messages
        'appointment_created' => 'Appointment created successfully',
        'appointment_updated' => 'Appointment updated successfully',
        'appointment_deleted' => 'Appointment deleted successfully',
        'appointment_confirmed' => 'Appointment confirmed successfully',
        'appointment_cancelled' => 'Appointment cancelled successfully',
        'appointment_completed' => 'Appointment marked as completed',
        'appointment_rescheduled' => 'Appointment rescheduled successfully',

        'patient_created' => 'Patient registered successfully',
        'patient_updated' => 'Patient information updated successfully',
        'patient_deleted' => 'Patient removed successfully',
        'patient_restored' => 'Patient record restored successfully',

        'doctor_created' => 'Doctor added successfully',
        'doctor_updated' => 'Doctor information updated successfully',
        'doctor_deleted' => 'Doctor removed successfully',
        'doctor_activated' => 'Doctor account activated',
        'doctor_deactivated' => 'Doctor account deactivated',

        'medical_record_created' => 'Medical record created successfully',
        'medical_record_updated' => 'Medical record updated successfully',
        'medical_record_deleted' => 'Medical record deleted successfully',
        'medical_record_locked' => 'Medical record locked successfully',

        'prescription_created' => 'Prescription created successfully',
        'prescription_updated' => 'Prescription updated successfully',
        'prescription_deleted' => 'Prescription deleted successfully',
        'prescription_cancelled' => 'Prescription cancelled',
        'prescription_renewed' => 'Prescription renewed successfully',

        'certificate_created' => 'Medical certificate created successfully',
        'certificate_updated' => 'Medical certificate updated successfully',
        'certificate_deleted' => 'Medical certificate deleted successfully',
        'certificate_generated' => 'Medical certificate generated successfully',

        'invoice_created' => 'Invoice created successfully',
        'invoice_updated' => 'Invoice updated successfully',
        'invoice_deleted' => 'Invoice deleted successfully',
        'invoice_sent' => 'Invoice sent to patient successfully',
        'invoice_paid' => 'Payment recorded successfully',
        'invoice_cancelled' => 'Invoice cancelled successfully',

        'payment_recorded' => 'Payment recorded successfully',
        'payment_refunded' => 'Payment refunded successfully',

        'document_uploaded' => 'Document uploaded successfully',
        'document_deleted' => 'Document deleted successfully',
        'document_shared' => 'Document shared with patient',

        'settings_updated' => 'Settings updated successfully',
        'profile_updated' => 'Profile updated successfully',
        'password_changed' => 'Password changed successfully',
        'email_verified' => 'Email verified successfully',
        'photo_updated' => 'Photo updated successfully',

        'time_slot_created' => 'Time slot created successfully',
        'time_slot_updated' => 'Time slot updated successfully',
        'time_slot_deleted' => 'Time slot deleted successfully',

        'inventory_item_added' => 'Inventory item added successfully',
        'inventory_item_updated' => 'Inventory item updated successfully',
        'inventory_item_deleted' => 'Inventory item deleted successfully',

        'message_sent' => 'Message sent successfully',
        'message_deleted' => 'Message deleted successfully',

        'video_conference_scheduled' => 'Video conference scheduled successfully',
        'video_conference_started' => 'Video conference started',
        'video_conference_ended' => 'Video conference ended',
        'video_conference_cancelled' => 'Video conference cancelled',

        'consent_recorded' => 'Consent recorded successfully',
        'consent_withdrawn' => 'Consent withdrawn successfully',

        'family_member_added' => 'Family member added successfully',
        'family_member_updated' => 'Family member updated successfully',
        'family_member_removed' => 'Family member removed successfully',

        'waiting_room_checked_in' => 'Patient checked in successfully',
        'waiting_room_called' => 'Patient called successfully',

        'data_exported' => 'Data exported successfully',
        'data_imported' => 'Data imported successfully',

        'notification_sent' => 'Notification sent successfully',
        'email_sent' => 'Email sent successfully',
        'sms_sent' => 'SMS sent successfully',

        'two_factor_enabled' => 'Two-factor authentication enabled successfully',
        'two_factor_disabled' => 'Two-factor authentication disabled successfully',
        'recovery_codes_regenerated' => 'Recovery codes regenerated successfully',
    ],

    // Generic error messages
    'error' => [
        'generic' => 'An error occurred. Please try again.',
        'unauthorized' => 'You are not authorized to perform this action.',
        'forbidden' => 'Access forbidden.',
        'not_found' => 'The requested resource was not found.',
        'validation' => 'Please check the form for errors.',
        'server_error' => 'Server error occurred. Please contact support.',
        'database_error' => 'Database error occurred. Please try again.',
        'file_upload_error' => 'File upload failed. Please try again.',
        'file_too_large' => 'File size exceeds the maximum allowed size.',
        'invalid_file_type' => 'Invalid file type. Please upload a valid file.',

        // Specific error messages
        'appointment_conflict' => 'This time slot is already booked.',
        'appointment_past' => 'Cannot book appointments in the past.',
        'appointment_not_found' => 'Appointment not found.',
        'appointment_already_confirmed' => 'This appointment is already confirmed.',
        'appointment_already_cancelled' => 'This appointment is already cancelled.',
        'appointment_cannot_cancel' => 'Cannot cancel this appointment.',

        'patient_not_found' => 'Patient not found.',
        'patient_already_exists' => 'A patient with this email already exists.',
        'patient_has_appointments' => 'Cannot delete patient with existing appointments.',

        'doctor_not_found' => 'Doctor not found.',
        'doctor_already_exists' => 'A doctor with this email already exists.',
        'doctor_has_appointments' => 'Cannot delete doctor with scheduled appointments.',

        'medical_record_not_found' => 'Medical record not found.',
        'medical_record_locked' => 'This medical record is locked and cannot be modified.',

        'prescription_not_found' => 'Prescription not found.',
        'prescription_expired' => 'This prescription has expired.',
        'prescription_already_dispensed' => 'This prescription has already been dispensed.',

        'certificate_not_found' => 'Medical certificate not found.',

        'invoice_not_found' => 'Invoice not found.',
        'invoice_already_paid' => 'This invoice is already paid.',
        'invoice_cannot_delete' => 'Cannot delete a paid invoice.',
        'payment_failed' => 'Payment processing failed. Please try again.',

        'document_not_found' => 'Document not found.',
        'document_access_denied' => 'You do not have access to this document.',

        'time_slot_not_available' => 'This time slot is not available.',
        'time_slot_conflict' => 'This time slot conflicts with an existing slot.',

        'inventory_item_not_found' => 'Inventory item not found.',
        'inventory_insufficient_stock' => 'Insufficient stock available.',

        'message_not_found' => 'Message not found.',
        'recipient_not_found' => 'Recipient not found.',

        'video_conference_not_found' => 'Video conference not found.',
        'video_conference_already_started' => 'This video conference has already started.',
        'video_conference_already_ended' => 'This video conference has already ended.',

        'family_member_not_found' => 'Family member not found.',

        'invalid_credentials' => 'Invalid credentials provided.',
        'account_locked' => 'Your account has been locked. Please contact support.',
        'account_inactive' => 'Your account is inactive. Please contact support.',
        'email_not_verified' => 'Please verify your email address.',

        'two_factor_invalid_code' => 'Invalid two-factor authentication code.',
        'two_factor_already_enabled' => 'Two-factor authentication is already enabled.',
        'two_factor_not_enabled' => 'Two-factor authentication is not enabled.',

        'rate_limit_exceeded' => 'Too many requests. Please slow down.',
        'session_expired' => 'Your session has expired. Please log in again.',

        'export_failed' => 'Data export failed. Please try again.',
        'import_failed' => 'Data import failed. Please check your file.',

        'gdpr_export_failed' => 'Failed to export GDPR data.',
        'gdpr_deletion_failed' => 'Failed to process deletion request.',

        // Hospitalization messages
        'hospitalization_created' => 'Hospitalization created successfully',
        'hospitalization_updated' => 'Hospitalization updated successfully',
        'hospitalization_deleted' => 'Hospitalization deleted successfully',
        'hospitalization_not_found' => 'Hospitalization not found',
        'hospitalization_discharged' => 'Patient discharged successfully. Invoice generated.',
        'hospitalization_cannot_delete_discharged' => 'Cannot delete a completed hospitalization',

        'room_status_updated' => 'Room status updated',
        'room_cannot_mark_occupied' => 'Cannot mark as occupied without hospitalization',

        // Feature/Module access messages
        'feature_not_enabled' => 'Feature not enabled',
        'module_not_enabled_facility' => 'The ":feature" module is not enabled for this facility. Contact the administrator to activate it in application settings.',
        'module_clinic_only' => 'The ":feature" module is only available for clinic facilities. Your facility is configured as a Private Practice.',

        // Privacy & GDPR messages
        'consent_updated' => 'Consent updated successfully',
        'data_export_requested' => 'Data export requested. You will receive an email with download link within 24 hours.',
        'account_deleted_success' => 'Account deleted successfully. All your data has been removed.',
        'patient_not_found_for_user' => 'Patient not found',
    ],

    // Confirm messages
    'confirm' => [
        'delete' => 'Are you sure you want to delete this :item?',
        'delete_permanent' => 'This action cannot be undone. Are you sure?',
        'cancel' => 'Are you sure you want to cancel?',
        'restore' => 'Are you sure you want to restore this :item?',
        'archive' => 'Are you sure you want to archive this :item?',

        'delete_appointment' => 'Are you sure you want to delete this appointment?',
        'cancel_appointment' => 'Are you sure you want to cancel this appointment?',
        'delete_patient' => 'Are you sure you want to delete this patient? This action cannot be undone.',
        'delete_doctor' => 'Are you sure you want to remove this doctor?',
        'delete_medical_record' => 'Are you sure you want to delete this medical record?',
        'delete_prescription' => 'Are you sure you want to delete this prescription?',
        'cancel_prescription' => 'Are you sure you want to cancel this prescription?',
        'delete_certificate' => 'Are you sure you want to delete this certificate?',
        'delete_invoice' => 'Are you sure you want to delete this invoice?',
        'cancel_invoice' => 'Are you sure you want to cancel this invoice?',
        'delete_document' => 'Are you sure you want to delete this document?',
        'delete_time_slot' => 'Are you sure you want to delete this time slot?',
        'delete_family_member' => 'Are you sure you want to remove this family member?',
        'cancel_video_conference' => 'Are you sure you want to cancel this video conference?',

        'lock_medical_record' => 'Locking a medical record prevents further editing. Continue?',
        'deactivate_doctor' => 'Are you sure you want to deactivate this doctor account?',
        'withdraw_consent' => 'Are you sure you want to withdraw this consent?',

        'logout' => 'Are you sure you want to log out?',
        'delete_account' => 'Are you sure you want to permanently delete your account? This action cannot be undone.',
        'disable_two_factor' => 'Are you sure you want to disable two-factor authentication?',
    ],

    // Warning messages
    'warning' => [
        'unsaved_changes' => 'You have unsaved changes. Are you sure you want to leave?',
        'low_stock' => 'Warning: Low stock levels detected.',
        'expired_items' => 'Warning: Some items have expired.',
        'overdue_invoices' => 'Warning: You have overdue invoices.',
        'missing_information' => 'Some required information is missing.',
        'appointment_approaching' => 'You have an appointment in :minutes minutes.',
        'prescription_expiring' => 'This prescription will expire soon.',
        'certificate_expiring' => 'This certificate will expire soon.',
        'incomplete_profile' => 'Your profile is incomplete. Please update your information.',
    ],

    // Info messages
    'info' => [
        'no_data' => 'No data available.',
        'loading' => 'Loading...',
        'processing' => 'Processing...',
        'please_wait' => 'Please wait...',
        'search_no_results' => 'No results found for your search.',
        'filter_no_results' => 'No results match your filters.',
        'empty_list' => 'The list is empty.',
        'coming_soon' => 'This feature is coming soon.',
        'maintenance_mode' => 'The system is currently under maintenance.',
        'offline_mode' => 'You are currently offline. Some features may not be available.',
    ],
];
