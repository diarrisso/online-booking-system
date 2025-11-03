<?php

namespace App\Services;

use App\Exports\AppointmentsExport;
use App\Exports\ConsultationsExport;
use App\Exports\DoctorsExport;
use App\Exports\InvoicesExport;
use App\Exports\PatientsExport;
use App\Exports\PrescriptionsExport;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use ZipArchive;

class DataImportExportService
{
    /**
     * Get the export class for a given model
     */
    public function getExportClass(string $model): string
    {
        return match ($model) {
            'patients' => PatientsExport::class,
            'appointments' => AppointmentsExport::class,
            'doctors' => DoctorsExport::class,
            'consultations' => ConsultationsExport::class,
            'prescriptions' => PrescriptionsExport::class,
            'invoices' => InvoicesExport::class,
            default => throw new \Exception("Export class not found for model: {$model}"),
        };
    }

    /**
     * Get the import class for a given model
     */
    public function getImportClass(string $model): string
    {
        return match ($model) {
            'patients' => \App\Imports\PatientsImport::class,
            'appointments' => \App\Imports\AppointmentsImport::class,
            'doctors' => \App\Imports\DoctorsImport::class,
            'consultations' => \App\Imports\ConsultationsImport::class,
            'prescriptions' => \App\Imports\PrescriptionsImport::class,
            'invoices' => \App\Imports\InvoicesImport::class,
            default => throw new \Exception("Import class not found for model: {$model}"),
        };
    }

    /**
     * Export a single model to Excel/CSV
     */
    public function exportModel(string $model, string $format = 'xlsx'): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $exportClass = $this->getExportClass($model);
        $filename = "{$model}_export_".now()->format('Y-m-d_His').".{$format}";

        return Excel::download(new $exportClass, $filename);
    }

    /**
     * Import data for a single model
     */
    public function importModel(string $model, $file): array
    {
        $importClass = $this->getImportClass($model);
        $import = new $importClass;

        Excel::import($import, $file);

        // Get import statistics
        $stats = method_exists($import, 'getImportStats')
            ? $import->getImportStats()
            : ['imported' => 0, 'skipped' => 0];

        // Get failures if any
        $failures = method_exists($import, 'failures') ? $import->failures() : [];

        return [
            'imported' => $stats['imported'] ?? 0,
            'skipped' => $stats['skipped'] ?? 0,
            'failures' => $failures,
        ];
    }

    /**
     * Export all models as a ZIP archive (full system backup)
     */
    public function exportAllModels(): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $timestamp = now()->format('Y-m-d-His');
        $tempDir = storage_path("app/temp/full-export-{$timestamp}");

        if (! file_exists($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $models = $this->getExportableModels();
        $exportedFiles = [];

        foreach ($models as $model) {
            try {
                $exportClass = $this->getExportClass($model);
                $filename = "{$model}.xlsx";
                $filePath = "temp/full-export-{$timestamp}/{$filename}";

                Excel::store(new $exportClass, $filePath);
                $exportedFiles[] = $filename;
            } catch (\Exception $e) {
                Log::warning("Could not export {$model}: ".$e->getMessage());
            }
        }

        // Create ZIP file
        $zipFilename = "full_backup_{$timestamp}.zip";
        $zipPath = storage_path("app/{$zipFilename}");

        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            foreach ($exportedFiles as $file) {
                $filePath = $tempDir.'/'.$file;
                if (file_exists($filePath)) {
                    $zip->addFile($filePath, $file);
                }
            }
            $zip->close();
        }

        // Clean up temp files
        array_map('unlink', glob($tempDir.'/*'));
        rmdir($tempDir);

        Log::info('Full system export completed', ['user_id' => auth()->id(), 'files' => count($exportedFiles)]);

        return response()->download($zipPath)->deleteFileAfterSend(true);
    }

    /**
     * Import all models from a ZIP archive (full system restore)
     */
    public function importAllModels($zipFile): array
    {
        $timestamp = now()->format('Y-m-d-His');
        $tempDir = storage_path("app/temp/full-import-{$timestamp}");

        try {
            // Extract ZIP
            $zip = new ZipArchive;
            if ($zip->open($zipFile->path()) === true) {
                $zip->extractTo($tempDir);
                $zip->close();
            } else {
                throw new \Exception('Could not open ZIP file');
            }

            // Import in correct order (dependencies matter!)
            $importOrder = $this->getImportOrder();
            $results = [];

            foreach ($importOrder as $model) {
                $filename = "{$model}.xlsx";
                $filepath = $tempDir.'/'.$filename;

                if (file_exists($filepath)) {
                    try {
                        $stats = $this->importModel($model, $filepath);
                        $results[$model] = $stats;
                    } catch (\Exception $e) {
                        $results[$model] = ['error' => $e->getMessage()];
                        Log::error("Import error for {$model}: ".$e->getMessage());
                    }
                }
            }

            // Clean up
            array_map('unlink', glob($tempDir.'/*'));
            rmdir($tempDir);

            Log::info('Full system import completed', ['user_id' => auth()->id(), 'results' => $results]);

            return $results;
        } catch (\Exception $e) {
            // Clean up on error
            if (file_exists($tempDir)) {
                array_map('unlink', glob($tempDir.'/*'));
                rmdir($tempDir);
            }

            throw $e;
        }
    }

    /**
     * Get template path for a model
     */
    public function getTemplatePath(string $model): string
    {
        return "templates/import_{$model}.xlsx";
    }

    /**
     * Check if template exists for a model
     */
    public function hasTemplate(string $model): bool
    {
        return Storage::disk('local')->exists($this->getTemplatePath($model));
    }

    /**
     * Get list of exportable models
     */
    protected function getExportableModels(): array
    {
        return ['patients', 'doctors', 'appointments', 'consultations', 'prescriptions', 'invoices'];
    }

    /**
     * Get import order (respecting dependencies)
     */
    protected function getImportOrder(): array
    {
        return ['patients', 'doctors', 'appointments', 'consultations', 'prescriptions', 'invoices'];
    }

    /**
     * Get available models configuration
     */
    public function getAvailableModels(): array
    {
        return [
            'patients' => [
                'label' => 'Patients',
                'exportable' => true,
                'importable' => true,
                'template_available' => $this->hasTemplate('patients'),
            ],
            'appointments' => [
                'label' => 'Rendez-vous',
                'exportable' => true,
                'importable' => true,
                'template_available' => $this->hasTemplate('appointments'),
            ],
            'doctors' => [
                'label' => 'Médecins',
                'exportable' => true,
                'importable' => true,
                'template_available' => $this->hasTemplate('doctors'),
            ],
            'consultations' => [
                'label' => 'Consultations',
                'exportable' => true,
                'importable' => true,
                'template_available' => $this->hasTemplate('consultations'),
            ],
            'prescriptions' => [
                'label' => 'Ordonnances',
                'exportable' => true,
                'importable' => true,
                'template_available' => $this->hasTemplate('prescriptions'),
            ],
            'invoices' => [
                'label' => 'Factures',
                'exportable' => true,
                'importable' => true,
                'template_available' => $this->hasTemplate('invoices'),
            ],
        ];
    }

    /**
     * Format validation failures for response
     */
    public function formatFailures($failures): array
    {
        $formatted = [];
        foreach ($failures as $failure) {
            $formatted[] = [
                'row' => $failure->row(),
                'attribute' => $failure->attribute(),
                'errors' => $failure->errors(),
                'values' => $failure->values(),
            ];
        }

        return $formatted;
    }
}
