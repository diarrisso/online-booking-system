<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\EmergencyAdmission;
use App\Models\EmergencyRoom;
use App\Models\Patient;
use App\Services\AutoInvoiceService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class EmergencyController extends Controller
{
    public function __construct(
        private AutoInvoiceService $autoInvoiceService
    ) {}

    /**
     * Display emergency rooms list
     */
    public function index(): Response
    {
        $rooms = EmergencyRoom::with('department')
            ->withCount([
                'admissions as admissions_today' => function ($q) {
                    $q->whereDate('arrival_datetime', today());
                },
            ])
            ->get();

        $stats = [
            'total_rooms' => EmergencyRoom::count(),
            'available_rooms' => EmergencyRoom::where('status', 'available')->count(),
            'admissions_today' => EmergencyAdmission::whereDate('arrival_datetime', today())->count(),
            'critical_cases' => EmergencyAdmission::where('triage_level', 'immediate')
                ->where('status', 'in_treatment')
                ->count(),
        ];

        return Inertia::render('Admin/Emergency/Index', [
            'rooms' => $rooms,
            'stats' => $stats,
        ]);
    }

    /**
     * Store new emergency room
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_id' => 'nullable|exists:hospital_departments,id',
            'room_number' => 'required|string|max:20|unique:emergency_rooms,room_number',
            'room_name' => 'required|string|max:100',
            'room_type' => 'required|in:trauma,general,pediatric,cardiac,resuscitation,triage',
            'has_ventilator' => 'boolean',
            'has_defibrillator' => 'boolean',
            'has_monitoring_system' => 'boolean',
            'equipment_list' => 'nullable|array',
        ]);

        $validated['status'] = 'available';

        EmergencyRoom::create($validated);

        return back()->with('success', 'Salle d\'urgence créée avec succès');
    }

    /**
     * Update emergency room
     */
    public function update(Request $request, EmergencyRoom $emergencyRoom)
    {
        $validated = $request->validate([
            'room_name' => 'required|string|max:100',
            'room_type' => 'required|in:trauma,general,pediatric,cardiac,resuscitation,triage',
            'has_ventilator' => 'boolean',
            'has_defibrillator' => 'boolean',
            'has_monitoring_system' => 'boolean',
            'equipment_list' => 'nullable|array',
            'status' => 'required|in:available,occupied,cleaning,maintenance,out_of_service',
        ]);

        $emergencyRoom->update($validated);

        return back()->with('success', 'Salle d\'urgence mise à jour');
    }

    /**
     * Display emergency admissions (triage board)
     */
    public function triageBoard(Request $request): Response
    {
        $admissions = QueryBuilder::for(EmergencyAdmission::class)
            ->with([
                'patient.user',
                'emergencyRoom',
                'triageNurse.user',
                'attendingDoctor.user',
            ])
            ->allowedFilters([
                AllowedFilter::exact('status'),
                AllowedFilter::exact('triage_level'),
                AllowedFilter::exact('emergency_room_id'),
                AllowedFilter::exact('attending_doctor_id'),
                AllowedFilter::exact('arrival_mode'),
                AllowedFilter::exact('outcome'),
                AllowedFilter::callback('active', fn ($query) => $query->whereIn('status', ['waiting', 'in_treatment'])),
            ])
            ->allowedSorts([
                'arrival_datetime',
                'triage_level',
                'status',
                'treatment_start_time',
            ])
            ->when(! $request->has('filter.status'), fn ($query) => $query->whereIn('status', ['waiting', 'in_treatment']))
            ->orderByRaw("FIELD(triage_level, 'immediate', 'very_urgent', 'urgent', 'semi_urgent', 'non_urgent')")
            ->orderBy('arrival_datetime')
            ->get();

        $rooms = EmergencyRoom::where('status', '!=', 'out_of_service')->get();
        $patients = Patient::with('user')->get();
        $doctors = Doctor::with('user')->active()->get();

        $triageStats = [
            'immediate' => EmergencyAdmission::where('triage_level', 'immediate')
                ->whereIn('status', ['waiting', 'in_treatment'])
                ->count(),
            'very_urgent' => EmergencyAdmission::where('triage_level', 'very_urgent')
                ->whereIn('status', ['waiting', 'in_treatment'])
                ->count(),
            'urgent' => EmergencyAdmission::where('triage_level', 'urgent')
                ->whereIn('status', ['waiting', 'in_treatment'])
                ->count(),
            'semi_urgent' => EmergencyAdmission::where('triage_level', 'semi_urgent')
                ->whereIn('status', ['waiting', 'in_treatment'])
                ->count(),
            'non_urgent' => EmergencyAdmission::where('triage_level', 'non_urgent')
                ->whereIn('status', ['waiting', 'in_treatment'])
                ->count(),
        ];

        return Inertia::render('Admin/Emergency/TriageBoard', [
            'admissions' => $admissions,
            'rooms' => $rooms,
            'patients' => $patients,
            'doctors' => $doctors,
            'triageStats' => $triageStats,
            'filters' => $request->only(['filter', 'sort']),
        ]);
    }

    /**
     * Store new emergency admission
     */
    public function storeAdmission(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'emergency_room_id' => 'nullable|exists:emergency_rooms,id',
            'triage_nurse_id' => 'nullable|exists:users,id',
            'attending_doctor_id' => 'nullable|exists:doctors,id',
            'arrival_datetime' => 'required|date',
            'triage_level' => 'required|in:immediate,very_urgent,urgent,semi_urgent,non_urgent',
            'arrival_mode' => 'required|in:ambulance,walk_in,police,helicopter,other',
            'chief_complaint' => 'required|string',
            'vital_signs' => 'nullable|array',
            'vital_signs.blood_pressure' => 'nullable|string',
            'vital_signs.heart_rate' => 'nullable|integer',
            'vital_signs.temperature' => 'nullable|numeric',
            'vital_signs.respiratory_rate' => 'nullable|integer',
            'vital_signs.oxygen_saturation' => 'nullable|integer|min:0|max:100',
            'vital_signs.pain_level' => 'nullable|integer|min:0|max:10',
            'triage_notes' => 'nullable|string',
        ]);

        $validated['status'] = 'waiting';

        $admission = EmergencyAdmission::create($validated);

        // If room assigned, update status
        if ($validated['emergency_room_id']) {
            EmergencyRoom::find($validated['emergency_room_id'])->update(['status' => 'occupied']);
        }

        return back()->with('success', 'Admission aux urgences enregistrée');
    }

    /**
     * Update triage level
     */
    public function updateTriage(Request $request, EmergencyAdmission $admission)
    {
        $validated = $request->validate([
            'triage_level' => 'required|in:immediate,very_urgent,urgent,semi_urgent,non_urgent',
            'triage_notes' => 'nullable|string',
        ]);

        $admission->update($validated);

        return back()->with('success', 'Niveau de triage mis à jour');
    }

    /**
     * Assign to doctor and room
     */
    public function assignTreatment(Request $request, EmergencyAdmission $admission)
    {
        $validated = $request->validate([
            'emergency_room_id' => 'required|exists:emergency_rooms,id',
            'attending_doctor_id' => 'required|exists:doctors,id',
            'treatment_start_time' => 'required|date',
        ]);

        $validated['status'] = 'in_treatment';

        // Free previous room if any
        if ($admission->emergency_room_id) {
            $admission->emergencyRoom->update(['status' => 'available']);
        }

        $admission->update($validated);

        // Occupy new room
        EmergencyRoom::find($validated['emergency_room_id'])->update(['status' => 'occupied']);

        return back()->with('success', 'Patient assigné au traitement');
    }

    /**
     * Complete emergency treatment
     */
    public function completeAdmission(Request $request, EmergencyAdmission $admission)
    {
        $validated = $request->validate([
            'treatment_end_time' => 'required|date|after:treatment_start_time',
            'diagnosis' => 'required|string',
            'treatment_provided' => 'required|string',
            'outcome' => 'required|in:discharged,admitted,transferred,deceased,left_ama',
            'discharge_instructions' => 'nullable|string',
            'follow_up_required' => 'boolean',
            'total_cost' => 'nullable|numeric|min:0',
            'generate_invoice' => 'boolean',
        ]);

        $validated['status'] = 'completed';

        $admission->update($validated);

        // Free the room
        if ($admission->emergency_room_id) {
            $admission->emergencyRoom->update(['status' => 'cleaning']);
        }

        // Generate invoice if requested
        if ($validated['generate_invoice'] && ! $admission->invoice_id) {
            $invoice = $this->autoInvoiceService->generateFromEmergency($admission);
            $admission->update(['invoice_id' => $invoice->id]);
        }

        return back()->with('success', 'Urgence terminée avec succès');
    }

    /**
     * Show emergency admission details
     */
    public function showAdmission(EmergencyAdmission $admission): Response
    {
        $admission->load([
            'patient.user',
            'emergencyRoom.department',
            'triageNurse',
            'attendingDoctor.user',
            'invoice',
        ]);

        return Inertia::render('Admin/Emergency/Show', [
            'admission' => $admission,
        ]);
    }

    /**
     * Get triage level color helper
     */
    public function getTriageLevelColor(string $level): string
    {
        return match ($level) {
            'immediate' => 'red',
            'very_urgent' => 'orange',
            'urgent' => 'yellow',
            'semi_urgent' => 'green',
            'non_urgent' => 'blue',
            default => 'gray',
        };
    }
}
