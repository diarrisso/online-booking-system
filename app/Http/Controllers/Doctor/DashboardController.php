<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\WaitingRoom;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    /**
     * Display the doctor's dashboard.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Get the doctor record
        $doctor = Doctor::where('user_id', $user->id)
            ->with('specialization')
            ->first();

        if (! $doctor) {
            abort(403, 'Doctor profile not found');
        }

        $today = now()->toDateString();
        $thisMonth = now()->month;
        $thisYear = now()->year;

        // Today's appointments
        $todayAppointments = Appointment::where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', $today)
            ->with(['patient', 'timeSlot', 'appointmentType'])
            ->orderBy('appointment_date')
            ->get();

        // Upcoming appointments (next 7 days)
        $upcomingAppointments = Appointment::where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', '>', $today)
            ->whereDate('appointment_date', '<=', now()->addDays(7))
            ->with(['patient', 'timeSlot', 'appointmentType'])
            ->orderBy('appointment_date')
            ->limit(10)
            ->get();

        // Waiting room today
        $waitingRoomQueue = WaitingRoom::where('doctor_id', $doctor->id)
            ->whereHas('appointment', function ($q) use ($today) {
                $q->whereDate('appointment_date', $today);
            })
            ->whereIn('status', ['checked_in', 'waiting', 'in_consultation'])
            ->with(['patient', 'appointment'])
            ->orderBy('queue_position')
            ->get();

        // Statistics
        $statistics = [
            'today' => [
                'total_appointments' => $todayAppointments->count(),
                'confirmed' => $todayAppointments->where('status', 'confirmed')->count(),
                'completed' => $todayAppointments->where('status', 'completed')->count(),
                'cancelled' => $todayAppointments->where('status', 'cancelled')->count(),
                'no_show' => $todayAppointments->where('status', 'no_show')->count(),
            ],
            'month' => [
                'total_appointments' => Appointment::where('doctor_id', $doctor->id)
                    ->whereMonth('appointment_date', $thisMonth)
                    ->whereYear('appointment_date', $thisYear)
                    ->count(),
                'completed' => Appointment::where('doctor_id', $doctor->id)
                    ->whereMonth('appointment_date', $thisMonth)
                    ->whereYear('appointment_date', $thisYear)
                    ->where('status', 'completed')
                    ->count(),
                'revenue' => 0, // To be calculated from invoices
            ],
            'patients' => [
                'total' => Patient::whereHas('appointments', function ($q) use ($doctor) {
                    $q->where('doctor_id', $doctor->id);
                })->count(),
                'new_this_month' => Patient::whereHas('appointments', function ($q) use ($doctor, $thisMonth, $thisYear) {
                    $q->where('doctor_id', $doctor->id)
                        ->whereMonth('created_at', $thisMonth)
                        ->whereYear('created_at', $thisYear);
                })->count(),
            ],
            'waiting_room' => [
                'waiting_count' => $waitingRoomQueue->whereIn('status', ['checked_in', 'waiting'])->count(),
                'in_consultation_count' => $waitingRoomQueue->where('status', 'in_consultation')->count(),
                'avg_wait_time' => WaitingRoom::where('doctor_id', $doctor->id)
                    ->whereHas('appointment', function ($q) use ($today) {
                        $q->whereDate('appointment_date', $today);
                    })
                    ->where('status', 'completed')
                    ->avg('wait_time_minutes') ?? 0,
            ],
        ];

        // Recent patients (last 10 unique patients)
        $recentPatients = Patient::whereHas('appointments', function ($q) use ($doctor) {
            $q->where('doctor_id', $doctor->id);
        })
            ->with(['user', 'appointments' => function ($q) use ($doctor) {
                $q->where('doctor_id', $doctor->id)
                    ->orderBy('appointment_date', 'desc')
                    ->limit(1);
            }])
            ->withCount(['appointments' => function ($q) use ($doctor) {
                $q->where('doctor_id', $doctor->id);
            }])
            ->orderByDesc(function ($query) use ($doctor) {
                $query->select('appointment_date')
                    ->from('appointments')
                    ->where('doctor_id', $doctor->id)
                    ->whereColumn('patient_id', 'patients.id')
                    ->orderBy('appointment_date', 'desc')
                    ->limit(1);
            })
            ->limit(10)
            ->get();

        return Inertia::render('Doctor/Dashboard', [
            'doctor' => $doctor,
            'todayAppointments' => $todayAppointments,
            'upcomingAppointments' => $upcomingAppointments,
            'waitingRoomQueue' => $waitingRoomQueue,
            'recentPatients' => $recentPatients,
            'statistics' => $statistics,
        ]);
    }
}
