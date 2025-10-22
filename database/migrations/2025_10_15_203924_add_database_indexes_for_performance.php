<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Check if an index exists on a table (works with both MySQL and SQLite).
     */
    private function indexExists(string $table, string $indexName): bool
    {
        $connection = Schema::getConnection();
        $driverName = $connection->getDriverName();

        try {
            if ($driverName === 'sqlite') {
                // SQLite: Query sqlite_master table
                $exists = $connection->select(
                    "SELECT COUNT(*) as count FROM sqlite_master
                     WHERE type = 'index' AND name = ?",
                    [$indexName]
                );

                return $exists[0]->count > 0;
            } else {
                // MySQL/PostgreSQL: Query information_schema
                $database = $connection->getDatabaseName();
                $exists = $connection->select(
                    'SELECT COUNT(*) as count FROM information_schema.statistics
                     WHERE table_schema = ? AND table_name = ? AND index_name = ?',
                    [$database, $table, $indexName]
                );

                return $exists[0]->count > 0;
            }
        } catch (\Exception $e) {
            // If we can't check, assume it doesn't exist and let Laravel handle duplicate errors
            return false;
        }
    }

    public function up(): void
    {
        // Appointments indexes
        Schema::table('appointments', function (Blueprint $table) {
            // Only add index if it doesn't exist (appointments_date_index already exists from another migration)
            if (! $this->indexExists('appointments', 'idx_appointments_date') && ! $this->indexExists('appointments', 'appointments_date_index')) {
                $table->index('appointment_date', 'idx_appointments_date');
            }
            if (! $this->indexExists('appointments', 'idx_appointments_status')) {
                $table->index('status', 'idx_appointments_status');
            }
            if (! $this->indexExists('appointments', 'idx_appointments_patient_date')) {
                $table->index(['patient_id', 'appointment_date'], 'idx_appointments_patient_date');
            }
            // Note: appointments table doesn't have doctor_id column yet
            // $table->index(['doctor_id', 'appointment_date'], 'idx_appointments_doctor_date');
            if (! $this->indexExists('appointments', 'idx_appointments_date_status')) {
                $table->index(['appointment_date', 'status'], 'idx_appointments_date_status');
            }
        });

        // Patients indexes
        Schema::table('patients', function (Blueprint $table) {
            if (! $this->indexExists('patients', 'idx_patients_user')) {
                $table->index('user_id', 'idx_patients_user');
            }
            if (! $this->indexExists('patients', 'idx_patients_created')) {
                $table->index('created_at', 'idx_patients_created');
            }
        });

        // Medical Records indexes
        Schema::table('medical_records', function (Blueprint $table) {
            $table->index('patient_id', 'idx_medical_records_patient');
            $table->index('doctor_id', 'idx_medical_records_doctor');
            $table->index('created_at', 'idx_medical_records_date');
            $table->index(['patient_id', 'created_at'], 'idx_medical_records_patient_date');
        });

        // Invoices indexes
        Schema::table('invoices', function (Blueprint $table) {
            $table->index('patient_id', 'idx_invoices_patient');
            $table->index('payment_status', 'idx_invoices_status');
            $table->index('issue_date', 'idx_invoices_issue_date');
            $table->index('due_date', 'idx_invoices_due_date');
            $table->index(['patient_id', 'payment_status'], 'idx_invoices_patient_status');
            $table->index(['payment_status', 'due_date'], 'idx_invoices_status_due');
        });

        // Prescriptions indexes
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->index('patient_id', 'idx_prescriptions_patient');
            $table->index('doctor_id', 'idx_prescriptions_doctor');
            $table->index('prescription_date', 'idx_prescriptions_date');
            $table->index(['patient_id', 'prescription_date'], 'idx_prescriptions_patient_date');
        });

        // Medical Certificates indexes
        Schema::table('medical_certificates', function (Blueprint $table) {
            $table->index('patient_id', 'idx_certificates_patient');
            $table->index('doctor_id', 'idx_certificates_doctor');
            $table->index('issue_date', 'idx_certificates_issue_date');
            $table->index('certificate_type', 'idx_certificates_type');
        });

        // Waiting Room indexes
        Schema::table('waiting_rooms', function (Blueprint $table) {
            $table->index('status', 'idx_waiting_room_status');
            $table->index('priority', 'idx_waiting_room_priority');
            $table->index('checked_in_at', 'idx_waiting_room_checked_in');
            $table->index(['status', 'priority'], 'idx_waiting_room_status_priority');
            $table->index(['doctor_id', 'status'], 'idx_waiting_room_doctor_status');
        });

        // Payments indexes
        Schema::table('payments', function (Blueprint $table) {
            $table->index('invoice_id', 'idx_payments_invoice');
            $table->index('payment_date', 'idx_payments_date');
            $table->index('status', 'idx_payments_status');
            $table->index('payment_method', 'idx_payments_method');
        });

        // Patient Documents indexes
        Schema::table('patient_documents', function (Blueprint $table) {
            $table->index('patient_id', 'idx_patient_documents_patient');
            $table->index('file_type', 'idx_patient_documents_file_type');
            $table->index('document_date', 'idx_patient_documents_document_date');
            $table->index(['patient_id', 'file_type'], 'idx_patient_documents_patient_type');
        });

        // Medical Inventory indexes
        Schema::table('medical_inventory_items', function (Blueprint $table) {
            $table->index('category', 'idx_inventory_category');
            $table->index('expiration_date', 'idx_inventory_expiry');
            $table->index('quantity', 'idx_inventory_quantity');
            $table->index(['quantity', 'minimum_stock'], 'idx_inventory_stock_alert');
        });

        // Access Logs indexes (GDPR)
        Schema::table('access_logs', function (Blueprint $table) {
            $table->index('user_id', 'idx_access_logs_user');
            $table->index('resource_type', 'idx_access_logs_resource_type');
            $table->index('accessed_at', 'idx_access_logs_accessed_at');
            $table->index(['user_id', 'accessed_at'], 'idx_access_logs_user_date');
        });

        // Users indexes
        Schema::table('users', function (Blueprint $table) {
            $table->index('email', 'idx_users_email');
            $table->index('created_at', 'idx_users_created');
        });

        // Recurring Invoices indexes
        Schema::table('recurring_invoices', function (Blueprint $table) {
            $table->index('status', 'idx_recurring_invoices_status');
            $table->index('next_generation_date', 'idx_recurring_invoices_next_date');
            $table->index(['status', 'next_generation_date'], 'idx_recurring_invoices_status_date');
        });
    }

    public function down(): void
    {
        // Appointments
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropIndex('idx_appointments_date');
            $table->dropIndex('idx_appointments_status');
            $table->dropIndex('idx_appointments_patient_date');
            // Note: this index was never created
            // $table->dropIndex('idx_appointments_doctor_date');
            $table->dropIndex('idx_appointments_date_status');
        });

        // Patients
        Schema::table('patients', function (Blueprint $table) {
            $table->dropIndex('idx_patients_user');
            $table->dropIndex('idx_patients_created');
        });

        // Medical Records
        Schema::table('medical_records', function (Blueprint $table) {
            $table->dropIndex('idx_medical_records_patient');
            $table->dropIndex('idx_medical_records_doctor');
            $table->dropIndex('idx_medical_records_date');
            $table->dropIndex('idx_medical_records_patient_date');
        });

        // Invoices
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropIndex('idx_invoices_patient');
            $table->dropIndex('idx_invoices_status');
            $table->dropIndex('idx_invoices_issue_date');
            $table->dropIndex('idx_invoices_due_date');
            $table->dropIndex('idx_invoices_patient_status');
            $table->dropIndex('idx_invoices_status_due');
        });

        // Prescriptions
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->dropIndex('idx_prescriptions_patient');
            $table->dropIndex('idx_prescriptions_doctor');
            $table->dropIndex('idx_prescriptions_date');
            $table->dropIndex('idx_prescriptions_patient_date');
        });

        // Medical Certificates
        Schema::table('medical_certificates', function (Blueprint $table) {
            $table->dropIndex('idx_certificates_patient');
            $table->dropIndex('idx_certificates_doctor');
            $table->dropIndex('idx_certificates_issue_date');
            $table->dropIndex('idx_certificates_type');
        });

        // Waiting Room
        Schema::table('waiting_rooms', function (Blueprint $table) {
            $table->dropIndex('idx_waiting_room_status');
            $table->dropIndex('idx_waiting_room_priority');
            $table->dropIndex('idx_waiting_room_checked_in');
            $table->dropIndex('idx_waiting_room_status_priority');
            $table->dropIndex('idx_waiting_room_doctor_status');
        });

        // Payments
        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex('idx_payments_invoice');
            $table->dropIndex('idx_payments_date');
            $table->dropIndex('idx_payments_status');
            $table->dropIndex('idx_payments_method');
        });

        // Patient Documents
        Schema::table('patient_documents', function (Blueprint $table) {
            $table->dropIndex('idx_patient_documents_patient');
            $table->dropIndex('idx_patient_documents_category');
            $table->dropIndex('idx_patient_documents_upload_date');
            $table->dropIndex('idx_patient_documents_patient_category');
        });

        // Medical Inventory
        Schema::table('medical_inventory_items', function (Blueprint $table) {
            $table->dropIndex('idx_inventory_category');
            $table->dropIndex('idx_inventory_expiry');
            $table->dropIndex('idx_inventory_quantity');
            $table->dropIndex('idx_inventory_stock_alert');
        });

        // Access Logs
        Schema::table('access_logs', function (Blueprint $table) {
            $table->dropIndex('idx_access_logs_user');
            $table->dropIndex('idx_access_logs_resource_type');
            $table->dropIndex('idx_access_logs_accessed_at');
            $table->dropIndex('idx_access_logs_user_date');
        });

        // Users
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('idx_users_email');
            $table->dropIndex('idx_users_created');
        });

        // Recurring Invoices
        Schema::table('recurring_invoices', function (Blueprint $table) {
            $table->dropIndex('idx_recurring_invoices_status');
            $table->dropIndex('idx_recurring_invoices_next_date');
            $table->dropIndex('idx_recurring_invoices_status_date');
        });
    }
};
