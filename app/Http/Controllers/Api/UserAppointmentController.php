<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\AppointmentType;
use App\Models\TimeSlot;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UserAppointmentController extends Controller
{
    /**
     * Get all appointments for current user
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $query = Appointment::with(['patient', 'appointmentType', 'timeSlot', 'insurance'])
            ->where('user_id', Auth::id());

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter upcoming/past
        if ($request->has('filter')) {
            if ($request->filter === 'upcoming') {
                $query->where('appointment_date', '>=', now()->toDateString());
            } elseif ($request->filter === 'past') {
                $query->where('appointment_date', '<', now()->toDateString());
            }
        }

        $appointments = $query->orderBy('appointment_date', 'desc')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'appointments' => $appointments
        ]);
    }

    /**
     * Get single appointment details
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $appointment = Appointment::with([
            'patient',
            'appointmentType',
            'timeSlot',
            'insurance',
            'user'
        ])->findOrFail($id);

        // Verify ownership
        if ($appointment->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this appointment'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'appointment' => $appointment
        ]);
    }

    /**
     * Update appointment (reschedule)
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $appointment = Appointment::findOrFail($id);

        // Verify ownership
        if ($appointment->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to modify this appointment'
            ], 403);
        }

        // Only allow rescheduling if not completed or cancelled
        if (in_array($appointment->status, ['abgeschlossen', 'cancelled'])) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot modify completed or cancelled appointments'
            ], 422);
        }

        // Prevent modification if appointment is within 24 hours
        $appointmentDateTime = \Carbon\Carbon::parse($appointment->appointment_date);
        if ($appointmentDateTime->diffInHours(now()) < 24) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot modify appointments within 24 hours. Please contact us directly.'
            ], 422);
        }

        $validated = $request->validate([
            'appointment_date' => 'required|date|after:today',
            'time_slot_id' => 'required|exists:time_slots,id',
            'note' => 'nullable|string'
        ]);

        DB::beginTransaction();

        try {
            // Free old time slot
            $oldTimeSlot = TimeSlot::find($appointment->time_slot_id);
            if ($oldTimeSlot) {
                $oldTimeSlot->update(['is_available' => true]);
            }

            // Lock new time slot
            $newTimeSlot = TimeSlot::lockForUpdate()->findOrFail($validated['time_slot_id']);
            if (!$newTimeSlot->is_available) {
                return response()->json([
                    'success' => false,
                    'message' => 'This time slot is no longer available'
                ], 422);
            }

            $newTimeSlot->update(['is_available' => false]);

            // Update appointment
            $appointment->update([
                'appointment_date' => $validated['appointment_date'],
                'time_slot_id' => $validated['time_slot_id'],
                'note' => $validated['note'] ?? $appointment->note,
                'status' => 'ausstehend' // Reset to pending after modification
            ]);

            DB::commit();

            Log::info('Appointment rescheduled by user', [
                'appointment_id' => $appointment->id,
                'user_id' => Auth::id(),
                'old_date' => $appointmentDateTime->toDateString(),
                'new_date' => $validated['appointment_date']
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Appointment rescheduled successfully',
                'appointment' => $appointment->load(['appointmentType', 'timeSlot'])
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to reschedule appointment', [
                'appointment_id' => $id,
                'user_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to reschedule appointment: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cancel appointment
     *
     * @param int $id
     * @return JsonResponse
     */
    public function cancel(int $id): JsonResponse
    {
        $appointment = Appointment::findOrFail($id);

        // Verify ownership
        if ($appointment->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to cancel this appointment'
            ], 403);
        }

        // Already cancelled
        if ($appointment->status === 'cancelled') {
            return response()->json([
                'success' => false,
                'message' => 'Appointment is already cancelled'
            ], 422);
        }

        // Prevent cancellation if appointment is within 24 hours
        $appointmentDateTime = \Carbon\Carbon::parse($appointment->appointment_date);
        if ($appointmentDateTime->diffInHours(now()) < 24) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot cancel appointments within 24 hours. Please contact us directly.'
            ], 422);
        }

        DB::beginTransaction();

        try {
            // Free up time slot
            $timeSlot = TimeSlot::find($appointment->time_slot_id);
            if ($timeSlot) {
                $timeSlot->update(['is_available' => true]);
            }

            // Update status
            $appointment->update(['status' => 'cancelled']);

            DB::commit();

            Log::info('Appointment cancelled by user', [
                'appointment_id' => $appointment->id,
                'user_id' => Auth::id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Appointment cancelled successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to cancel appointment', [
                'appointment_id' => $id,
                'user_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to cancel appointment'
            ], 500);
        }
    }

    /**
     * Get available time slots for rescheduling
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function availableSlots(Request $request): JsonResponse
    {
        $request->validate([
            'date' => 'required|date',
            'appointment_type_id' => 'required|exists:appointment_types,id'
        ]);

        $slots = TimeSlot::where('is_available', true)
            ->whereDate('date', $request->date)
            ->orderBy('start_time')
            ->get();

        return response()->json([
            'success' => true,
            'slots' => $slots
        ]);
    }

    /**
     * Get appointment history statistics
     *
     * @return JsonResponse
     */
    public function statistics(): JsonResponse
    {
        $userId = Auth::id();

        $stats = [
            'total_appointments' => Appointment::where('user_id', $userId)->count(),
            'upcoming_appointments' => Appointment::where('user_id', $userId)
                ->where('appointment_date', '>=', now()->toDateString())
                ->whereIn('status', ['ausstehend', 'bestätigt'])
                ->count(),
            'past_appointments' => Appointment::where('user_id', $userId)
                ->where('appointment_date', '<', now()->toDateString())
                ->count(),
            'cancelled_appointments' => Appointment::where('user_id', $userId)
                ->where('status', 'cancelled')
                ->count(),
        ];

        return response()->json([
            'success' => true,
            'statistics' => $stats
        ]);
    }
}
