<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\PatientDocument;
use App\Services\DocumentEncryptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PatientDocumentController extends Controller
{
    public function __construct(
        protected DocumentEncryptionService $encryptionService
    ) {}

    /**
     * Display a listing of documents for a patient
     */
    public function index(Request $request): JsonResponse
    {
        $user = Auth::user();

        // Get patient for current user
        $patient = Patient::where('user_id', $user->id)
            ->where('relation', 'self')
            ->first();

        if (! $patient) {
            return response()->json([
                'success' => false,
                'message' => 'Patient profile not found',
            ], 404);
        }

        $query = PatientDocument::where('patient_id', $patient->id)
            ->where('is_shared_with_patient', true)
            ->with('uploadedBy');

        // Filter by file type
        if ($request->has('type') && $request->type !== 'all') {
            $query->where('file_type', $request->type);
        }

        // Search by title or description
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Order by date
        $documents = $query->orderBy('document_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'documents' => $documents,
            'file_types' => PatientDocument::getFileTypes(),
        ]);
    }

    /**
     * Store a newly uploaded document
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'file' => 'required|file|max:10240|mimes:pdf,jpg,jpeg,png,doc,docx', // 10MB max
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file_type' => 'required|in:'.implode(',', array_keys(PatientDocument::getFileTypes())),
            'document_date' => 'nullable|date',
        ]);

        $user = Auth::user();

        $patient = Patient::where('user_id', $user->id)
            ->where('relation', 'self')
            ->first();

        if (! $patient) {
            return response()->json([
                'success' => false,
                'message' => 'Patient profile not found',
            ], 404);
        }

        DB::beginTransaction();

        try {
            $file = $request->file('file');

            // Encrypt and store the document
            $encryptedData = $this->encryptionService->encryptAndStore($file, 'patient_documents');

            $document = PatientDocument::create([
                'patient_id' => $patient->id,
                'uploaded_by' => $user->id,
                'title' => $request->title,
                'description' => $request->description,
                'file_name' => $encryptedData['original_name'],
                'file_path' => $encryptedData['path'],
                'file_type' => $request->file_type,
                'mime_type' => $encryptedData['mime_type'],
                'file_size' => $encryptedData['size'],
                'document_date' => $request->document_date ?? now(),
                'is_shared_with_patient' => true,
                'is_encrypted' => true,
                'encryption_algorithm' => 'AES-256-CBC',
                'encrypted_at' => now(),
            ]);

            DB::commit();

            Log::info('Document uploaded successfully', [
                'document_id' => $document->id,
                'patient_id' => $patient->id,
                'user_id' => $user->id,
            ]);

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

            Log::error('Failed to upload document', [
                'error' => $e->getMessage(),
                'patient_id' => $patient->id ?? null,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to upload document: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified document metadata
     */
    public function show(int $id): JsonResponse
    {
        $user = Auth::user();

        $document = PatientDocument::with(['patient', 'uploadedBy'])
            ->findOrFail($id);

        // Check if user owns this document
        if ($document->patient->user_id !== $user->id && ! $user->hasRole('admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this document',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'document' => $document,
        ]);
    }

    /**
     * Download the specified document
     */
    public function download(int $id): StreamedResponse|JsonResponse
    {
        $user = Auth::user();

        $document = PatientDocument::with('patient')->findOrFail($id);

        // Check if user owns this document or if it's shared
        if ($document->patient->user_id !== $user->id && ! $user->hasRole('admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this document',
            ], 403);
        }

        if (! Storage::exists($document->file_path)) {
            return response()->json([
                'success' => false,
                'message' => 'File not found',
            ], 404);
        }

        Log::info('Document downloaded', [
            'document_id' => $document->id,
            'user_id' => $user->id,
        ]);

        // Decrypt and download the document
        return $this->encryptionService->decryptAndDownload(
            $document->file_path,
            $document->file_name,
            $document->mime_type
        );
    }

    /**
     * Delete the specified document
     */
    public function destroy(int $id): JsonResponse
    {
        $user = Auth::user();

        $document = PatientDocument::with('patient')->findOrFail($id);

        // Check if user owns this document
        if ($document->patient->user_id !== $user->id && ! $user->hasRole('admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to delete this document',
            ], 403);
        }

        try {
            // Soft delete (keeps file)
            $document->delete();

            Log::info('Document deleted', [
                'document_id' => $document->id,
                'user_id' => $user->id,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Document deleted successfully',
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to delete document', [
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
     * Get document statistics for a patient
     */
    public function statistics(): JsonResponse
    {
        $user = Auth::user();

        $patient = Patient::where('user_id', $user->id)
            ->where('relation', 'self')
            ->first();

        if (! $patient) {
            return response()->json([
                'success' => false,
                'message' => 'Patient profile not found',
            ], 404);
        }

        $stats = DB::table('patient_documents')
            ->where('patient_id', $patient->id)
            ->whereNull('deleted_at')
            ->select('file_type', DB::raw('count(*) as count'))
            ->groupBy('file_type')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->file_type => $item->count];
            });

        $totalSize = PatientDocument::where('patient_id', $patient->id)
            ->sum('file_size');

        return response()->json([
            'success' => true,
            'statistics' => [
                'total_documents' => $stats->sum(),
                'by_type' => $stats,
                'total_size' => $totalSize,
                'total_size_human' => $this->formatBytes($totalSize),
            ],
        ]);
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes(int $bytes): string
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2).' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2).' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2).' KB';
        } else {
            return $bytes.' bytes';
        }
    }
}
