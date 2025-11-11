<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Setting;
use App\Services\AI\MedicalAIAgent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class MedicalAIController extends Controller
{
    public function __construct(
        private MedicalAIAgent $aiAgent
    ) {
        //
    }

    /**
     * Display the Medical AI dashboard
     */
    public function index()
    {
        $patients = Patient::with(['user'])
            ->latest()
            ->take(50)
            ->get()
            ->map(fn ($patient) => [
                'id' => $patient->id,
                'first_name' => $patient->first_name,
                'last_name' => $patient->last_name,
                'email' => $patient->user?->email,
                'date_of_birth' => $patient->date_of_birth?->format('Y-m-d'),
                'age' => $patient->date_of_birth?->age,
            ]);

        return Inertia::render('Admin/MedicalAI/Index', [
            'patients' => $patients,
            'ai_enabled' => Setting::get('ai_enabled', config('ai.enabled', false)),
            'ai_provider' => Setting::get('ai_provider', config('ai.provider', 'openai')),
            'ai_model' => Setting::get('ai_model', config('ai.model', 'gpt-4-turbo-preview')),
        ]);
    }

    /**
     * Analyze patient record
     */
    public function analyzePatient(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
        ]);

        if (! Setting::get('ai_enabled', config('ai.enabled', false))) {
            return response()->json([
                'error' => 'AI features are disabled. Enable them in Settings → IA',
            ], 403);
        }

        $patient = Patient::findOrFail($request->patient_id);

        try {
            $analysis = $this->aiAgent->analyzePatientRecord($patient);

            // Log AI usage
            Log::info('AI Patient Analysis', [
                'patient_id' => $patient->id,
                'provider' => config('ai.provider'),
                'model' => config('ai.model'),
            ]);

            return response()->json([
                'success' => true,
                'patient' => [
                    'id' => $patient->id,
                    'name' => "{$patient->first_name} {$patient->last_name}",
                ],
                'analysis' => $analysis,
            ]);
        } catch (\Exception $e) {
            Log::error('AI Analysis Failed', [
                'patient_id' => $patient->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'error' => 'Failed to analyze patient: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Generate medical report
     */
    public function generateReport(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'type' => 'required|in:comprehensive,summary,evolution',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        if (! Setting::get('ai_enabled', config('ai.enabled', false))) {
            return response()->json([
                'error' => 'AI features are disabled. Enable them in Settings → IA',
            ], 403);
        }

        $patient = Patient::findOrFail($request->patient_id);

        try {
            $report = $this->aiAgent->generateMedicalReport($patient, [
                'type' => $request->type,
                'start_date' => $request->start_date ? now()->parse($request->start_date) : null,
                'end_date' => $request->end_date ? now()->parse($request->end_date) : null,
            ]);

            Log::info('AI Medical Report Generated', [
                'patient_id' => $patient->id,
                'report_type' => $request->type,
            ]);

            return response()->json([
                'success' => true,
                'patient' => [
                    'id' => $patient->id,
                    'name' => "{$patient->first_name} {$patient->last_name}",
                ],
                'report' => $report,
                'generated_at' => now()->toIso8601String(),
            ]);
        } catch (\Exception $e) {
            Log::error('AI Report Generation Failed', [
                'patient_id' => $patient->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'error' => 'Failed to generate report: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Detect drug interactions
     */
    public function detectInteractions(Request $request)
    {
        $request->validate([
            'medications' => 'required|array|min:2',
            'medications.*.name' => 'required|string',
        ]);

        if (! Setting::get('ai_enabled', config('ai.enabled', false))) {
            return response()->json([
                'error' => 'AI features are disabled. Enable them in Settings → IA',
            ], 403);
        }

        try {
            $interactions = $this->aiAgent->detectDrugInteractions($request->medications);

            Log::info('AI Drug Interaction Check', [
                'medications_count' => count($request->medications),
            ]);

            return response()->json([
                'success' => true,
                'medications' => $request->medications,
                'interactions' => $interactions,
            ]);
        } catch (\Exception $e) {
            Log::error('AI Drug Interaction Check Failed', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'error' => 'Failed to detect interactions: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Suggest diagnostic based on symptoms
     */
    public function suggestDiagnostic(Request $request)
    {
        $request->validate([
            'symptoms' => 'required|string|min:10',
            'patient_history' => 'nullable|array',
        ]);

        if (! Setting::get('ai_enabled', config('ai.enabled', false))) {
            return response()->json([
                'error' => 'AI features are disabled. Enable them in Settings → IA',
            ], 403);
        }

        try {
            $suggestions = $this->aiAgent->suggestDiagnostic(
                $request->symptoms,
                $request->patient_history ?? []
            );

            Log::info('AI Diagnostic Suggestion', [
                'symptoms_length' => strlen($request->symptoms),
            ]);

            return response()->json([
                'success' => true,
                'symptoms' => $request->symptoms,
                'suggestions' => $suggestions,
            ]);
        } catch (\Exception $e) {
            Log::error('AI Diagnostic Suggestion Failed', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'error' => 'Failed to suggest diagnostic: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Generate handover summary
     */
    public function generateHandover(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'purpose' => 'required|in:referral,transfer',
        ]);

        if (! Setting::get('ai_enabled', config('ai.enabled', false))) {
            return response()->json([
                'error' => 'AI features are disabled. Enable them in Settings → IA',
            ], 403);
        }

        $patient = Patient::findOrFail($request->patient_id);

        try {
            $summary = $this->aiAgent->generateHandoverSummary($patient, $request->purpose);

            Log::info('AI Handover Summary Generated', [
                'patient_id' => $patient->id,
                'purpose' => $request->purpose,
            ]);

            return response()->json([
                'success' => true,
                'patient' => [
                    'id' => $patient->id,
                    'name' => "{$patient->first_name} {$patient->last_name}",
                ],
                'summary' => $summary,
                'purpose' => $request->purpose,
            ]);
        } catch (\Exception $e) {
            Log::error('AI Handover Summary Failed', [
                'patient_id' => $patient->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'error' => 'Failed to generate handover: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Analyze trends for a specific parameter
     */
    public function analyzeTrends(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'parameter' => 'required|string',
        ]);

        if (! Setting::get('ai_enabled', config('ai.enabled', false))) {
            return response()->json([
                'error' => 'AI features are disabled. Enable them in Settings → IA',
            ], 403);
        }

        $patient = Patient::findOrFail($request->patient_id);

        try {
            $trends = $this->aiAgent->analyzeTrends($patient, $request->parameter);

            Log::info('AI Trend Analysis', [
                'patient_id' => $patient->id,
                'parameter' => $request->parameter,
            ]);

            return response()->json([
                'success' => true,
                'patient' => [
                    'id' => $patient->id,
                    'name' => "{$patient->first_name} {$patient->last_name}",
                ],
                'parameter' => $request->parameter,
                'trends' => $trends,
            ]);
        } catch (\Exception $e) {
            Log::error('AI Trend Analysis Failed', [
                'patient_id' => $patient->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'error' => 'Failed to analyze trends: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get AI usage statistics
     */
    public function statistics()
    {
        // This would query AI usage logs and return statistics
        // For now, return placeholder data
        return response()->json([
            'today' => [
                'requests' => 0,
                'analyses' => 0,
                'reports' => 0,
            ],
            'this_week' => [
                'requests' => 0,
                'analyses' => 0,
                'reports' => 0,
            ],
            'this_month' => [
                'requests' => 0,
                'analyses' => 0,
                'reports' => 0,
            ],
        ]);
    }
}
