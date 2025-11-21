<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds indexes for columns used in Spatie QueryBuilder filters
     * to optimize filter and sort performance.
     */
    public function up(): void
    {
        // Patients - filter columns
        if (Schema::hasTable('patients')) {
            Schema::table('patients', function (Blueprint $table) {
                if (Schema::hasColumn('patients', 'gender') && ! $this->indexExists('patients', 'idx_patients_gender')) {
                    $table->index('gender', 'idx_patients_gender');
                }
                if (Schema::hasColumn('patients', 'blood_type') && ! $this->indexExists('patients', 'idx_patients_blood_type')) {
                    $table->index('blood_type', 'idx_patients_blood_type');
                }
            });
        }

        // Invoices - date filters and sorting
        if (Schema::hasTable('invoices')) {
            Schema::table('invoices', function (Blueprint $table) {
                if (Schema::hasColumn('invoices', 'issue_date') && ! $this->indexExists('invoices', 'idx_invoices_issue_date')) {
                    $table->index('issue_date', 'idx_invoices_issue_date');
                }
                if (Schema::hasColumn('invoices', 'due_date') && ! $this->indexExists('invoices', 'idx_invoices_due_date')) {
                    $table->index('due_date', 'idx_invoices_due_date');
                }
                if (Schema::hasColumn('invoices', 'total') && ! $this->indexExists('invoices', 'idx_invoices_total')) {
                    $table->index('total', 'idx_invoices_total');
                }
            });
        }

        // Medical Records - already has adequate indexes (idx_medical_records_patient_date, idx_medical_records_doctor, etc.)
        // No additional indexes needed

        // Staff - filter columns
        if (Schema::hasTable('staff')) {
            Schema::table('staff', function (Blueprint $table) {
                if (Schema::hasColumn('staff', 'department') && ! $this->indexExists('staff', 'idx_staff_department')) {
                    $table->index('department', 'idx_staff_department');
                }
                if (Schema::hasColumn('staff', 'employment_status') && ! $this->indexExists('staff', 'idx_staff_employment_status')) {
                    $table->index('employment_status', 'idx_staff_employment_status');
                }
            });
        }

        // Staff Leaves - filter columns
        if (Schema::hasTable('staff_leaves')) {
            Schema::table('staff_leaves', function (Blueprint $table) {
                if (Schema::hasColumn('staff_leaves', 'leave_type') && ! $this->indexExists('staff_leaves', 'idx_staff_leaves_type')) {
                    $table->index('leave_type', 'idx_staff_leaves_type');
                }
                if (Schema::hasColumn('staff_leaves', 'status') && ! $this->indexExists('staff_leaves', 'idx_staff_leaves_status')) {
                    $table->index('status', 'idx_staff_leaves_status');
                }
                if (Schema::hasColumn('staff_leaves', 'start_date') && ! $this->indexExists('staff_leaves', 'idx_staff_leaves_start_date')) {
                    $table->index('start_date', 'idx_staff_leaves_start_date');
                }
            });
        }

        // Staff Attendance - filter columns
        if (Schema::hasTable('staff_attendance')) {
            Schema::table('staff_attendance', function (Blueprint $table) {
                if (Schema::hasColumn('staff_attendance', 'attendance_date') && ! $this->indexExists('staff_attendance', 'idx_staff_attendance_date')) {
                    $table->index('attendance_date', 'idx_staff_attendance_date');
                }
                if (Schema::hasColumn('staff_attendance', 'status') && ! $this->indexExists('staff_attendance', 'idx_staff_attendance_status')) {
                    $table->index('status', 'idx_staff_attendance_status');
                }
            });
        }

        // Medical Inventory - filter columns
        if (Schema::hasTable('medical_inventory')) {
            Schema::table('medical_inventory', function (Blueprint $table) {
                if (Schema::hasColumn('medical_inventory', 'category') && ! $this->indexExists('medical_inventory', 'idx_medical_inventory_category')) {
                    $table->index('category', 'idx_medical_inventory_category');
                }
                if (Schema::hasColumn('medical_inventory', 'expiration_date') && ! $this->indexExists('medical_inventory', 'idx_medical_inventory_expiration')) {
                    $table->index('expiration_date', 'idx_medical_inventory_expiration');
                }
                if (Schema::hasColumn('medical_inventory', 'quantity') && ! $this->indexExists('medical_inventory', 'idx_medical_inventory_quantity')) {
                    $table->index('quantity', 'idx_medical_inventory_quantity');
                }
            });
        }

        // Prescriptions - sort columns
        if (Schema::hasTable('prescriptions')) {
            Schema::table('prescriptions', function (Blueprint $table) {
                if (Schema::hasColumn('prescriptions', 'prescribed_date') && ! $this->indexExists('prescriptions', 'idx_prescriptions_prescribed_date')) {
                    $table->index('prescribed_date', 'idx_prescriptions_prescribed_date');
                }
                if (Schema::hasColumn('prescriptions', 'status') && ! $this->indexExists('prescriptions', 'idx_prescriptions_status')) {
                    $table->index('status', 'idx_prescriptions_status');
                }
            });
        }

        // Medical Certificates - sort columns
        if (Schema::hasTable('medical_certificates')) {
            Schema::table('medical_certificates', function (Blueprint $table) {
                if (Schema::hasColumn('medical_certificates', 'issued_at') && ! $this->indexExists('medical_certificates', 'idx_medical_certificates_issued_at')) {
                    $table->index('issued_at', 'idx_medical_certificates_issued_at');
                }
                if (Schema::hasColumn('medical_certificates', 'certificate_type') && ! $this->indexExists('medical_certificates', 'idx_medical_certificates_type')) {
                    $table->index('certificate_type', 'idx_medical_certificates_type');
                }
            });
        }

        // Doctors - filter columns
        if (Schema::hasTable('doctors')) {
            Schema::table('doctors', function (Blueprint $table) {
                if (Schema::hasColumn('doctors', 'specialization_id') && ! $this->indexExists('doctors', 'idx_doctors_specialization')) {
                    $table->index('specialization_id', 'idx_doctors_specialization');
                }
            });
        }

        // Payments - filter columns
        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                if (Schema::hasColumn('payments', 'payment_method') && ! $this->indexExists('payments', 'idx_payments_method')) {
                    $table->index('payment_method', 'idx_payments_method');
                }
                if (Schema::hasColumn('payments', 'payment_date') && ! $this->indexExists('payments', 'idx_payments_date')) {
                    $table->index('payment_date', 'idx_payments_date');
                }
            });
        }

        // Access Logs - filter columns
        if (Schema::hasTable('access_logs')) {
            Schema::table('access_logs', function (Blueprint $table) {
                if (Schema::hasColumn('access_logs', 'action') && ! $this->indexExists('access_logs', 'idx_access_logs_action')) {
                    $table->index('action', 'idx_access_logs_action');
                }
                if (Schema::hasColumn('access_logs', 'entity_type') && ! $this->indexExists('access_logs', 'idx_access_logs_entity_type')) {
                    $table->index('entity_type', 'idx_access_logs_entity_type');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $indexes = [
            'patients' => ['idx_patients_gender', 'idx_patients_blood_type'],
            'invoices' => ['idx_invoices_issue_date', 'idx_invoices_due_date', 'idx_invoices_total'],
            'staff' => ['idx_staff_department', 'idx_staff_employment_status'],
            'staff_leaves' => ['idx_staff_leaves_type', 'idx_staff_leaves_status', 'idx_staff_leaves_start_date'],
            'staff_attendance' => ['idx_staff_attendance_date', 'idx_staff_attendance_status'],
            'medical_inventory' => ['idx_medical_inventory_category', 'idx_medical_inventory_expiration', 'idx_medical_inventory_quantity'],
            'prescriptions' => ['idx_prescriptions_prescribed_date', 'idx_prescriptions_status'],
            'medical_certificates' => ['idx_medical_certificates_issued_at', 'idx_medical_certificates_type'],
            'doctors' => ['idx_doctors_specialization'],
            'payments' => ['idx_payments_method', 'idx_payments_date'],
            'access_logs' => ['idx_access_logs_action', 'idx_access_logs_entity_type'],
        ];

        foreach ($indexes as $table => $tableIndexes) {
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $table) use ($tableIndexes) {
                    foreach ($tableIndexes as $indexName) {
                        try {
                            $table->dropIndex($indexName);
                        } catch (\Exception $e) {
                            // Ignore if index doesn't exist
                        }
                    }
                });
            }
        }
    }

    /**
     * Check if an index exists on a table
     */
    private function indexExists(string $table, string $indexName): bool
    {
        try {
            $driver = DB::connection()->getDriverName();

            if ($driver === 'sqlite') {
                $indexes = DB::select("SELECT name FROM sqlite_master WHERE type='index' AND tbl_name=? AND name=?", [$table, $indexName]);

                return ! empty($indexes);
            }

            // For MySQL/PostgreSQL
            $indexes = DB::select("SHOW INDEX FROM {$table} WHERE Key_name = ?", [$indexName]);

            return ! empty($indexes);
        } catch (\Exception $e) {
            return false;
        }
    }
};
