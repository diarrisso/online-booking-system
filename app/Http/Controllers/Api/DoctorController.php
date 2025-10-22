<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\WaitingRoom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorController extends Controller
{
    /**
     * Get doctor's profile
     */
    public function profile()
    {
        $user = Auth::user();

        // Vérifier que l'utilisateur est médecin
        if (! $user->hasRole('doctor')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $doctor = Doctor::where('user_id', $user->id)
            ->with(['user', 'specialization'])
            ->first();

        if (! $doctor) {
            return response()->json(['message' => 'Doctor profile not found'], 404);
        }

        return response()->json([
            'doctor' => $doctor,
        ]);
    }

    /**
     * Get doctor's agenda for a specific date
     */
    public function agenda(Request $request)
    {
        $validated = $request->validate([
            'date' => 'nullable|date',
        ]);

        $user = Auth::user();
        $doctor = Doctor::where('user_id', $user->id)->first();

        if (! $doctor) {
            return response()->json(['message' => 'Doctor profile not found'], 404);
        }

        $date = $validated['date'] ?? now()->toDateString();

        $appointments = Appointment::where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', $date)
            ->with(['patient.user', 'timeSlot', 'appointmentType'])
            ->orderBy('appointment_date')
            ->get();

        return response()->json([
            'date' => $date,
            'appointments' => $appointments,
            'statistics' => [
                'total' => $appointments->count(),
                'confirmed' => $appointments->where('status', 'confirmed')->count(),
                'completed' => $appointments->where('status', 'completed')->count(),
                'cancelled' => $appointments->where('status', 'cancelled')->count(),
                'no_show' => $appointments->where('status', 'no_show')->count(),
            ],
        ]);
    }

    /**
     * Get doctor's appointments for a date range
     */
    public function appointments(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'nullable|in:pending,confirmed,completed,cancelled,no_show',
        ]);

        $user = Auth::user();
        $doctor = Doctor::where('user_id', $user->id)->first();

        if (! $doctor) {
            return response()->json(['message' => 'Doctor profile not found'], 404);
        }

        $query = Appointment::where('doctor_id', $doctor->id)
            ->with(['patient.user', 'timeSlot', 'appointmentType']);

        if (isset($validated['start_date'])) {
            $query->whereDate('appointment_date', '>=', $validated['start_date']);
        }

        if (isset($validated['end_date'])) {
            $query->whereDate('appointment_date', '<=', $validated['end_date']);
        }

        if (isset($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        $appointments = $query->orderBy('appointment_date')
            ->orderBy('created_at')
            ->paginate(20);

        return response()->json($appointments);
    }

    /**
     * Get a specific appointment details
     */
    public function showAppointment($id)
    {
        $user = Auth::user();
        $doctor = Doctor::where('user_id', $user->id)->first();

        if (! $doctor) {
            return response()->json(['message' => 'Doctor profile not found'], 404);
        }

        $appointment = Appointment::where('doctor_id', $doctor->id)
            ->where('id', $id)
            ->with(['patient.user', 'timeSlot', 'appointmentType', 'medicalRecords', 'prescriptions', 'certificates'])
            ->first();

        if (! $appointment) {
            return response()->json(['message' => 'Appointment not found'], 404);
        }

        return response()->json([
            'appointment' => $appointment,
        ]);
    }

    /**
     * Update appointment status
     */
    public function updateAppointmentStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:confirmed,completed,cancelled,no_show',
            'notes' => 'nullable|string',
        ]);

        $user = Auth::user();
        $doctor = Doctor::where('user_id', $user->id)->first();

        if (! $doctor) {
            return response()->json(['message' => 'Doctor profile not found'], 404);
        }

        $appointment = Appointment::where('doctor_id', $doctor->id)
            ->where('id', $id)
            ->first();

        if (! $appointment) {
            return response()->json(['message' => 'Appointment not found'], 404);
        }

        $appointment->update($validated);

        return response()->json([
            'message' => 'Appointment status updated successfully',
            'appointment' => $appointment->fresh(),
        ]);
    }

    /**
     * Get waiting room queue for the doctor
     */
    public function waitingRoom()
    {
        $user = Auth::user();
        $doctor = Doctor::where('user_id', $user->id)->first();

        if (! $doctor) {
            return response()->json(['message' => 'Doctor profile not found'], 404);
        }

        $today = now()->toDateString();

        $waiting = WaitingRoom::where('doctor_id', $doctor->id)
            ->whereHas('appointment', function ($q) use ($today) {
                $q->whereDate('appointment_date', $today);
            })
            ->whereIn('status', ['checked_in', 'waiting'])
            ->with(['patient.user', 'appointment'])
            ->orderByRaw("CASE
                WHEN priority = 'urgent' THEN 1
                WHEN priority = 'high' THEN 2
                WHEN priority = 'normal' THEN 3
                WHEN priority = 'low' THEN 4
                ELSE 5
            END")
            ->orderBy('queue_position', 'asc')
            ->orderBy('checked_in_at', 'asc')
            ->get();

        $inConsultation = WaitingRoom::where('doctor_id', $doctor->id)
            ->whereHas('appointment', function ($q) use ($today) {
                $q->whereDate('appointment_date', $today);
            })
            ->where('status', 'in_consultation')
            ->with(['patient.user', 'appointment'])
            ->get();

        return response()->json([
            'waiting' => $waiting,
            'in_consultation' => $inConsultation,
            'statistics' => [
                'waiting_count' => $waiting->count(),
                'in_consultation_count' => $inConsultation->count(),
                'urgent_count' => $waiting->where('priority', 'urgent')->count(),
                'avg_wait_time' => WaitingRoom::where('doctor_id', $doctor->id)
                    ->whereHas('appointment', function ($q) use ($today) {
                        $q->whereDate('appointment_date', $today);
                    })
                    ->where('status', 'completed')
                    ->avg('wait_time_minutes') ?? 0,
            ],
        ]);
    }

    /**
     * Get doctor's patients list
     */
    public function patients(Request $request)
    {
        $user = Auth::user();
        $doctor = Doctor::where('user_id', $user->id)->first();

        if (! $doctor) {
            return response()->json(['message' => 'Doctor profile not found'], 404);
        }

        // Get patients who have had appointments with this doctor
        $query = Patient::whereHas('appointments', function ($q) use ($doctor) {
            $q->where('doctor_id', $doctor->id);
        })
            ->with('user')
            ->withCount([
                'appointments' => function ($q) use ($doctor) {
                    $q->where('doctor_id', $doctor->id);
                },
                'medicalRecords' => function ($q) use ($doctor) {
                    $q->where('doctor_id', $doctor->id);
                },
            ]);

        // Search filter
        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $patients = $query->paginate(20);

        return response()->json($patients);
    }

    /**
     * Get a specific patient's details
     */
    public function showPatient($id)
    {
        $user = Auth::user();
        $doctor = Doctor::where('user_id', $user->id)->first();

        if (! $doctor) {
            return response()->json(['message' => 'Doctor profile not found'], 404);
        }

        $patient = Patient::where('id', $id)
            ->with([
                'user',
                'appointments' => function ($q) use ($doctor) {
                    $q->where('doctor_id', $doctor->id)
                        ->orderBy('appointment_date', 'desc')
                        ->limit(10);
                },
                'medicalRecords' => function ($q) use ($doctor) {
                    $q->where('doctor_id', $doctor->id)
                        ->orderBy('record_date', 'desc')
                        ->limit(10);
                },
                'prescriptions' => function ($q) use ($doctor) {
                    $q->where('doctor_id', $doctor->id)
                        ->orderBy('prescription_date', 'desc')
                        ->limit(5);
                },
            ])
            ->first();

        if (! $patient) {
            return response()->json(['message' => 'Patient not found'], 404);
        }

        // Verify doctor has treated this patient
        if ($patient->appointments->isEmpty()) {
            return response()->json(['message' => 'You do not have access to this patient'], 403);
        }

        return response()->json([
            'patient' => $patient,
        ]);
    }

    /**
     * Get doctor's statistics
     */
    public function statistics(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $user = Auth::user();
        $doctor = Doctor::where('user_id', $user->id)->first();

        if (! $doctor) {
            return response()->json(['message' => 'Doctor profile not found'], 404);
        }

        $startDate = $validated['start_date'] ?? now()->subDays(30)->toDateString();
        $endDate = $validated['end_date'] ?? now()->toDateString();

        $appointments = Appointment::where('doctor_id', $doctor->id)
            ->whereBetween('appointment_date', [$startDate, $endDate])
            ->get();

        $waitingRooms = WaitingRoom::where('doctor_id', $doctor->id)
            ->whereHas('appointment', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('appointment_date', [$startDate, $endDate]);
            })
            ->get();

        return response()->json([
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
            'appointments' => [
                'total' => $appointments->count(),
                'completed' => $appointments->where('status', 'completed')->count(),
                'cancelled' => $appointments->where('status', 'cancelled')->count(),
                'no_show' => $appointments->where('status', 'no_show')->count(),
            ],
            'patients' => [
                'total' => Patient::whereHas('appointments', function ($q) use ($doctor, $startDate, $endDate) {
                    $q->where('doctor_id', $doctor->id)
                        ->whereBetween('appointment_date', [$startDate, $endDate]);
                })->count(),
            ],
            'waiting_times' => [
                'average' => round($waitingRooms->where('status', 'completed')->avg('wait_time_minutes') ?? 0),
                'max' => $waitingRooms->where('status', 'completed')->max('wait_time_minutes') ?? 0,
            ],
            'consultation_times' => [
                'average' => round($waitingRooms->where('status', 'completed')->avg('consultation_duration_minutes') ?? 0),
            ],
        ]);
    }
}
