<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DataRetentionPolicy;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DataRetentionController extends Controller
{
    public function index(Request $request)
    {
        $query = DataRetentionPolicy::query()->latest();

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('data_type', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by data type
        if ($request->has('data_type')) {
            $query->where('data_type', $request->data_type);
        }

        // Filter by status
        if ($request->has('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        $policies = $query->paginate(15)->withQueryString();

        return Inertia::render('Admin/Security/DataRetention', [
            'policies' => $policies,
            'filters' => $request->only(['search', 'data_type', 'is_active']),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Security/DataRetentionCreate');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'data_type' => 'required|in:medical_records,appointments,invoices,prescriptions,medical_certificates,documents,communications,audit_logs,consents,other',
            'description' => 'required|string|max:500',
            'retention_period_days' => 'required|integer|min:1',
            'deletion_method' => 'required|in:soft_delete,hard_delete,anonymize,archive',
            'legal_basis' => 'nullable|string',
            'responsible_role' => 'required|in:admin,data_protection_officer,system',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $validated['is_active'] ?? true;

        DataRetentionPolicy::create($validated);

        return redirect()
            ->route('admin.data-retention.index')
            ->with('success', 'Politique de rétention créée avec succès.');
    }

    public function show(DataRetentionPolicy $dataRetention)
    {
        return Inertia::render('Admin/Security/DataRetentionDetails', [
            'policy' => $dataRetention,
        ]);
    }

    public function edit(DataRetentionPolicy $dataRetention)
    {
        return Inertia::render('Admin/Security/DataRetentionEdit', [
            'policy' => $dataRetention,
        ]);
    }

    public function update(Request $request, DataRetentionPolicy $dataRetention)
    {
        $validated = $request->validate([
            'data_type' => 'required|in:medical_records,appointments,invoices,prescriptions,medical_certificates,documents,communications,audit_logs,consents,other',
            'description' => 'required|string|max:500',
            'retention_period_days' => 'required|integer|min:1',
            'deletion_method' => 'required|in:soft_delete,hard_delete,anonymize,archive',
            'legal_basis' => 'nullable|string',
            'responsible_role' => 'required|in:admin,data_protection_officer,system',
            'is_active' => 'boolean',
        ]);

        $dataRetention->update($validated);

        return redirect()
            ->route('admin.data-retention.show', $dataRetention)
            ->with('success', 'Politique de rétention mise à jour avec succès.');
    }

    public function destroy(DataRetentionPolicy $dataRetention)
    {
        $dataRetention->delete();

        return redirect()
            ->route('admin.data-retention.index')
            ->with('success', 'Politique de rétention supprimée avec succès.');
    }

    public function toggle(DataRetentionPolicy $dataRetention)
    {
        $dataRetention->update([
            'is_active' => !$dataRetention->is_active,
        ]);

        $status = $dataRetention->is_active ? 'activée' : 'désactivée';

        return redirect()
            ->route('admin.data-retention.show', $dataRetention)
            ->with('success', "Politique de rétention {$status} avec succès.");
    }

    public function execute(DataRetentionPolicy $dataRetention)
    {
        if (!$dataRetention->is_active) {
            return redirect()
                ->route('admin.data-retention.show', $dataRetention)
                ->with('error', 'Impossible d\'exécuter une politique inactive.');
        }

        // Execute the retention policy based on data type
        $deletedCount = 0;
        $cutoffDate = now()->subDays($dataRetention->retention_period_days);

        switch ($dataRetention->data_type) {
            case 'medical_records':
                $deletedCount = $this->executeForMedicalRecords($cutoffDate, $dataRetention->deletion_method);
                break;
            case 'appointments':
                $deletedCount = $this->executeForAppointments($cutoffDate, $dataRetention->deletion_method);
                break;
            case 'invoices':
                $deletedCount = $this->executeForInvoices($cutoffDate, $dataRetention->deletion_method);
                break;
            case 'prescriptions':
                $deletedCount = $this->executeForPrescriptions($cutoffDate, $dataRetention->deletion_method);
                break;
            case 'medical_certificates':
                $deletedCount = $this->executeForMedicalCertificates($cutoffDate, $dataRetention->deletion_method);
                break;
            case 'documents':
                $deletedCount = $this->executeForDocuments($cutoffDate, $dataRetention->deletion_method);
                break;
            case 'audit_logs':
                $deletedCount = $this->executeForAuditLogs($cutoffDate, $dataRetention->deletion_method);
                break;
            case 'consents':
                $deletedCount = $this->executeForConsents($cutoffDate, $dataRetention->deletion_method);
                break;
        }

        $dataRetention->update([
            'last_executed_at' => now(),
        ]);

        return redirect()
            ->route('admin.data-retention.show', $dataRetention)
            ->with('success', "Politique exécutée avec succès. {$deletedCount} enregistrement(s) traité(s).");
    }

    private function executeForMedicalRecords($cutoffDate, $method)
    {
        $query = \App\Models\MedicalRecord::where('created_at', '<', $cutoffDate);

        switch ($method) {
            case 'soft_delete':
                return $query->delete();
            case 'hard_delete':
                return $query->forceDelete();
            case 'anonymize':
                $records = $query->get();
                foreach ($records as $record) {
                    $record->update([
                        'diagnosis' => 'ANONYMISÉ',
                        'symptoms' => 'ANONYMISÉ',
                        'treatment' => 'ANONYMISÉ',
                        'notes' => 'ANONYMISÉ',
                    ]);
                }
                return $records->count();
            default:
                return 0;
        }
    }

    private function executeForAppointments($cutoffDate, $method)
    {
        $query = \App\Models\Appointment::where('created_at', '<', $cutoffDate)
            ->whereIn('status', ['completed', 'cancelled']);

        switch ($method) {
            case 'soft_delete':
                return $query->delete();
            case 'hard_delete':
                return $query->forceDelete();
            default:
                return 0;
        }
    }

    private function executeForInvoices($cutoffDate, $method)
    {
        $query = \App\Models\Invoice::where('created_at', '<', $cutoffDate)
            ->where('status', 'paid');

        switch ($method) {
            case 'soft_delete':
                return $query->delete();
            case 'hard_delete':
                return $query->forceDelete();
            case 'anonymize':
                $invoices = $query->get();
                foreach ($invoices as $invoice) {
                    $invoice->update([
                        'notes' => 'ANONYMISÉ',
                    ]);
                }
                return $invoices->count();
            default:
                return 0;
        }
    }

    private function executeForPrescriptions($cutoffDate, $method)
    {
        $query = \App\Models\Prescription::where('created_at', '<', $cutoffDate)
            ->whereIn('status', ['dispensed', 'expired', 'cancelled']);

        switch ($method) {
            case 'soft_delete':
                return $query->delete();
            case 'hard_delete':
                return $query->forceDelete();
            default:
                return 0;
        }
    }

    private function executeForMedicalCertificates($cutoffDate, $method)
    {
        $query = \App\Models\MedicalCertificate::where('created_at', '<', $cutoffDate)
            ->whereIn('status', ['expired', 'cancelled']);

        switch ($method) {
            case 'soft_delete':
                return $query->delete();
            case 'hard_delete':
                return $query->forceDelete();
            default:
                return 0;
        }
    }

    private function executeForDocuments($cutoffDate, $method)
    {
        $query = \App\Models\PatientDocument::where('created_at', '<', $cutoffDate);

        switch ($method) {
            case 'soft_delete':
                return $query->delete();
            case 'hard_delete':
                $documents = $query->get();
                foreach ($documents as $document) {
                    // Delete physical file
                    if ($document->file_path && \Storage::exists($document->file_path)) {
                        \Storage::delete($document->file_path);
                    }
                }
                return $query->forceDelete();
            default:
                return 0;
        }
    }

    private function executeForAuditLogs($cutoffDate, $method)
    {
        $query = \App\Models\AccessLog::where('created_at', '<', $cutoffDate);

        switch ($method) {
            case 'soft_delete':
                return $query->delete();
            case 'hard_delete':
                return $query->forceDelete();
            default:
                return 0;
        }
    }

    private function executeForConsents($cutoffDate, $method)
    {
        $query = \App\Models\PatientConsent::where('created_at', '<', $cutoffDate)
            ->whereIn('status', ['withdrawn', 'expired']);

        switch ($method) {
            case 'soft_delete':
                return $query->delete();
            case 'hard_delete':
                return $query->forceDelete();
            default:
                return 0;
        }
    }
}
