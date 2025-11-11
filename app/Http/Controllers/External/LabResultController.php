<?php

namespace App\Http\Controllers\External;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\LaboratoryResult;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class LabResultController extends Controller
{
    /**
     * Display a listing of results - ANONYMIZED
     */
    public function index(Request $request): Response
    {
        $partner = Auth::guard('partner')->user();

        $query = LaboratoryResult::where('external_partner_id', $partner->id);

        // Filtres
        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('reference_number', 'like', '%'.$request->search.'%')
                    ->orWhere('test_type', 'like', '%'.$request->search.'%')
                    ->orWhere('patient_id', $request->search); // Recherche par ID patient
            });
        }

        $results = $query->orderBy('created_at', 'desc')
            ->paginate(20)
            ->through(function ($result) {
                // ANONYMISATION: Ne retourne QUE l'ID patient
                return [
                    'id' => $result->id,
                    'patient_id' => $result->patient_id, // ID uniquement
                    'reference_number' => $result->reference_number,
                    'test_type' => $result->test_type,
                    'test_name' => $result->test_name,
                    'test_date' => $result->test_date?->format('d/m/Y'),
                    'result_date' => $result->result_date?->format('d/m/Y'),
                    'status' => $result->status,
                    'is_critical' => $result->is_critical,
                    'created_at' => $result->created_at->format('d/m/Y H:i'),
                ];
            });

        return Inertia::render('External/Results/Index', [
            'results' => $results,
            'filters' => $request->only(['status', 'search']),
        ]);
    }

    /**
     * Show form to create a new result
     */
    public function create(): Response
    {
        // Liste des patients - SEULEMENT ID
        $patients = Patient::select('id')->orderBy('id')->get()->map(function ($patient) {
            return [
                'id' => $patient->id,
                'label' => "Patient #{$patient->id}", // Pas de nom
            ];
        });

        // Liste des médecins (pour notification)
        $doctors = Doctor::with('user:id,name')->get()->map(function ($doctor) {
            return [
                'id' => $doctor->id,
                'name' => $doctor->user->name ?? 'Dr. '.$doctor->full_name,
            ];
        });

        return Inertia::render('External/Results/Create', [
            'patients' => $patients,
            'doctors' => $doctors,
        ]);
    }

    /**
     * Store a newly created result
     */
    public function store(Request $request): RedirectResponse
    {
        $partner = Auth::guard('partner')->user();

        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'prescription_id' => 'nullable|exists:prescriptions,id',
            'test_type' => 'required|string|max:255',
            'test_name' => 'required|string',
            'test_date' => 'required|date|before_or_equal:today',
            'result_date' => 'required|date|after_or_equal:test_date|before_or_equal:today',
            'pdf_file' => 'required|file|mimes:pdf|max:10240', // 10MB max
            'comments' => 'nullable|string|max:1000',
            'is_critical' => 'nullable|boolean',
        ]);

        // Générer numéro de référence unique
        $referenceNumber = 'LAB-'.strtoupper(Str::random(8));

        // Upload du fichier PDF
        $pdfPath = $request->file('pdf_file')->store('laboratory-results', 'private');

        // Créer le résultat de laboratoire
        $result = LaboratoryResult::create([
            'external_partner_id' => $partner->id,
            'patient_id' => $validated['patient_id'],
            'prescription_id' => $validated['prescription_id'] ?? null,
            'reference_number' => $referenceNumber,
            'test_type' => $validated['test_type'],
            'test_name' => $validated['test_name'],
            'test_date' => $validated['test_date'],
            'result_date' => $validated['result_date'],
            'pdf_path' => $pdfPath,
            'comments' => $validated['comments'] ?? null,
            'is_critical' => $validated['is_critical'] ?? false,
            'status' => 'pending', // En attente de lecture par le médecin
        ]);

        // TODO: Notifier le médecin/patient
        // Notification::send($patient->doctor, new LabResultAvailable($result));

        return redirect()->route('partner.results.index')
            ->with('success', 'Résultat uploadé avec succès. Référence: '.$referenceNumber);
    }

    /**
     * Display the specified result - ANONYMIZED
     */
    public function show(LaboratoryResult $result): Response
    {
        $partner = Auth::guard('partner')->user();

        // Vérifier que le résultat appartient bien à ce partenaire
        if ($result->external_partner_id !== $partner->id) {
            abort(403, 'Non autorisé à voir ce résultat.');
        }

        // ANONYMISATION: Ne retourne QUE l'ID patient
        $resultData = [
            'id' => $result->id,
            'patient_id' => $result->patient_id, // ID uniquement, pas de nom
            'reference_number' => $result->reference_number,
            'test_type' => $result->test_type,
            'test_name' => $result->test_name,
            'test_date' => $result->test_date?->format('d/m/Y'),
            'result_date' => $result->result_date?->format('d/m/Y'),
            'status' => $result->status,
            'comments' => $result->comments,
            'is_critical' => $result->is_critical,
            'is_read' => $result->is_read,
            'read_at' => $result->read_at?->format('d/m/Y H:i'),
            'created_at' => $result->created_at->format('d/m/Y H:i'),
        ];

        return Inertia::render('External/Results/Show', [
            'result' => $resultData,
        ]);
    }

    /**
     * Download PDF result
     */
    public function download(LaboratoryResult $result)
    {
        $partner = Auth::guard('partner')->user();

        // Vérifier autorisation
        if ($result->external_partner_id !== $partner->id) {
            abort(403);
        }

        if (! Storage::disk('private')->exists($result->pdf_path)) {
            abort(404, 'Fichier PDF introuvable.');
        }

        return Storage::disk('private')->download(
            $result->pdf_path,
            "resultat-{$result->reference_number}.pdf"
        );
    }
}
