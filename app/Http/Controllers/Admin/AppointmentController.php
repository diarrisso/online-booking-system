<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\AppointmentType;
use App\Models\Doctor;
use App\Models\Insurance;
use App\Models\Patient;
use App\Models\TimeSlot;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class AppointmentController extends Controller
{
    /**
     * Display a listing of appointments
     *
     * @param Request $request
     * @return Response
     */
    public function index(Request $request): Response
    {
        $query = Appointment::with(['patient', 'appointmentType', 'timeSlot', 'user', 'insurance']);

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->has('from_date')) {
            $query->whereDate('appointment_date', '>=', $request->from_date);
        }

        if ($request->has('to_date')) {
            $query->whereDate('appointment_date', '<=', $request->to_date);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $appointments = $query->orderBy('appointment_date', 'desc')
            ->paginate(20);

        return Inertia::render('Admin/Appointments/Index', [
            'appointments' => $appointments,
            'filters' => $request->only(['status', 'from_date', 'to_date', 'search'])
        ]);
    }

    /**
     * Show the form for creating a new appointment
     *
     * @return Response
     */
    public function create(): Response
    {
        return Inertia::render('Admin/Appointments/Create', [
            'patients' => Patient::with('user')->orderBy('first_name')->get(),
            'doctors' => Doctor::all(),
            'appointmentTypes' => AppointmentType::all(),
            'insurances' => Insurance::all(),
            'timeSlots' => TimeSlot::where('is_available', true)->get(),
        ]);
    }

    /**
     * Store a newly created appointment
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'appointment_type_id' => 'required|exists:appointment_types,id',
            'appointment_date' => 'required|date',
            'time_slot_id' => 'required|exists:time_slots,id',
            'insurance_id' => 'nullable|exists:insurances,id',
            'note' => 'nullable|string',
            'status' => 'required|in:ausstehend,bestätigt,abgeschlossen,cancelled',
        ]);

        DB::beginTransaction();

        try {
            $timeSlot = TimeSlot::lockForUpdate()->findOrFail($validated['time_slot_id']);

            if (!$timeSlot->is_available) {
                return response()->json([
                    'success' => false,
                    'message' => 'This time slot is no longer available'
                ], 422);
            }

            $patient = Patient::findOrFail($validated['patient_id']);
            $isFirstVisit = !Appointment::where('patient_id', $patient->id)->exists();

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
                'admin_id' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Appointment created successfully',
                'appointment' => $appointment->load(['patient', 'appointmentType', 'timeSlot'])
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to create appointment', [
                'error' => $e->getMessage(),
                'admin_id' => auth()->id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create appointment: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified appointment
     *
     * @param int $id
     * @return Response
     */
    public function show(int $id): Response
    {
        $appointment = Appointment::with([
            'patient.user',
            'appointmentType',
            'timeSlot',
            'insurance',
            'user'
        ])->findOrFail($id);

        return Inertia::render('Admin/Appointments/Show', [
            'appointment' => $appointment
        ]);
    }

    /**
     * Show the form for editing the appointment
     *
     * @param int $id
     * @return Response
     */
    public function edit(int $id): Response
    {
        $appointment = Appointment::with([
            'patient',
            'appointmentType',
            'timeSlot',
            'insurance'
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
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $appointment = Appointment::findOrFail($id);

        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'appointment_type_id' => 'required|exists:appointment_types,id',
            'appointment_date' => 'required|date',
            'time_slot_id' => 'required|exists:time_slots,id',
            'insurance_id' => 'nullable|exists:insurances,id',
            'note' => 'nullable|string',
            'status' => 'required|in:ausstehend,bestätigt,abgeschlossen,cancelled',
        ]);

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
                if (!$newTimeSlot->is_available && $newTimeSlot->id != $appointment->time_slot_id) {
                    return response()->json([
                        'success' => false,
                        'message' => 'The selected time slot is not available'
                    ], 422);
                }

                $newTimeSlot->update(['is_available' => false]);
            }

            $appointment->update($validated);

            DB::commit();

            Log::info('Appointment updated by admin', [
                'appointment_id' => $appointment->id,
                'admin_id' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Appointment updated successfully',
                'appointment' => $appointment->load(['patient', 'appointmentType', 'timeSlot'])
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to update appointment', [
                'appointment_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update appointment: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified appointment
     *
     * @param int $id
     * @return JsonResponse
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
                'admin_id' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Appointment deleted successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to delete appointment', [
                'appointment_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete appointment'
            ], 500);
        }
    }

    /**
     * Update appointment status
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:ausstehend,bestätigt,abgeschlossen,cancelled'
        ]);

        try {
            $appointment = Appointment::findOrFail($id);
            $appointment->update(['status' => $validated['status']]);

            Log::info('Appointment status updated', [
                'appointment_id' => $id,
                'new_status' => $validated['status'],
                'admin_id' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully',
                'appointment' => $appointment
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to update appointment status', [
                'appointment_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update status'
            ], 500);
        }
    }
}
