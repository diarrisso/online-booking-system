<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\OperatingRoom;
use App\Models\OperatingRoomSchedule;
use App\Models\Patient;
use App\Services\AutoInvoiceService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class OperatingRoomController extends Controller
{
    public function __construct(
        private AutoInvoiceService $autoInvoiceService
    ) {}

    /**
     * Display operating rooms list
     */
    public function index(): Response
    {
        $rooms = OperatingRoom::with('department')
            ->withCount([
                'schedules as surgeries_today' => function ($q) {
                    $q->whereDate('scheduled_start', today());
                },
            ])
            ->get();

        $stats = [
            'total_rooms' => OperatingRoom::count(),
            'available_rooms' => OperatingRoom::where('status', 'available')->count(),
            'surgeries_today' => OperatingRoomSchedule::whereDate('scheduled_start', today())->count(),
            'surgeries_this_week' => OperatingRoomSchedule::whereBetween('scheduled_start', [
                now()->startOfWeek(),
                now()->endOfWeek(),
            ])->count(),
        ];

        return Inertia::render('Admin/OperatingRooms/Index', [
            'rooms' => $rooms,
            'stats' => $stats,
        ]);
    }

    /**
     * Store new operating room
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_id' => 'nullable|exists:hospital_departments,id',
            'room_number' => 'required|string|max:20|unique:operating_rooms,room_number',
            'room_name' => 'required|string|max:100',
            'room_type' => 'required|in:general_surgery,cardiac_surgery,orthopedic,neurosurgery,gynecology,ophthalmology,emergency_surgery,other',
            'has_anesthesia_machine' => 'boolean',
            'has_monitoring_system' => 'boolean',
            'has_imaging_equipment' => 'boolean',
            'equipment_list' => 'nullable|array',
            'hourly_rate' => 'nullable|numeric|min:0',
        ]);

        $validated['status'] = 'available';

        OperatingRoom::create($validated);

        return back()->with('success', 'Salle d\'opération créée avec succès');
    }

    /**
     * Update operating room
     */
    public function update(Request $request, OperatingRoom $operatingRoom)
    {
        $validated = $request->validate([
            'room_name' => 'required|string|max:100',
            'room_type' => 'required|in:general_surgery,cardiac_surgery,orthopedic,neurosurgery,gynecology,ophthalmology,emergency_surgery,other',
            'has_anesthesia_machine' => 'boolean',
            'has_monitoring_system' => 'boolean',
            'has_imaging_equipment' => 'boolean',
            'equipment_list' => 'nullable|array',
            'hourly_rate' => 'nullable|numeric|min:0',
            'status' => 'required|in:available,occupied,cleaning,maintenance,out_of_service',
        ]);

        $operatingRoom->update($validated);

        return back()->with('success', 'Salle d\'opération mise à jour');
    }

    /**
     * Display surgery schedule
     */
    public function schedule(Request $request): Response
    {
        $date = $request->date ? \Carbon\Carbon::parse($request->date) : today();

        $schedules = QueryBuilder::for(OperatingRoomSchedule::class)
            ->with([
                'operatingRoom',
                'patient.user',
                'surgeon.user',
                'anesthesiologist.user',
                'assistantSurgeons.user',
            ])
            ->allowedFilters([
                AllowedFilter::exact('status'),
                AllowedFilter::exact('operating_room_id'),
                AllowedFilter::exact('surgeon_id'),
                AllowedFilter::exact('operation_category'),
                AllowedFilter::exact('anesthesia_type'),
                AllowedFilter::callback('date', fn ($query, $value) => $query->whereDate('scheduled_start', $value)),
            ])
            ->allowedSorts([
                'scheduled_start',
                'estimated_duration_minutes',
                'status',
                'operation_category',
            ])
            ->defaultSort('scheduled_start')
            ->whereDate('scheduled_start', $date)
            ->get();

        $rooms = OperatingRoom::where('status', '!=', 'out_of_service')->get();
        $patients = Patient::with('user')->get();
        $doctors = Doctor::with('user')->active()->get();

        return Inertia::render('Admin/OperatingRooms/Schedule', [
            'schedules' => $schedules,
            'selectedDate' => $date->format('Y-m-d'),
            'rooms' => $rooms,
            'patients' => $patients,
            'doctors' => $doctors,
            'filters' => $request->only(['filter', 'sort']),
        ]);
    }

    /**
     * Store new surgery schedule
     */
    public function storeSchedule(Request $request)
    {
        $validated = $request->validate([
            'operating_room_id' => 'required|exists:operating_rooms,id',
            'patient_id' => 'required|exists:patients,id',
            'surgeon_id' => 'required|exists:doctors,id',
            'anesthesiologist_id' => 'nullable|exists:doctors,id',
            'assistant_surgeon_ids' => 'nullable|array',
            'assistant_surgeon_ids.*' => 'exists:doctors,id',
            'scheduled_start' => 'required|date|after:now',
            'estimated_duration_minutes' => 'required|integer|min:15',
            'operation_type' => 'required|string|max:255',
            'operation_category' => 'required|in:minor,major,critical,emergency',
            'anesthesia_type' => 'required|in:general,spinal,epidural,local,sedation,none',
            'preoperative_notes' => 'nullable|string',
            'required_equipment' => 'nullable|array',
            'blood_type_required' => 'nullable|string|max:5',
            'estimated_cost' => 'nullable|numeric|min:0',
        ]);

        $validated['status'] = 'scheduled';

        $schedule = OperatingRoomSchedule::create($validated);

        // Attach assistant surgeons
        if (! empty($validated['assistant_surgeon_ids'])) {
            $schedule->assistantSurgeons()->attach($validated['assistant_surgeon_ids']);
        }

        // Update room status
        $schedule->operatingRoom->update(['status' => 'occupied']);

        return back()->with('success', 'Intervention chirurgicale programmée avec succès');
    }

    /**
     * Update surgery schedule
     */
    public function updateSchedule(Request $request, OperatingRoomSchedule $schedule)
    {
        $validated = $request->validate([
            'scheduled_start' => 'required|date',
            'estimated_duration_minutes' => 'required|integer|min:15',
            'operation_type' => 'required|string|max:255',
            'operation_category' => 'required|in:minor,major,critical,emergency',
            'anesthesia_type' => 'required|in:general,spinal,epidural,local,sedation,none',
            'preoperative_notes' => 'nullable|string',
            'status' => 'required|in:scheduled,in_progress,completed,cancelled,postponed',
        ]);

        $schedule->update($validated);

        return back()->with('success', 'Intervention mise à jour');
    }

    /**
     * Start surgery
     */
    public function startSurgery(Request $request, OperatingRoomSchedule $schedule)
    {
        $validated = $request->validate([
            'actual_start_time' => 'required|date',
        ]);

        $schedule->update([
            'status' => 'in_progress',
            'actual_start_time' => $validated['actual_start_time'],
        ]);

        $schedule->operatingRoom->update(['status' => 'occupied']);

        return back()->with('success', 'Intervention démarrée');
    }

    /**
     * Complete surgery
     */
    public function completeSurgery(Request $request, OperatingRoomSchedule $schedule)
    {
        $validated = $request->validate([
            'actual_end_time' => 'required|date|after:actual_start_time',
            'actual_duration_minutes' => 'required|integer|min:1',
            'outcome' => 'required|in:successful,complicated,failed',
            'postoperative_notes' => 'required|string',
            'complications' => 'nullable|string',
            'actual_cost' => 'nullable|numeric|min:0',
            'generate_invoice' => 'boolean',
        ]);

        $validated['status'] = 'completed';

        $schedule->update($validated);

        // Update room status to cleaning
        $schedule->operatingRoom->update(['status' => 'cleaning']);

        // Generate invoice if requested
        if ($validated['generate_invoice'] && ! $schedule->invoice_id) {
            $invoice = $this->autoInvoiceService->generateFromSurgery($schedule);
            $schedule->update(['invoice_id' => $invoice->id]);
        }

        return back()->with('success', 'Intervention terminée avec succès');
    }

    /**
     * Cancel surgery
     */
    public function cancelSchedule(Request $request, OperatingRoomSchedule $schedule)
    {
        $validated = $request->validate([
            'cancellation_reason' => 'required|string',
        ]);

        $schedule->update([
            'status' => 'cancelled',
            'notes' => ($schedule->notes ?? '').' - Annulé: '.$validated['cancellation_reason'],
        ]);

        // Free the room
        $schedule->operatingRoom->update(['status' => 'available']);

        return back()->with('success', 'Intervention annulée');
    }
}
