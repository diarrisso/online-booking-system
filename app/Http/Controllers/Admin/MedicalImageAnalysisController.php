<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\MedicalImageAnalysis;
use App\Models\Patient;
use App\Services\AI\MedicalAIAgent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MedicalImageAnalysisController extends Controller
{
    public function __construct(
        private readonly MedicalAIAgent $aiAgent
    ) {}

    /**
     * Display the image analysis page
     */
    public function index()
    {
        $patients = Patient::with('user')
            ->orderBy('last_name')
            ->get()
            ->map(fn ($patient) => [
                'id' => $patient->id,
                'name' => $patient->full_name,
                'age' => $patient->age,
            ]);

        return \Inertia\Inertia::render('Admin/MedicalAI/ImageAnalysis', [
            'patients' => $patients,
            'imageTypes' => [
                ['value' => 'xray', 'label' => 'Radiographie (X-ray)'],
                ['value' => 'ultrasound', 'label' => 'Échographie'],
                ['value' => 'ct', 'label' => 'Scanner (CT)'],
                ['value' => 'mri', 'label' => 'IRM'],
                ['value' => 'ecg', 'label' => 'Électrocardiogramme (ECG)'],
                ['value' => 'other', 'label' => 'Autre'],
            ],
        ]);
    }

    /**
     * Display list of all analyses
     */
    public function list(Request $request)
    {
        $query = MedicalImageAnalysis::with(['patient', 'user'])
            ->orderBy('created_at', 'desc');

        // Filters
        if ($request->patient_id) {
            $query->where('patient_id', $request->patient_id);
        }

        if ($request->image_type) {
            $query->where('image_type', $request->image_type);
        }

        if ($request->urgency_level) {
            $query->where('urgency_level', $request->urgency_level);
        }

        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $analyses = $query->paginate(15)->through(fn ($analysis) => [
            'id' => $analysis->id,
            'patient' => $analysis->patient ? [
                'id' => $analysis->patient->id,
                'name' => $analysis->patient->full_name,
            ] : null,
            'user' => [
                'id' => $analysis->user->id,
                'name' => $analysis->user->name,
            ],
            'image_type' => $analysis->image_type,
            'image_type_label' => $analysis->getImageTypeLabel(),
            'urgency_level' => $analysis->urgency_level,
            'urgency_level_label' => $analysis->getUrgencyLevelLabel(),
            'urgency_level_color' => $analysis->getUrgencyLevelColor(),
            'confidence_score' => $analysis->confidence_score,
            'success' => $analysis->success,
            'created_at' => $analysis->created_at->format('d/m/Y H:i'),
        ]);

        $patients = Patient::orderBy('last_name')
            ->get()
            ->map(fn ($patient) => [
                'id' => $patient->id,
                'name' => $patient->full_name,
            ]);

        return \Inertia\Inertia::render('Admin/MedicalAI/AnalysisList', [
            'analyses' => $analyses,
            'patients' => $patients,
            'filters' => $request->only(['patient_id', 'image_type', 'urgency_level', 'date_from', 'date_to']),
            'imageTypes' => [
                ['value' => 'xray', 'label' => 'Radiographie (X-ray)'],
                ['value' => 'ultrasound', 'label' => 'Échographie'],
                ['value' => 'ct', 'label' => 'Scanner (CT)'],
                ['value' => 'mri', 'label' => 'IRM'],
                ['value' => 'ecg', 'label' => 'Électrocardiogramme (ECG)'],
                ['value' => 'other', 'label' => 'Autre'],
            ],
        ]);
    }

    /**
     * Display a single analysis
     */
    public function show(MedicalImageAnalysis $analysis)
    {
        $analysis->load(['patient', 'user', 'consultation']);

        return \Inertia\Inertia::render('Admin/MedicalAI/AnalysisShow', [
            'analysis' => [
                'id' => $analysis->id,
                'patient' => $analysis->patient ? [
                    'id' => $analysis->patient->id,
                    'name' => $analysis->patient->full_name,
                    'age' => $analysis->patient->age,
                ] : null,
                'user' => [
                    'id' => $analysis->user->id,
                    'name' => $analysis->user->name,
                ],
                'consultation' => $analysis->consultation ? [
                    'id' => $analysis->consultation->id,
                    'date' => $analysis->consultation->created_at->format('d/m/Y H:i'),
                ] : null,
                'image_path' => $analysis->image_path,
                'image_type' => $analysis->image_type,
                'image_type_label' => $analysis->getImageTypeLabel(),
                'symptoms' => $analysis->symptoms,
                'clinical_question' => $analysis->clinical_question,
                'analysis_result' => $analysis->analysis_result,
                'urgency_level' => $analysis->urgency_level,
                'urgency_level_label' => $analysis->getUrgencyLevelLabel(),
                'urgency_level_color' => $analysis->getUrgencyLevelColor(),
                'confidence_score' => $analysis->confidence_score,
                'success' => $analysis->success,
                'error_message' => $analysis->error_message,
                'created_at' => $analysis->created_at->format('d/m/Y H:i'),
            ],
        ]);
    }

    /**
     * Delete an analysis
     */
    public function destroy(MedicalImageAnalysis $analysis)
    {
        // Delete the image file
        if ($analysis->image_path && Storage::disk('private')->exists($analysis->image_path)) {
            Storage::disk('private')->delete($analysis->image_path);
        }

        $analysis->delete();

        return redirect()->route('admin.medical-ai.analyses.list')
            ->with('success', 'Analyse supprimée avec succès');
    }

    /**
     * Analyze uploaded medical image
     */
    public function analyze(Request $request)
    {
        $request->validate([
            'image' => 'required|file|mimes:jpg,jpeg,png,dcm|max:10240', // 10MB max
            'image_type' => 'required|in:xray,ultrasound,ct,mri,ecg,other',
            'consultation_id' => 'nullable|exists:consultations,id',
            'patient_id' => 'nullable|exists:patients,id',
            'symptoms' => 'nullable|string|max:1000',
            'clinical_question' => 'nullable|string|max:500',
        ]);

        try {
            // Store image temporarily
            $file = $request->file('image');
            $filename = Str::uuid().'.'.$file->getClientOriginalExtension();
            $path = $file->storeAs('temp/medical-images', $filename, 'local');
            $fullPath = Storage::disk('local')->path($path);

            // Gather patient context
            $context = [
                'symptoms' => $request->symptoms,
                'clinical_question' => $request->clinical_question,
            ];

            if ($request->patient_id) {
                $patient = Patient::find($request->patient_id);
                $context['patient_age'] = $patient->date_of_birth?->age;
                $context['patient_history'] = $patient->allergies;
            }

            // Analyze image
            $analysis = $this->aiAgent->analyzeMedicalImage(
                $fullPath,
                $request->image_type,
                $context
            );

            // Store permanent copy if analysis successful
            $permanentPath = null;
            if ($analysis['success']) {
                $permanentPath = $file->store('medical-images/'.$request->patient_id, 'private');
            }

            // Save analysis to database
            $savedAnalysis = MedicalImageAnalysis::create([
                'patient_id' => $request->patient_id,
                'user_id' => auth()->id(),
                'consultation_id' => $request->consultation_id,
                'image_path' => $permanentPath ?? $path,
                'image_type' => $request->image_type,
                'symptoms' => $request->symptoms,
                'clinical_question' => $request->clinical_question,
                'analysis_result' => $analysis,
                'urgency_level' => $analysis['urgency_level'] ?? null,
                'confidence_score' => $analysis['confidence_score'] ?? null,
                'success' => $analysis['success'] ?? true,
                'error_message' => $analysis['error'] ?? null,
            ]);

            // Save analysis to consultation if provided
            if ($request->consultation_id && $analysis['success']) {
                $consultation = Consultation::find($request->consultation_id);
                $consultation->update([
                    'ai_analysis' => $analysis,
                    'medical_images' => array_merge(
                        $consultation->medical_images ?? [],
                        [
                            [
                                'path' => $permanentPath,
                                'type' => $request->image_type,
                                'analyzed_at' => now()->toISOString(),
                                'analysis_summary' => $analysis['diagnosis_suggestions'] ?? [],
                            ],
                        ]
                    ),
                ]);
            }

            // Clean up temp file
            Storage::disk('local')->delete($path);

            return response()->json([
                'success' => true,
                'analysis' => $analysis,
                'image_path' => $permanentPath,
                'analysis_id' => $savedAnalysis->id,
            ]);
        } catch (\Exception $e) {
            Log::error('Medical image analysis failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Échec de l\'analyse de l\'image: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get analysis history for a patient
     */
    public function history(Patient $patient)
    {
        $consultations = Consultation::whereHas('appointment', function ($q) use ($patient) {
            $q->where('patient_id', $patient->id);
        })
            ->whereNotNull('medical_images')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($consultation) {
                return [
                    'id' => $consultation->id,
                    'date' => $consultation->created_at->format('Y-m-d H:i'),
                    'images' => $consultation->medical_images,
                    'diagnosis' => $consultation->diagnosis,
                ];
            });

        return response()->json([
            'success' => true,
            'consultations' => $consultations,
        ]);
    }

    /**
     * Re-analyze existing image with updated context
     */
    public function reanalyze(Request $request)
    {
        $request->validate([
            'image_path' => 'required|string',
            'image_type' => 'required|in:xray,ultrasound,ct,mri,ecg,other',
            'symptoms' => 'nullable|string|max:1000',
            'clinical_question' => 'nullable|string|max:500',
            'patient_id' => 'nullable|exists:patients,id',
        ]);

        try {
            $fullPath = Storage::disk('private')->path($request->image_path);

            if (! file_exists($fullPath)) {
                return response()->json([
                    'success' => false,
                    'error' => 'Image non trouvée',
                ], 404);
            }

            $context = [
                'symptoms' => $request->symptoms,
                'clinical_question' => $request->clinical_question,
            ];

            if ($request->patient_id) {
                $patient = Patient::find($request->patient_id);
                $context['patient_age'] = $patient->date_of_birth?->age;
                $context['patient_history'] = $patient->allergies;
            }

            $analysis = $this->aiAgent->analyzeMedicalImage(
                $fullPath,
                $request->image_type,
                $context
            );

            return response()->json([
                'success' => true,
                'analysis' => $analysis,
            ]);
        } catch (\Exception $e) {
            Log::error('Medical image re-analysis failed', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Échec de la ré-analyse: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Compare two medical images (e.g., before/after treatment)
     */
    public function compare(Request $request)
    {
        $request->validate([
            'image1_path' => 'required|string',
            'image2_path' => 'required|string',
            'image_type' => 'required|in:xray,ultrasound,ct,mri,ecg,other',
            'patient_id' => 'required|exists:patients,id',
        ]);

        // This would require a more advanced implementation
        // For now, analyze both images separately and return comparison

        try {
            $patient = Patient::find($request->patient_id);

            $context = [
                'patient_age' => $patient->date_of_birth?->age,
                'patient_history' => $patient->allergies,
                'clinical_question' => 'Comparer l\'évolution entre ces deux images',
            ];

            $path1 = Storage::disk('private')->path($request->image1_path);
            $path2 = Storage::disk('private')->path($request->image2_path);

            $analysis1 = $this->aiAgent->analyzeMedicalImage($path1, $request->image_type, $context);
            $analysis2 = $this->aiAgent->analyzeMedicalImage($path2, $request->image_type, $context);

            return response()->json([
                'success' => true,
                'comparison' => [
                    'first_image' => $analysis1,
                    'second_image' => $analysis2,
                    'evolution_summary' => $this->generateEvolutionSummary($analysis1, $analysis2),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Échec de la comparaison: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Generate evolution summary between two analyses
     */
    private function generateEvolutionSummary(array $analysis1, array $analysis2): array
    {
        return [
            'improvements' => array_diff(
                $analysis2['normal_findings'] ?? [],
                $analysis1['normal_findings'] ?? []
            ),
            'new_findings' => array_diff(
                $analysis2['abnormal_findings'] ?? [],
                $analysis1['abnormal_findings'] ?? []
            ),
            'resolved_findings' => array_diff(
                $analysis1['abnormal_findings'] ?? [],
                $analysis2['abnormal_findings'] ?? []
            ),
            'overall_trend' => $this->determineOverallTrend($analysis1, $analysis2),
        ];
    }

    /**
     * Determine overall trend (improvement, deterioration, stable)
     */
    private function determineOverallTrend(array $analysis1, array $analysis2): string
    {
        $score1 = count($analysis1['abnormal_findings'] ?? []);
        $score2 = count($analysis2['abnormal_findings'] ?? []);

        if ($score2 < $score1) {
            return 'improvement';
        } elseif ($score2 > $score1) {
            return 'deterioration';
        }

        return 'stable';
    }
}
