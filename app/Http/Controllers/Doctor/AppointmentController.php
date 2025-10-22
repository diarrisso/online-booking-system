<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\WaitingRoom;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the doctor's appointments.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Get the doctor record
        $doctor = Doctor::where('user_id', $user->id)->first();

        if (! $doctor) {
            abort(403, 'Doctor profile not found');
        }

        $query = Appointment::where('doctor_id', $doctor->id)
            ->with(['patient', 'timeSlot', 'appointmentType']);

        // Date filter
        if ($request->has('date') && $request->date) {
            $query->whereDate('appointment_date', $request->date);
        }

        // Status filter
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Date range filter
        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('appointment_date', '>=', $request->start_date);
        }
        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('appointment_date', '<=', $request->end_date);
        }

        $appointments = $query->orderBy('appointment_date', 'desc')
            ->paginate(20)
            ->withQueryString();

        // Statistics
        $statistics = [
            'total' => Appointment::where('doctor_id', $doctor->id)->count(),
            'today' => Appointment::where('doctor_id', $doctor->id)
                ->whereDate('appointment_date', now())
                ->count(),
            'upcoming' => Appointment::where('doctor_id', $doctor->id)
                ->whereDate('appointment_date', '>', now())
                ->count(),
            'completed' => Appointment::where('doctor_id', $doctor->id)
                ->where('status', 'completed')
                ->count(),
            'cancelled' => Appointment::where('doctor_id', $doctor->id)
                ->where('status', 'cancelled')
                ->count(),
        ];

        return Inertia::render('Doctor/Appointments/Index', [
            'appointments' => $appointments,
            'filters' => $request->only(['date', 'status', 'start_date', 'end_date']),
            'statistics' => $statistics,
        ]);
    }

    /**
     * Display the specified appointment.
     */
    public function show(Request $request, Appointment $appointment)
    {
        $user = $request->user();

        // Get the doctor record
        $doctor = Doctor::where('user_id', $user->id)->first();

        if (! $doctor) {
            abort(403, 'Doctor profile not found');
        }

        // Verify appointment belongs to this doctor
        if ($appointment->doctor_id !== $doctor->id) {
            abort(403, 'You do not have access to this appointment');
        }

        $appointment->load([
            'patient.user',
            'timeSlot',
            'appointmentType',
            'medicalRecords',
            'prescriptions',
            'certificates',
        ]);

        return Inertia::render('Doctor/Appointments/Show', [
            'appointment' => $appointment,
        ]);
    }

    /**
     * Update the appointment status.
     */
    public function updateStatus(Request $request, Appointment $appointment)
    {
        $user = $request->user();

        // Get the doctor record
        $doctor = Doctor::where('user_id', $user->id)->first();

        if (! $doctor) {
            abort(403, 'Doctor profile not found');
        }

        // Verify appointment belongs to this doctor
        if ($appointment->doctor_id !== $doctor->id) {
            abort(403, 'You do not have access to this appointment');
        }

        $validated = $request->validate([
            'status' => 'required|in:confirmed,completed,cancelled,no_show',
            'notes' => 'nullable|string',
        ]);

        $appointment->update($validated);

        return redirect()->back()->with('success', 'Appointment status updated successfully');
    }

    /**
     * Display the doctor's agenda/calendar view.
     */
    public function agenda(Request $request)
    {
        $user = $request->user();

        // Get the doctor record
        $doctor = Doctor::where('user_id', $user->id)->first();

        if (! $doctor) {
            abort(403, 'Doctor profile not found');
        }

        $date = $request->get('date', now()->toDateString());

        $appointments = Appointment::where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', $date)
            ->with(['patient', 'timeSlot', 'appointmentType'])
            ->orderBy('appointment_date')
            ->get();

        // Get appointments for the week
        $weekStart = now()->parse($date)->startOfWeek();
        $weekEnd = now()->parse($date)->endOfWeek();

        $weekAppointments = Appointment::where('doctor_id', $doctor->id)
            ->whereBetween('appointment_date', [$weekStart, $weekEnd])
            ->with(['patient', 'timeSlot', 'appointmentType'])
            ->orderBy('appointment_date')
            ->get()
            ->groupBy(function ($appointment) {
                return \Carbon\Carbon::parse($appointment->appointment_date)->format('Y-m-d');
            });

        return Inertia::render('Doctor/Agenda/Index', [
            'date' => $date,
            'appointments' => $appointments,
            'weekAppointments' => $weekAppointments,
            'weekStart' => $weekStart->toDateString(),
            'weekEnd' => $weekEnd->toDateString(),
        ]);
    }

    /**
     * Display the waiting room queue.
     */
    public function waitingRoom(Request $request)
    {
        $user = $request->user();

        // Get the doctor record
        $doctor = Doctor::where('user_id', $user->id)->first();

        if (! $doctor) {
            abort(403, 'Doctor profile not found');
        }

        $today = now()->toDateString();

        // Get waiting room queue
        $waitingQueue = WaitingRoom::where('doctor_id', $doctor->id)
            ->whereHas('appointment', function ($q) use ($today) {
                $q->whereDate('appointment_date', $today);
            })
            ->whereIn('status', ['checked_in', 'waiting'])
            ->with(['patient', 'appointment.appointmentType'])
            ->orderByRaw("CASE
                WHEN priority = 'urgent' THEN 1
                WHEN priority = 'high' THEN 2
                WHEN priority = 'normal' THEN 3
                WHEN priority = 'low' THEN 4
                ELSE 5
            END")
            ->orderBy('queue_position')
            ->orderBy('checked_in_at')
            ->get();

        // In consultation
        $inConsultation = WaitingRoom::where('doctor_id', $doctor->id)
            ->whereHas('appointment', function ($q) use ($today) {
                $q->whereDate('appointment_date', $today);
            })
            ->where('status', 'in_consultation')
            ->with(['patient', 'appointment.appointmentType'])
            ->first();

        // Completed today
        $completedToday = WaitingRoom::where('doctor_id', $doctor->id)
            ->whereHas('appointment', function ($q) use ($today) {
                $q->whereDate('appointment_date', $today);
            })
            ->where('status', 'completed')
            ->with(['patient', 'appointment.appointmentType'])
            ->orderBy('consultation_ended_at', 'desc')
            ->get();

        // Statistics
        $statistics = [
            'waiting_count' => $waitingQueue->count(),
            'in_consultation_count' => $inConsultation ? 1 : 0,
            'completed_count' => $completedToday->count(),
            'avg_wait_time' => $completedToday->avg('wait_time_minutes') ?? 0,
            'avg_consultation_time' => $completedToday->avg('consultation_duration_minutes') ?? 0,
        ];

        return Inertia::render('Doctor/WaitingRoom/Index', [
            'waitingQueue' => $waitingQueue,
            'inConsultation' => $inConsultation,
            'completedToday' => $completedToday,
            'statistics' => $statistics,
        ]);
    }
}
