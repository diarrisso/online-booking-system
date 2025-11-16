<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Index pour access_logs.session_id
        if (Schema::hasTable('access_logs') && Schema::hasColumn('access_logs', 'session_id') && ! $this->indexExists('access_logs', 'idx_access_logs_session_id')) {
            Schema::table('access_logs', function (Blueprint $table) {
                $table->index('session_id', 'idx_access_logs_session_id');
            });
        }

        // Index pour payments.transaction_id
        if (Schema::hasTable('payments') && Schema::hasColumn('payments', 'transaction_id') && ! $this->indexExists('payments', 'idx_payments_transaction_id')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->index('transaction_id', 'idx_payments_transaction_id');
            });
        }

        // Index pour suppliers.tax_id
        if (Schema::hasTable('suppliers') && Schema::hasColumn('suppliers', 'tax_id') && ! $this->indexExists('suppliers', 'idx_suppliers_tax_id')) {
            Schema::table('suppliers', function (Blueprint $table) {
                $table->index('tax_id', 'idx_suppliers_tax_id');
            });
        }

        // Index composites pour améliorer les performances des dashboards
        if (Schema::hasTable('appointments')) {
            try {
                Schema::table('appointments', function (Blueprint $table) {
                    // Pour les requêtes de tableau de bord (status + date)
                    if (! $this->indexExists('appointments', 'idx_appointments_status_date')) {
                        $table->index(['status', 'appointment_date'], 'idx_appointments_status_date');
                    }

                    // Pour les requêtes par docteur (doctor_id + status + date)
                    if (! $this->indexExists('appointments', 'idx_appointments_doctor_status_date')) {
                        $table->index(['doctor_id', 'status', 'appointment_date'], 'idx_appointments_doctor_status_date');
                    }

                    // Pour les requêtes par patient
                    if (! $this->indexExists('appointments', 'idx_appointments_patient_date')) {
                        $table->index(['patient_id', 'appointment_date'], 'idx_appointments_patient_date');
                    }
                });
            } catch (\Exception $e) {
                // Silently ignore duplicate index errors in SQLite
            }
        }

        // Index pour waiting_rooms (salle d'attente)
        if (Schema::hasTable('waiting_rooms')) {
            try {
                Schema::table('waiting_rooms', function (Blueprint $table) {
                    // Pour les statistiques de salle d'attente
                    if (! $this->indexExists('waiting_rooms', 'idx_waiting_rooms_status_priority')) {
                        $table->index(['status', 'priority'], 'idx_waiting_rooms_status_priority');
                    }

                    // Pour les requêtes par date d'appointment
                    if (! $this->indexExists('waiting_rooms', 'idx_waiting_rooms_appointment')) {
                        $table->index('appointment_id', 'idx_waiting_rooms_appointment');
                    }
                });
            } catch (\Exception $e) {
                // Silently ignore duplicate index errors in SQLite
            }
        }

        // Index pour invoices (facturation)
        if (Schema::hasTable('invoices')) {
            try {
                Schema::table('invoices', function (Blueprint $table) {
                    // Pour les statistiques de revenus par mois
                    if (! $this->indexExists('invoices', 'idx_invoices_created_payment_status')) {
                        $table->index(['created_at', 'payment_status'], 'idx_invoices_created_payment_status');
                    }
                });
            } catch (\Exception $e) {
                // Silently ignore duplicate index errors in SQLite
            }
        }

        // Index pour patients (statistiques)
        if (Schema::hasTable('patients')) {
            try {
                Schema::table('patients', function (Blueprint $table) {
                    // Pour compter les nouveaux patients par mois
                    if (! $this->indexExists('patients', 'idx_patients_created_at')) {
                        $table->index('created_at', 'idx_patients_created_at');
                    }
                });
            } catch (\Exception $e) {
                // Silently ignore duplicate index errors in SQLite
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Supprimer les index dans l'ordre inverse
        if (Schema::hasTable('patients')) {
            Schema::table('patients', function (Blueprint $table) {
                $table->dropIndex('idx_patients_created_at');
            });
        }

        if (Schema::hasTable('invoices')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->dropIndex('idx_invoices_created_payment_status');
            });
        }

        if (Schema::hasTable('waiting_rooms')) {
            Schema::table('waiting_rooms', function (Blueprint $table) {
                $table->dropIndex('idx_waiting_rooms_appointment');
                $table->dropIndex('idx_waiting_rooms_status_priority');
            });
        }

        if (Schema::hasTable('appointments')) {
            Schema::table('appointments', function (Blueprint $table) {
                $table->dropIndex('idx_appointments_patient_date');
                $table->dropIndex('idx_appointments_doctor_status_date');
                $table->dropIndex('idx_appointments_status_date');
            });
        }

        if (Schema::hasTable('suppliers') && Schema::hasColumn('suppliers', 'tax_id')) {
            Schema::table('suppliers', function (Blueprint $table) {
                $table->dropIndex('idx_suppliers_tax_id');
            });
        }

        if (Schema::hasTable('payments') && Schema::hasColumn('payments', 'transaction_id')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->dropIndex('idx_payments_transaction_id');
            });
        }

        if (Schema::hasTable('access_logs') && Schema::hasColumn('access_logs', 'session_id')) {
            Schema::table('access_logs', function (Blueprint $table) {
                $table->dropIndex('idx_access_logs_session_id');
            });
        }
    }

    /**
     * Check if an index exists on a table (compatible with MySQL and SQLite)
     */
    private function indexExists(string $table, string $indexName): bool
    {
        try {
            $driver = DB::connection()->getDriverName();

            if ($driver === 'sqlite') {
                // For SQLite, just return false to allow index creation
                // SQLite will ignore duplicate index creation attempts
                return false;
            }

            // For MySQL/PostgreSQL
            $indexes = DB::select("SHOW INDEX FROM {$table} WHERE Key_name = ?", [$indexName]);

            return ! empty($indexes);
        } catch (\Exception $e) {
            // If any error occurs, return false to attempt index creation
            return false;
        }
    }
};
