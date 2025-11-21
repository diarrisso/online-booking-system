<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use App\Models\DeliveryRoom;
use App\Models\Doctor;
use App\Models\Patient;
use App\Services\AutoInvoiceService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class DeliveryRoomController extends Controller
{
    public function __construct(
        private AutoInvoiceService $autoInvoiceService
    ) {}

    /**
     * Display delivery rooms list
     */
    public function index(): Response
    {
        $rooms = DeliveryRoom::with('department')
            ->withCount([
                'deliveries as deliveries_today' => function ($q) {
                    $q->whereDate('delivery_datetime', today());
                },
            ])
            ->get();

        $stats = [
            'total_rooms' => DeliveryRoom::count(),
            'available_rooms' => DeliveryRoom::where('status', 'available')->count(),
            'deliveries_today' => Delivery::whereDate('delivery_datetime', today())->count(),
            'deliveries_this_month' => Delivery::whereMonth('delivery_datetime', now()->month)->count(),
        ];

        return Inertia::render('Admin/DeliveryRooms/Index', [
            'rooms' => $rooms,
            'stats' => $stats,
        ]);
    }

    /**
     * Store new delivery room
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_id' => 'nullable|exists:hospital_departments,id',
            'room_number' => 'required|string|max:20|unique:delivery_rooms,room_number',
            'room_name' => 'required|string|max:100',
            'room_type' => 'required|in:standard,high_risk,c_section,ldr,birthing_center',
            'has_nicu_access' => 'boolean',
            'has_epidural_capability' => 'boolean',
            'has_fetal_monitor' => 'boolean',
            'equipment_list' => 'nullable|array',
            'base_rate' => 'nullable|numeric|min:0',
        ]);

        $validated['status'] = 'available';

        DeliveryRoom::create($validated);

        return back()->with('success', 'Salle d\'accouchement créée avec succès');
    }

    /**
     * Update delivery room
     */
    public function update(Request $request, DeliveryRoom $deliveryRoom)
    {
        $validated = $request->validate([
            'room_name' => 'required|string|max:100',
            'room_type' => 'required|in:standard,high_risk,c_section,ldr,birthing_center',
            'has_nicu_access' => 'boolean',
            'has_epidural_capability' => 'boolean',
            'has_fetal_monitor' => 'boolean',
            'equipment_list' => 'nullable|array',
            'base_rate' => 'nullable|numeric|min:0',
            'status' => 'required|in:available,occupied,cleaning,maintenance,out_of_service',
        ]);

        $deliveryRoom->update($validated);

        return back()->with('success', 'Salle d\'accouchement mise à jour');
    }

    /**
     * Display deliveries list
     */
    public function deliveries(Request $request): Response
    {
        $deliveries = QueryBuilder::for(Delivery::class)
            ->with([
                'patient.user',
                'deliveryRoom',
                'doctor.user',
                'pediatrician.user',
            ])
            ->allowedFilters([
                AllowedFilter::exact('status'),
                AllowedFilter::exact('delivery_type'),
                AllowedFilter::exact('delivery_room_id'),
                AllowedFilter::exact('doctor_id'),
                AllowedFilter::exact('pregnancy_type'),
                AllowedFilter::callback('date', fn ($query, $value) => $query->whereDate('delivery_datetime', $value)),
            ])
            ->allowedSorts([
                'delivery_datetime',
                'admission_datetime',
                'delivery_type',
                'status',
                'gestational_weeks',
            ])
            ->defaultSort('-delivery_datetime')
            ->paginate($request->get('per_page', 20))
            ->withQueryString();

        $rooms = DeliveryRoom::where('status', '!=', 'out_of_service')->get();
        $patients = Patient::with('user')->get();
        $doctors = Doctor::with('user')->active()->get();

        return Inertia::render('Admin/DeliveryRooms/Deliveries', [
            'deliveries' => $deliveries,
            'rooms' => $rooms,
            'patients' => $patients,
            'doctors' => $doctors,
            'filters' => $request->only(['filter', 'sort', 'per_page']),
        ]);
    }

    /**
     * Store new delivery
     */
    public function storeDelivery(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'delivery_room_id' => 'required|exists:delivery_rooms,id',
            'doctor_id' => 'required|exists:doctors,id',
            'pediatrician_id' => 'nullable|exists:doctors,id',
            'admission_datetime' => 'required|date',
            'delivery_datetime' => 'nullable|date|after:admission_datetime',
            'delivery_type' => 'required|in:natural,assisted,forceps,vacuum,cesarean,emergency_cesarean,vbac',
            'pregnancy_type' => 'required|in:single,twins,triplets,multiple',
            'gestational_weeks' => 'required|integer|min:20|max:45',
            'had_epidural' => 'boolean',
            'complications' => 'nullable|string',
            'maternal_condition' => 'nullable|string',
        ]);

        $validated['status'] = $validated['delivery_datetime'] ? 'completed' : 'in_progress';

        $delivery = Delivery::create($validated);

        // Update room status
        $delivery->deliveryRoom->update(['status' => 'occupied']);

        return back()->with('success', 'Accouchement enregistré avec succès');
    }

    /**
     * Update delivery
     */
    public function updateDelivery(Request $request, Delivery $delivery)
    {
        $validated = $request->validate([
            'delivery_datetime' => 'nullable|date',
            'delivery_type' => 'required|in:natural,assisted,forceps,vacuum,cesarean,emergency_cesarean,vbac',
            'had_epidural' => 'boolean',
            'complications' => 'nullable|string',
            'maternal_condition' => 'nullable|string',
            'baby_details' => 'nullable|array',
            'baby_details.*.gender' => 'required|in:male,female',
            'baby_details.*.weight_grams' => 'required|integer|min:300',
            'baby_details.*.length_cm' => 'required|numeric|min:20',
            'baby_details.*.apgar_1min' => 'required|integer|min:0|max:10',
            'baby_details.*.apgar_5min' => 'required|integer|min:0|max:10',
            'baby_details.*.complications' => 'nullable|string',
        ]);

        if ($validated['delivery_datetime']) {
            $validated['status'] = 'completed';
        }

        $delivery->update($validated);

        return back()->with('success', 'Accouchement mis à jour');
    }

    /**
     * Complete delivery
     */
    public function completeDelivery(Request $request, Delivery $delivery)
    {
        $validated = $request->validate([
            'delivery_datetime' => 'required|date|after:admission_datetime',
            'delivery_type' => 'required|in:natural,assisted,forceps,vacuum,cesarean,emergency_cesarean,vbac',
            'had_epidural' => 'boolean',
            'complications' => 'nullable|string',
            'maternal_condition' => 'required|string',
            'baby_details' => 'required|array|min:1',
            'baby_details.*.gender' => 'required|in:male,female',
            'baby_details.*.weight_grams' => 'required|integer|min:300',
            'baby_details.*.length_cm' => 'required|numeric|min:20',
            'baby_details.*.apgar_1min' => 'required|integer|min:0|max:10',
            'baby_details.*.apgar_5min' => 'required|integer|min:0|max:10',
            'baby_details.*.complications' => 'nullable|string',
            'postpartum_notes' => 'nullable|string',
            'total_cost' => 'nullable|numeric|min:0',
            'generate_invoice' => 'boolean',
        ]);

        $validated['status'] = 'completed';

        $delivery->update($validated);

        // Update room status to cleaning
        $delivery->deliveryRoom->update(['status' => 'cleaning']);

        // Generate invoice if requested
        if ($validated['generate_invoice'] && ! $delivery->invoice_id) {
            $invoice = $this->autoInvoiceService->generateFromDelivery($delivery);
            $delivery->update(['invoice_id' => $invoice->id]);
        }

        return back()->with('success', 'Accouchement terminé avec succès. Facture générée.');
    }

    /**
     * Show delivery details
     */
    public function showDelivery(Delivery $delivery): Response
    {
        $delivery->load([
            'patient.user',
            'deliveryRoom.department',
            'doctor.user',
            'pediatrician.user',
            'invoice',
        ]);

        return Inertia::render('Admin/DeliveryRooms/Show', [
            'delivery' => $delivery,
        ]);
    }
}
