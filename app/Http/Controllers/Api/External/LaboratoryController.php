<?php

namespace App\Http\Controllers\Api\External;

use App\Http\Controllers\Controller;
use App\Models\LaboratoryResult;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

/**
 * API Controller for Laboratory Partners
 * Allows laboratories to submit test results
 */
class LaboratoryController extends Controller
{
    /**
     * Submit laboratory test results
     *
     * POST /api/external/laboratory/results
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function submitResults(Request $request): JsonResponse
    {
        $partner = $request->partner; // Set by middleware

        $validator = Validator::make($request->all(), [
            'patient_identifier' => 'required|string', // Insurance number or patient ID
            'reference_number' => 'required|string|unique:laboratory_results,reference_number',
            'test_type' => 'required|string',
            'test_name' => 'required|string',
            'test_date' => 'required|date',
            'result_date' => 'required|date',
            'results' => 'required|array',
            'results.*.parameter' => 'required|string',
            'results.*.value' => 'required',
            'results.*.unit' => 'nullable|string',
            'results.*.reference_range' => 'nullable|string',
            'results.*.is_abnormal' => 'boolean',
            'interpretation' => 'nullable|string',
            'comments' => 'nullable|string',
            'pdf_file' => 'nullable|file|mimes:pdf|max:5120', // Max 5MB
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        // Find patient by insurance number or ID
        $patient = Patient::where('insurance_number', $request->patient_identifier)
            ->orWhere('id', $request->patient_identifier)
            ->first();

        if (!$patient) {
            return response()->json([
                'success' => false,
                'message' => 'Patient non trouvé',
            ], 404);
        }

        // Check for critical values
        $isCritical = collect($request->results)->contains('is_abnormal', true);

        // Store PDF if provided
        $pdfPath = null;
        if ($request->hasFile('pdf_file')) {
            $pdfPath = $request->file('pdf_file')->store('laboratory-results', 'private');
        }

        // Create laboratory result
        $result = LaboratoryResult::create([
            'patient_id' => $patient->id,
            'external_partner_id' => $partner->id,
            'reference_number' => $request->reference_number,
            'test_type' => $request->test_type,
            'test_name' => $request->test_name,
            'test_date' => $request->test_date,
            'result_date' => $request->result_date,
            'status' => 'completed',
            'results' => $request->results,
            'interpretation' => $request->interpretation,
            'comments' => $request->comments,
            'pdf_path' => $pdfPath,
            'is_critical' => $isCritical,
        ]);

        // Send notification if critical
        if ($isCritical) {
            // TODO: Dispatch notification to doctor
            \Log::info('Critical lab result received', [
                'patient_id' => $patient->id,
                'reference' => $request->reference_number,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Résultats enregistrés avec succès',
            'data' => [
                'id' => $result->id,
                'reference_number' => $result->reference_number,
                'status' => $result->status,
            ],
        ], 201);
    }

    /**
     * Get result status
     *
     * GET /api/external/laboratory/results/{reference}
     */
    public function getResultStatus(Request $request, string $reference): JsonResponse
    {
        $partner = $request->partner;

        $result = LaboratoryResult::where('reference_number', $reference)
            ->where('external_partner_id', $partner->id)
            ->first();

        if (!$result) {
            return response()->json([
                'success' => false,
                'message' => 'Résultat non trouvé',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'reference_number' => $result->reference_number,
                'status' => $result->status,
                'test_date' => $result->test_date,
                'result_date' => $result->result_date,
                'is_read' => $result->is_read,
                'read_at' => $result->read_at,
            ],
        ]);
    }

    /**
     * Update result (add missing tests)
     *
     * PATCH /api/external/laboratory/results/{reference}
     */
    public function updateResult(Request $request, string $reference): JsonResponse
    {
        $partner = $request->partner;

        $result = LaboratoryResult::where('reference_number', $reference)
            ->where('external_partner_id', $partner->id)
            ->first();

        if (!$result) {
            return response()->json([
                'success' => false,
                'message' => 'Résultat non trouvé',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'additional_results' => 'required|array',
            'status' => 'in:partial,completed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        // Merge results
        $currentResults = $result->results;
        $newResults = array_merge($currentResults, $request->additional_results);

        $result->update([
            'results' => $newResults,
            'status' => $request->status ?? $result->status,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Résultat mis à jour',
            'data' => [
                'reference_number' => $result->reference_number,
                'status' => $result->status,
                'total_tests' => count($newResults),
            ],
        ]);
    }

    /**
     * Cancel result
     *
     * DELETE /api/external/laboratory/results/{reference}
     */
    public function cancelResult(Request $request, string $reference): JsonResponse
    {
        $partner = $request->partner;

        $result = LaboratoryResult::where('reference_number', $reference)
            ->where('external_partner_id', $partner->id)
            ->first();

        if (!$result) {
            return response()->json([
                'success' => false,
                'message' => 'Résultat non trouvé',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'reason' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $result->update([
            'status' => 'cancelled',
            'comments' => ($result->comments ?? '') . "\n\nAnnulé: " . $request->reason,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Résultat annulé',
        ]);
    }
}
