<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\DocumentUploadedNotification;
use App\Models\Patient;
use App\Models\PatientDocument;
use App\Services\DocumentEncryptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class PatientDocumentController extends Controller
{
    public function __construct(
        protected DocumentEncryptionService $encryptionService
    ) {}

    /**
     * Display a listing of ALL documents (all patients)
     */
    public function indexAll(Request $request): Response
    {
        $query = PatientDocument::with(['patient.user', 'uploadedBy'])
            ->orderBy('created_at', 'desc');

        // Filter by patient
        if ($request->patient_id) {
            $query->where('patient_id', $request->patient_id);
        }

        // Filter by file type
        if ($request->file_type) {
            $query->where('file_type', $request->file_type);
        }

        // Search by title or description
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                    ->orWhere('description', 'like', "%{$request->search}%")
                    ->orWhere('file_name', 'like', "%{$request->search}%");
            });
        }

        $documents = $query->paginate(15);

        return Inertia::render('Admin/Documents/Index', [
            'documents' => $documents,
            'filters' => $request->only(['patient_id', 'file_type', 'search']),
            'patients' => Patient::with('user')->get(),
            'fileTypes' => PatientDocument::getFileTypes(),
        ]);
    }

    /**
     * Display a listing of documents for a specific patient
     */
    public function index(int $patientId): Response
    {
        $patient = Patient::with('user')->findOrFail($patientId);

        $documents = PatientDocument::where('patient_id', $patientId)
            ->with('uploadedBy')
            ->orderBy('document_date', 'desc')
            ->paginate(15);

        return Inertia::render('Admin/Patients/Documents', [
            'patient' => $patient,
            'documents' => $documents,
            'fileTypes' => PatientDocument::getFileTypes(),
        ]);
    }

    /**
     * Store a document uploaded by admin for a patient
     */
    public function store(Request $request, int $patientId): JsonResponse
    {
        $request->validate([
            'file' => 'required|file|max:20480|mimes:pdf,jpg,jpeg,png,doc,docx', // 20MB max for admin
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file_type' => 'required|in:'.implode(',', array_keys(PatientDocument::getFileTypes())),
            'document_date' => 'nullable|date',
            'is_shared_with_patient' => 'boolean',
        ]);

        $patient = Patient::findOrFail($patientId);

        DB::beginTransaction();

        try {
            $file = $request->file('file');

            // Encrypt and store the document
            $encryptedData = $this->encryptionService->encryptAndStore($file, 'patient_documents');

            $document = PatientDocument::create([
                'patient_id' => $patient->id,
                'uploaded_by' => Auth::id(),
                'title' => $request->title,
                'description' => $request->description,
                'file_name' => $encryptedData['original_name'],
                'file_path' => $encryptedData['path'],
                'file_type' => $request->file_type,
                'mime_type' => $encryptedData['mime_type'],
                'file_size' => $encryptedData['size'],
                'document_date' => $request->document_date ?? now(),
                'is_shared_with_patient' => $request->boolean('is_shared_with_patient', true),
                'is_encrypted' => true,
                'encryption_algorithm' => 'AES-256-CBC',
                'encrypted_at' => now(),
            ]);

            DB::commit();

            Log::info('Document uploaded by admin for patient', [
                'document_id' => $document->id,
                'patient_id' => $patient->id,
                'admin_id' => Auth::id(),
            ]);

            // Send notification email to patient if document is shared
            if ($document->is_shared_with_patient) {
                try {
                    $patientEmail = $patient->email ?? $patient->user->email;
                    if ($patientEmail) {
                        Mail::to($patientEmail)->send(new DocumentUploadedNotification($document, $patient));

                        Log::info('Document upload notification sent', [
                            'document_id' => $document->id,
                            'patient_email' => $patientEmail,
                        ]);
                    }
                } catch (\Exception $e) {
                    Log::error('Failed to send document upload notification', [
                        'document_id' => $document->id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Document uploaded successfully',
                'document' => $document->load('uploadedBy'),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            // Delete uploaded encrypted file if database insert failed
            if (isset($encryptedData['path']) && Storage::exists($encryptedData['path'])) {
                Storage::delete($encryptedData['path']);
            }

            Log::error('Failed to upload document (admin)', [
                'error' => $e->getMessage(),
                'patient_id' => $patientId,
                'admin_id' => Auth::id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to upload document: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update document visibility
     */
    public function updateVisibility(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'is_shared_with_patient' => 'required|boolean',
        ]);

        try {
            $document = PatientDocument::findOrFail($id);
            $document->update([
                'is_shared_with_patient' => $request->is_shared_with_patient,
            ]);

            Log::info('Document visibility updated', [
                'document_id' => $id,
                'is_shared' => $request->is_shared_with_patient,
                'admin_id' => Auth::id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Document visibility updated',
                'document' => $document,
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to update document visibility', [
                'document_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update visibility',
            ], 500);
        }
    }

    /**
     * Download a document
     *
     * @return \Symfony\Component\HttpFoundation\StreamedResponse|JsonResponse
     */
    public function download(int $id)
    {
        try {
            $document = PatientDocument::findOrFail($id);

            // Check if file exists
            if (! Storage::exists($document->file_path)) {
                return response()->json([
                    'success' => false,
                    'message' => 'File not found',
                ], 404);
            }

            Log::info('Document downloaded', [
                'document_id' => $id,
                'user_id' => Auth::id(),
            ]);

            // Decrypt and download the document
            return $this->encryptionService->decryptAndDownload(
                $document->file_path,
                $document->file_name,
                $document->mime_type
            );

        } catch (\Exception $e) {
            Log::error('Failed to download document', [
                'document_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to download document',
            ], 500);
        }
    }

    /**
     * View/preview a document (inline display)
     *
     * @return \Symfony\Component\HttpFoundation\StreamedResponse|JsonResponse
     */
    public function view(int $id)
    {
        try {
            $document = PatientDocument::findOrFail($id);

            // Check if file exists
            if (! Storage::exists($document->file_path)) {
                return response()->json([
                    'success' => false,
                    'message' => 'File not found',
                ], 404);
            }

            Log::info('Document viewed', [
                'document_id' => $id,
                'user_id' => Auth::id(),
            ]);

            // Decrypt and display inline
            return $this->encryptionService->decryptAndView(
                $document->file_path,
                $document->mime_type
            );

        } catch (\Exception $e) {
            Log::error('Failed to view document', [
                'document_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to view document',
            ], 500);
        }
    }

    /**
     * Delete a document (admin can force delete)
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $document = PatientDocument::findOrFail($id);

            // Delete physical file
            if (Storage::disk('private')->exists($document->file_path)) {
                Storage::disk('private')->delete($document->file_path);
            }

            // Soft delete from database
            $document->delete();

            Log::info('Document deleted by admin', [
                'document_id' => $id,
                'admin_id' => Auth::id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Document deleted successfully',
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to delete document (admin)', [
                'document_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete document',
            ], 500);
        }
    }

    /**
     * Bulk upload documents
     */
    public function bulkUpload(Request $request, int $patientId): JsonResponse
    {
        $request->validate([
            'files.*' => 'required|file|max:20480|mimes:pdf,jpg,jpeg,png,doc,docx',
            'file_type' => 'required|in:'.implode(',', array_keys(PatientDocument::getFileTypes())),
            'is_shared_with_patient' => 'boolean',
        ]);

        $patient = Patient::findOrFail($patientId);
        $files = $request->file('files');

        if (! $files || count($files) === 0) {
            return response()->json([
                'success' => false,
                'message' => 'No files provided',
            ], 422);
        }

        DB::beginTransaction();

        try {
            $uploaded = [];

            foreach ($files as $file) {
                // Encrypt and store each document
                $encryptedData = $this->encryptionService->encryptAndStore($file, 'patient_documents');

                $document = PatientDocument::create([
                    'patient_id' => $patient->id,
                    'uploaded_by' => Auth::id(),
                    'title' => $file->getClientOriginalName(),
                    'description' => 'Uploaded by '.Auth::user()->name,
                    'file_name' => $encryptedData['original_name'],
                    'file_path' => $encryptedData['path'],
                    'file_type' => $request->file_type,
                    'mime_type' => $encryptedData['mime_type'],
                    'file_size' => $encryptedData['size'],
                    'document_date' => now(),
                    'is_shared_with_patient' => $request->boolean('is_shared_with_patient', true),
                    'is_encrypted' => true,
                    'encryption_algorithm' => 'AES-256-CBC',
                    'encrypted_at' => now(),
                ]);

                $uploaded[] = $document;
            }

            DB::commit();

            Log::info('Bulk documents uploaded', [
                'count' => count($uploaded),
                'patient_id' => $patientId,
                'admin_id' => Auth::id(),
            ]);

            // Send notification email to patient if at least one document is shared
            $sharedDocumentsCount = collect($uploaded)->where('is_shared_with_patient', true)->count();
            if ($sharedDocumentsCount > 0) {
                try {
                    $patientEmail = $patient->email ?? $patient->user->email;
                    if ($patientEmail) {
                        // Send notification for the first document (representative)
                        Mail::to($patientEmail)->send(new DocumentUploadedNotification($uploaded[0], $patient));

                        Log::info('Bulk document upload notification sent', [
                            'documents_count' => $sharedDocumentsCount,
                            'patient_email' => $patientEmail,
                        ]);
                    }
                } catch (\Exception $e) {
                    Log::error('Failed to send bulk document upload notification', [
                        'patient_id' => $patientId,
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => count($uploaded).' documents uploaded successfully',
                'documents' => $uploaded,
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to bulk upload documents', [
                'error' => $e->getMessage(),
                'patient_id' => $patientId,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to upload documents: '.$e->getMessage(),
            ], 500);
        }
    }
}
