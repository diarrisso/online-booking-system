<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DataImportExportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class DataExportImportController extends Controller
{
    public function __construct(
        protected DataImportExportService $service
    ) {}

    /**
     * Display the import/export interface
     */
    public function index(): Response
    {
        return Inertia::render('Admin/DataManagement/Index');
    }

    /**
     * Export ALL data (complete system backup)
     */
    public function exportAll(): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        // Security: Only admins can export all data
        if (! auth()->user()->hasRole('admin')) {
            abort(403, 'Accès refusé. Seuls les administrateurs peuvent exporter toutes les données.');
        }

        return $this->service->exportAllModels();
    }

    /**
     * Import ALL data (complete system restore)
     */
    public function importAll(Request $request): JsonResponse
    {
        // Security: Only admins can import all data
        if (! auth()->user()->hasRole('admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Accès refusé',
            ], 403);
        }

        $validated = $request->validate([
            'file' => 'required|file|mimes:zip|max:51200', // Max 50MB
        ]);

        try {
            $results = $this->service->importAllModels($request->file('file'));

            return response()->json([
                'success' => true,
                'message' => 'Import complet réussi',
                'data' => $results,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'import: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Export data to Excel/CSV
     * SECURITY: Only administrators can export data
     */
    public function export(Request $request): \Symfony\Component\HttpFoundation\BinaryFileResponse|JsonResponse
    {
        // Validate admin role
        if (! auth()->user()->hasRole('admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Accès refusé. Seuls les administrateurs peuvent exporter les données.',
            ], 403);
        }

        $validated = $request->validate([
            'model' => 'required|in:patients,appointments,doctors,consultations,prescriptions,invoices',
            'format' => 'required|in:xlsx,csv',
        ]);

        $model = $validated['model'];
        $format = $validated['format'];

        try {
            // Log export action for audit
            Log::info('Data export initiated', [
                'user_id' => auth()->id(),
                'model' => $model,
                'format' => $format,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return $this->service->exportModel($model, $format);
        } catch (\Exception $e) {
            Log::error('Export failed', [
                'model' => $model,
                'error' => $e->getMessage(),
                'user_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'export: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Import data from Excel/CSV
     * SECURITY: Only administrators can import data
     */
    public function import(Request $request): JsonResponse
    {
        // Validate admin role
        if (! auth()->user()->hasRole('admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Accès refusé. Seuls les administrateurs peuvent importer les données.',
            ], 403);
        }

        $validated = $request->validate([
            'model' => 'required|in:patients,appointments,doctors,consultations,prescriptions,invoices',
            'file' => 'required|file|mimes:xlsx,csv,xls|max:10240', // Max 10MB
        ]);

        $model = $validated['model'];
        $file = $request->file('file');

        try {
            // Log import action for audit
            Log::info('Data import initiated', [
                'user_id' => auth()->id(),
                'model' => $model,
                'filename' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'ip' => $request->ip(),
            ]);

            $stats = $this->service->importModel($model, $file);

            Log::info('Data import completed', [
                'user_id' => auth()->id(),
                'model' => $model,
                'stats' => $stats,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Import réussi',
                'data' => $stats,
            ]);
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();

            Log::warning('Import validation failed', [
                'model' => $model,
                'failures_count' => count($failures),
                'user_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreurs de validation dans le fichier',
                'errors' => $this->service->formatFailures($failures),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Import failed', [
                'model' => $model,
                'error' => $e->getMessage(),
                'user_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'import: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get export template for a model
     */
    public function downloadTemplate(Request $request): \Symfony\Component\HttpFoundation\BinaryFileResponse|JsonResponse
    {
        if (! auth()->user()->hasRole('admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Accès refusé',
            ], 403);
        }

        $validated = $request->validate([
            'model' => 'required|in:patients,appointments,doctors,consultations,prescriptions,invoices',
        ]);

        $model = $validated['model'];
        $templatePath = $this->service->getTemplatePath($model);

        if (! $this->service->hasTemplate($model)) {
            return response()->json([
                'success' => false,
                'message' => 'Modèle de fichier non trouvé',
            ], 404);
        }

        return response()->download(
            storage_path('app/'.$templatePath),
            "template_{$model}.xlsx"
        );
    }

    /**
     * Get list of available models for export/import
     */
    public function getAvailableModels(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->service->getAvailableModels(),
        ]);
    }
}
