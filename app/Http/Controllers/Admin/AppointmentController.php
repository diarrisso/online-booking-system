<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAppointmentRequest;
use App\Http\Requests\Admin\UpdateAppointmentRequest;
use App\Models\Appointment;
use App\Models\AppointmentType;
use App\Models\Doctor;
use App\Models\Insurance;
use App\Models\Patient;
use App\Models\TimeSlot;
use App\QueryFilters\SearchFilter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class AppointmentController extends Controller
{
    /**
     * Display a listing of appointments with advanced filtering
     */
    public function index(Request $request): Response
    {
        $appointments = QueryBuilder::for(Appointment::class)
            ->with(['patient', 'appointmentType', 'timeSlot', 'user', 'insurance', 'doctor'])
            ->allowedFilters([
                // Search by patient name/email
                AllowedFilter::custom('search', new SearchFilter([
                    'patient.first_name',
                    'patient.last_name',
                    'patient.email',
                ])),

                // Status filter (handle 'all' value)
                AllowedFilter::callback('status', function ($query, $value) {
                    if ($value !== 'all') {
                        $query->where('status', $value);
                    }
                }),

                // Date range filters
                AllowedFilter::callback('from_date', function ($query, $value) {
                    $query->whereDate('appointment_date', '>=', $value);
                }),
                AllowedFilter::callback('to_date', function ($query, $value) {
                    $query->whereDate('appointment_date', '<=', $value);
                }),

                // Exact filters
                AllowedFilter::exact('doctor_id'),
                AllowedFilter::exact('appointment_type_id'),
                AllowedFilter::exact('patient_id'),

                // Model scopes
                AllowedFilter::scope('today'),
                AllowedFilter::scope('upcoming'),
                AllowedFilter::scope('past'),
                AllowedFilter::scope('confirmed'),
                AllowedFilter::scope('pending_confirmation', 'pendingConfirmation'),
                AllowedFilter::scope('this_week', 'thisWeek'),
                AllowedFilter::scope('this_month', 'thisMonth'),
                AllowedFilter::scope('cancelled'),
                AllowedFilter::scope('with_insurance', 'withInsurance'),
            ])
            ->allowedSorts([
                'appointment_date',
                'created_at',
                'status',
            ])
            ->defaultSort('-appointment_date')
            ->paginate($request->get('per_page', 20))
            ->withQueryString();

        return Inertia::render('Admin/Appointments/Index', [
            'appointments' => $appointments,
            'filters' => $request->only([
                'status',
                'from_date',
                'to_date',
                'search',
                'doctor_id',
                'appointment_type_id',
                'sort',
                'per_page',
            ]),
        ]);
    }

    /**
     * Show the form for creating a new appointment
     */
    public function create(): Response
    {
        return Inertia::render('Admin/Appointments/Create', [
            'patients' => Patient::with('user')->orderBy('first_name')->get(),
            'doctors' => Doctor::all(),
            'appointmentTypes' => AppointmentType::all(),
            'insurances' => Insurance::all(),
        ]);
    }

    /**
     * Store a newly created appointment
     */
    public function store(StoreAppointmentRequest $request): JsonResponse
    {
        $validated = $request->validated();

        DB::beginTransaction();

        try {
            $timeSlot = TimeSlot::lockForUpdate()->findOrFail($validated['time_slot_id']);

            if (! $timeSlot->is_available) {
                return response()->json([
                    'success' => false,
                    'message' => 'This time slot is no longer available',
                ], 422);
            }

            $patient = Patient::findOrFail($validated['patient_id']);
            $isFirstVisit = ! Appointment::where('patient_id', $patient->id)->exists();

            $appointment = Appointment::create([
                'patient_id' => $validated['patient_id'],
                'user_id' => $patient->user_id,
                'appointment_type_id' => $validated['appointment_type_id'],
                'appointment_date' => $validated['appointment_date'],
                'time_slot_id' => $validated['time_slot_id'],
                'insurance_id' => $validated['insurance_id'] ?? null,
                'note' => $validated['note'] ?? null,
                'status' => $validated['status'],
                'is_first_visit' => $isFirstVisit,
            ]);

            $timeSlot->update(['is_available' => false]);

            DB::commit();

            Log::info('Appointment created by admin', [
                'appointment_id' => $appointment->id,
                'admin_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Appointment created successfully',
                'appointment' => $appointment->load(['patient', 'appointmentType', 'timeSlot']),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to create appointment', [
                'error' => $e->getMessage(),
                'admin_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create appointment: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified appointment
     */
    public function show(int $id): Response
    {
        $appointment = Appointment::with([
            'patient.user',
            'appointmentType',
            'timeSlot',
            'insurance',
            'user',
        ])->findOrFail($id);

        return Inertia::render('Admin/Appointments/Show', [
            'appointment' => $appointment,
        ]);
    }

    /**
     * Show the form for editing the appointment
     */
    public function edit(int $id): Response
    {
        $appointment = Appointment::with([
            'patient',
            'appointmentType',
            'timeSlot',
            'insurance',
        ])->findOrFail($id);

        return Inertia::render('Admin/Appointments/Edit', [
            'appointment' => $appointment,
            'patients' => Patient::with('user')->orderBy('first_name')->get(),
            'doctors' => Doctor::all(),
            'appointmentTypes' => AppointmentType::all(),
            'insurances' => Insurance::all(),
            'timeSlots' => TimeSlot::where('is_available', true)
                ->orWhere('id', $appointment->time_slot_id)
                ->get(),
        ]);
    }

    /**
     * Update the specified appointment
     */
    public function update(UpdateAppointmentRequest $request, int $id): JsonResponse
    {
        $appointment = Appointment::findOrFail($id);

        $validated = $request->validated();

        DB::beginTransaction();

        try {
            // Free old time slot if changing
            if ($appointment->time_slot_id != $validated['time_slot_id']) {
                $oldTimeSlot = TimeSlot::find($appointment->time_slot_id);
                if ($oldTimeSlot) {
                    $oldTimeSlot->update(['is_available' => true]);
                }

                // Lock new time slot
                $newTimeSlot = TimeSlot::lockForUpdate()->findOrFail($validated['time_slot_id']);
                if (! $newTimeSlot->is_available && $newTimeSlot->id != $appointment->time_slot_id) {
                    return response()->json([
                        'success' => false,
                        'message' => 'The selected time slot is not available',
                    ], 422);
                }

                $newTimeSlot->update(['is_available' => false]);
            }

            $appointment->update($validated);

            DB::commit();

            Log::info('Appointment updated by admin', [
                'appointment_id' => $appointment->id,
                'admin_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Appointment updated successfully',
                'appointment' => $appointment->load(['patient', 'appointmentType', 'timeSlot']),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to update appointment', [
                'appointment_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update appointment: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified appointment
     */
    public function destroy(int $id): JsonResponse
    {
        DB::beginTransaction();

        try {
            $appointment = Appointment::findOrFail($id);

            // Free up the time slot
            $timeSlot = TimeSlot::find($appointment->time_slot_id);
            if ($timeSlot) {
                $timeSlot->update(['is_available' => true]);
            }

            $appointment->delete();

            DB::commit();

            Log::info('Appointment deleted by admin', [
                'appointment_id' => $id,
                'admin_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Appointment deleted successfully',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to delete appointment', [
                'appointment_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete appointment',
            ], 500);
        }
    }

    /**
     * Update appointment status
     */
    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:ausstehend,bestätigt,abgeschlossen,cancelled',
        ]);

        try {
            $appointment = Appointment::findOrFail($id);
            $appointment->update(['status' => $validated['status']]);

            Log::info('Appointment status updated', [
                'appointment_id' => $id,
                'new_status' => $validated['status'],
                'admin_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully',
                'appointment' => $appointment,
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to update appointment status', [
                'appointment_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update status',
            ], 500);
        }
    }
}
