<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Hospitalization;
use App\Models\HospitalRoom;
use App\Models\Patient;
use App\Services\AutoInvoiceService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HospitalizationController extends Controller
{
    public function __construct(
        private AutoInvoiceService $autoInvoiceService
    ) {}

    /**
     * Display hospitalizations list
     */
    public function index(Request $request): Response
    {
        $query = Hospitalization::with([
            'patient.user',
            'room.department',
            'admittingDoctor.user',
            'attendingDoctor.user',
        ]);

        // Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Filter by room
        if ($request->room_id) {
            $query->where('room_id', $request->room_id);
        }

        // Search by patient name
        if ($request->search) {
            $query->whereHas('patient.user', function ($q) use ($request) {
                $q->where('name', 'LIKE', '%'.$request->search.'%');
            });
        }

        $hospitalizations = $query->latest('admission_datetime')->paginate(20);

        $stats = [
            'total_active' => Hospitalization::active()->count(),
            'admissions_today' => Hospitalization::whereDate('admission_datetime', today())->count(),
            'discharges_today' => Hospitalization::whereDate('discharge_datetime', today())->count(),
            'average_stay_days' => Hospitalization::completed()
                ->avg(\DB::raw('DATEDIFF(discharge_datetime, admission_datetime)')),
        ];

        $availableRooms = HospitalRoom::available()->get();

        return Inertia::render('Admin/Hospitalizations/Index', [
            'hospitalizations' => $hospitalizations,
            'stats' => $stats,
            'availableRooms' => $availableRooms,
        ]);
    }

    /**
     * Show create hospitalization form
     */
    public function create(): Response
    {
        $patients = Patient::with('user')->get();
        $doctors = Doctor::with('user')->active()->get();
        $rooms = HospitalRoom::available()->with('department')->get();

        return Inertia::render('Admin/Hospitalizations/Create', [
            'patients' => $patients,
            'doctors' => $doctors,
            'rooms' => $rooms,
        ]);
    }

    /**
     * Store new hospitalization
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'room_id' => 'required|exists:hospital_rooms,id',
            'admitting_doctor_id' => 'required|exists:doctors,id',
            'attending_doctor_id' => 'nullable|exists:doctors,id',
            'admission_datetime' => 'required|date',
            'expected_discharge_date' => 'nullable|date|after:admission_datetime',
            'admission_reason' => 'required|string',
            'diagnosis' => 'nullable|string',
            'treatment_plan' => 'nullable|string',
            'admission_type' => 'required|in:emergency,scheduled,transfer,observation',
            'isolation_required' => 'boolean',
            'special_requirements' => 'nullable|string',
        ]);

        $validated['status'] = 'admitted';
        $validated['attending_doctor_id'] = $validated['attending_doctor_id'] ?? $validated['admitting_doctor_id'];

        $hospitalization = Hospitalization::create($validated);

        // Update room status
        $room = HospitalRoom::find($validated['room_id']);
        $room->update(['status' => 'occupied']);

        return redirect()->route('admin.hospitalizations.index')
            ->with('success', 'Hospitalisation créée avec succès');
    }

    /**
     * Show hospitalization details
     */
    public function show(Hospitalization $hospitalization): Response
    {
        $hospitalization->load([
            'patient.user',
            'patient.medicalRecords',
            'room.department',
            'admittingDoctor.user',
            'attendingDoctor.user',
            'invoice',
        ]);

        return Inertia::render('Admin/Hospitalizations/Show', [
            'hospitalization' => $hospitalization,
        ]);
    }

    /**
     * Show edit form
     */
    public function edit(Hospitalization $hospitalization): Response
    {
        $hospitalization->load([
            'patient.user',
            'room.department',
            'admittingDoctor.user',
            'attendingDoctor.user',
        ]);

        $doctors = Doctor::with('user')->active()->get();
        $rooms = HospitalRoom::whereIn('status', ['available', 'occupied'])
            ->with('department')
            ->get();

        return Inertia::render('Admin/Hospitalizations/Edit', [
            'hospitalization' => $hospitalization,
            'doctors' => $doctors,
            'rooms' => $rooms,
        ]);
    }

    /**
     * Update hospitalization
     */
    public function update(Request $request, Hospitalization $hospitalization)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:hospital_rooms,id',
            'attending_doctor_id' => 'required|exists:doctors,id',
            'expected_discharge_date' => 'nullable|date',
            'diagnosis' => 'nullable|string',
            'treatment_plan' => 'nullable|string',
            'isolation_required' => 'boolean',
            'special_requirements' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        // If room changed, update room statuses
        if ($hospitalization->room_id !== $validated['room_id']) {
            // Free old room
            $hospitalization->room->update(['status' => 'available']);

            // Occupy new room
            HospitalRoom::find($validated['room_id'])->update(['status' => 'occupied']);
        }

        $hospitalization->update($validated);

        return redirect()->route('admin.hospitalizations.index')
            ->with('success', 'Hospitalisation mise à jour avec succès');
    }

    /**
     * Discharge patient
     */
    public function discharge(Request $request, Hospitalization $hospitalization)
    {
        $validated = $request->validate([
            'discharge_datetime' => 'required|date|after:admission_datetime',
            'discharge_type' => 'required|in:normal,ama,transferred,deceased',
            'discharge_summary' => 'required|string',
            'follow_up_instructions' => 'nullable|string',
            'medications_prescribed' => 'nullable|string',
            'generate_invoice' => 'boolean',
        ]);

        $validated['status'] = 'discharged';

        $hospitalization->update($validated);

        // Free the room
        $hospitalization->room->update(['status' => 'cleaning']);

        // Generate invoice if requested and not already generated
        if ($validated['generate_invoice'] && ! $hospitalization->invoice_id) {
            $invoice = $this->autoInvoiceService->generateFromHospitalization($hospitalization);
            $hospitalization->update(['invoice_id' => $invoice->id]);
        }

        return redirect()->route('admin.hospitalizations.show', $hospitalization)
            ->with('success', 'Patient sorti avec succès. Facture générée.');
    }

    /**
     * Delete hospitalization
     */
    public function destroy(Hospitalization $hospitalization)
    {
        // Only allow deletion if not discharged
        if ($hospitalization->status === 'discharged') {
            return back()->withErrors(['error' => 'Impossible de supprimer une hospitalisation terminée']);
        }

        // Free the room
        $hospitalization->room->update(['status' => 'available']);

        $hospitalization->delete();

        return redirect()->route('admin.hospitalizations.index')
            ->with('success', 'Hospitalisation supprimée avec succès');
    }

    /**
     * Get room availability dashboard
     */
    public function roomsDashboard(): Response
    {
        $rooms = HospitalRoom::with('department', 'currentHospitalization.patient.user')
            ->get()
            ->groupBy('department.name');

        $stats = [
            'total_rooms' => HospitalRoom::count(),
            'available' => HospitalRoom::where('status', 'available')->count(),
            'occupied' => HospitalRoom::where('status', 'occupied')->count(),
            'cleaning' => HospitalRoom::where('status', 'cleaning')->count(),
            'maintenance' => HospitalRoom::where('status', 'maintenance')->count(),
            'occupancy_rate' => HospitalRoom::count() > 0
                ? round((HospitalRoom::where('status', 'occupied')->count() / HospitalRoom::count()) * 100, 1)
                : 0,
        ];

        return Inertia::render('Admin/Hospitalizations/Rooms', [
            'roomsByDepartment' => $rooms,
            'stats' => $stats,
        ]);
    }

    /**
     * Update room status
     */
    public function updateRoomStatus(Request $request, HospitalRoom $room)
    {
        $validated = $request->validate([
            'status' => 'required|in:available,occupied,cleaning,maintenance,out_of_service',
        ]);

        // Don't allow occupied if there's no hospitalization
        if ($validated['status'] === 'occupied' && ! $room->currentHospitalization) {
            return back()->withErrors(['error' => 'Impossible de marquer comme occupée sans hospitalisation']);
        }

        $room->update($validated);

        return back()->with('success', 'Statut de la chambre mis à jour');
    }
}
