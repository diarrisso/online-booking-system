<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Hospitalization;
use App\Models\HospitalRoom;
use App\Models\Patient;
use App\Services\AutoInvoiceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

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
        $hospitalizations = QueryBuilder::for(Hospitalization::class)
            ->allowedFilters([
                AllowedFilter::scope('search'),
                AllowedFilter::scope('status'),
                AllowedFilter::scope('room_id', 'forRoom'),
                AllowedFilter::scope('patient_id', 'forPatient'),
                AllowedFilter::scope('admission_type', 'admissionType'),
                AllowedFilter::scope('active'),
                AllowedFilter::scope('admitted_today', 'admittedToday'),
                AllowedFilter::scope('discharged_today', 'dischargedToday'),
                AllowedFilter::scope('pending_discharge', 'pendingDischarge'),
                AllowedFilter::scope('completed'),
                AllowedFilter::scope('emergency'),
                AllowedFilter::scope('scheduled'),
            ])
            ->allowedSorts([
                'admission_datetime',
                'discharge_datetime',
                'expected_discharge_date',
                'status',
                'total_days',
                'created_at',
            ])
            ->defaultSort('-admission_datetime')
            ->with([
                'patient.user',
                'room.department',
                'admittingDoctor.user',
            ])
            ->paginate($request->input('per_page', 20))
            ->withQueryString();

        $stats = [
            'total_active' => Hospitalization::query()->active()->count(),
            'admissions_today' => Hospitalization::query()->admittedToday()->count(),
            'discharges_today' => Hospitalization::query()->dischargedToday()->count(),
            'average_stay_days' => Hospitalization::query()->completed()
                ->avg(DB::raw('CAST(julianday(discharge_datetime) - julianday(admission_datetime) AS INTEGER)')),
        ];

        $availableRooms = HospitalRoom::query()->available()->get();

        return Inertia::render('Admin/Hospitalizations/Index', [
            'hospitalizations' => $hospitalizations,
            'stats' => $stats,
            'availableRooms' => $availableRooms,
            'filters' => $request->only(['filter', 'sort']),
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
            'department_id' => 'required|exists:hospital_departments,id',
            'admitting_doctor_id' => 'required|exists:doctors,id',
            'admission_datetime' => 'required|date',
            'expected_discharge_date' => 'nullable|date|after:admission_datetime',
            'admission_reason' => 'required|in:medical,surgical,diagnostic,rehabilitation,maternity,psychiatric,other',
            'admission_diagnosis' => 'required|string',
            'admission_type' => 'required|in:emergency,scheduled,transfer,observation',
        ]);

        $validated['status'] = 'admitted';
        $validated['admission_number'] = 'HOS-'.str_pad(Hospitalization::count() + 1, 6, '0', STR_PAD_LEFT);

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
            'department_id' => 'required|exists:hospital_departments,id',
            'expected_discharge_date' => 'nullable|date',
            'discharge_diagnosis' => 'nullable|string',
            'discharge_instructions' => 'nullable|string',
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
