<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\MedicalCertificate;
use App\Models\PatientDocument;
use App\Models\Prescription;
use App\Services\DocumentEncryptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function __construct(
        protected DocumentEncryptionService $encryptionService
    ) {}

    /**
     * @OA\Get(
     *     path="/documents",
     *     summary="Liste des documents du patient",
     *     tags={"Documents"},
     *     security={{"sanctum":{}}},
     *
     *     @OA\Parameter(
     *         name="category",
     *         in="query",
     *         description="Filtrer par catégorie",
     *
     *         @OA\Schema(type="string")
     *     ),
     *
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Rechercher dans les noms de fichiers",
     *
     *         @OA\Schema(type="string")
     *     ),
     *
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *
     *         @OA\Schema(type="integer", default=20)
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Liste des documents",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/PatientDocument"))
     *             )
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        $patient = $request->user()->patient;

        $query = PatientDocument::where('patient_id', $patient->id);

        // Filter by file type (category)
        if ($request->category) {
            $query->where('file_type', $request->category);
        }

        // Search
        if ($request->search) {
            $query->where('file_name', 'like', "%{$request->search}%");
        }

        $documents = $query->latest()->paginate($request->per_page ?? 20);

        return response()->json([
            'success' => true,
            'data' => $documents,
        ]);
    }

    public function show(Request $request, int $id)
    {
        $patient = $request->user()->patient;

        $document = PatientDocument::where('patient_id', $patient->id)
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $document,
        ]);
    }

    /**
     * @OA\Get(
     *     path="/documents/{id}/download",
     *     summary="Télécharger un document",
     *     tags={"Documents"},
     *     security={{"sanctum":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Fichier téléchargé (stream binaire)",
     *
     *         @OA\MediaType(
     *             mediaType="application/pdf",
     *
     *             @OA\Schema(type="string", format="binary")
     *         )
     *     ),
     *
     *     @OA\Response(response=404, description="Document non trouvé")
     * )
     */
    public function download(Request $request, int $id)
    {
        $patient = $request->user()->patient;

        $document = PatientDocument::where('patient_id', $patient->id)
            ->findOrFail($id);

        if (! Storage::exists($document->file_path)) {
            return response()->json([
                'success' => false,
                'message' => __('mobile.document.file_not_found'),
            ], 404);
        }

        // Decrypt and download the document
        return $this->encryptionService->decryptAndDownload(
            $document->file_path,
            $document->file_name,
            $document->mime_type
        );
    }

    public function prescriptions(Request $request)
    {
        $patient = $request->user()->patient;

        $prescriptions = Prescription::with(['doctor.user', 'appointment'])
            ->where('patient_id', $patient->id)
            ->latest()
            ->paginate($request->per_page ?? 20);

        return response()->json([
            'success' => true,
            'data' => $prescriptions,
        ]);
    }

    public function prescriptionDownload(Request $request, int $id)
    {
        $patient = $request->user()->patient;

        $prescription = Prescription::where('patient_id', $patient->id)
            ->findOrFail($id);

        if (! $prescription->pdf_path || ! Storage::disk('public')->exists($prescription->pdf_path)) {
            return response()->json([
                'success' => false,
                'message' => __('mobile.document.pdf_unavailable'),
            ], 404);
        }

        return Storage::disk('public')->download(
            $prescription->pdf_path,
            'ordonnance_'.$prescription->prescription_number.'.pdf'
        );
    }

    public function certificates(Request $request)
    {
        $patient = $request->user()->patient;

        $certificates = MedicalCertificate::with(['doctor.user', 'appointment'])
            ->where('patient_id', $patient->id)
            ->latest()
            ->paginate($request->per_page ?? 20);

        return response()->json([
            'success' => true,
            'data' => $certificates,
        ]);
    }

    public function certificateDownload(Request $request, int $id)
    {
        $patient = $request->user()->patient;

        $certificate = MedicalCertificate::where('patient_id', $patient->id)
            ->findOrFail($id);

        if (! $certificate->pdf_path || ! Storage::disk('public')->exists($certificate->pdf_path)) {
            return response()->json([
                'success' => false,
                'message' => __('mobile.document.pdf_unavailable'),
            ], 404);
        }

        return Storage::disk('public')->download(
            $certificate->pdf_path,
            'certificat_'.$certificate->certificate_number.'.pdf'
        );
    }

    public function invoices(Request $request)
    {
        $patient = $request->user()->patient;

        $invoices = Invoice::with(['patient.user', 'appointment', 'payments'])
            ->where('patient_id', $patient->id)
            ->latest()
            ->paginate($request->per_page ?? 20);

        return response()->json([
            'success' => true,
            'data' => $invoices,
        ]);
    }

    public function invoiceDownload(Request $request, int $id)
    {
        $patient = $request->user()->patient;

        $invoice = Invoice::where('patient_id', $patient->id)
            ->findOrFail($id);

        if (! $invoice->pdf_path || ! Storage::disk('public')->exists($invoice->pdf_path)) {
            return response()->json([
                'success' => false,
                'message' => __('mobile.document.pdf_unavailable'),
            ], 404);
        }

        return Storage::disk('public')->download(
            $invoice->pdf_path,
            'facture_'.$invoice->invoice_number.'.pdf'
        );
    }

    public function statistics(Request $request)
    {
        $patient = $request->user()->patient;

        $stats = [
            'total_documents' => PatientDocument::where('patient_id', $patient->id)->count(),
            'total_prescriptions' => Prescription::where('patient_id', $patient->id)->count(),
            'total_certificates' => MedicalCertificate::where('patient_id', $patient->id)->count(),
            'total_invoices' => Invoice::where('patient_id', $patient->id)->count(),
            'pending_invoices' => Invoice::where('patient_id', $patient->id)
                ->where('status', 'pending')
                ->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats,
        ]);
    }
}
