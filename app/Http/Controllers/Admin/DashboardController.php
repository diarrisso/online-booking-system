<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard
     *
     * @return Response
     */
    public function index(): Response
    {
        // Statistics
        $stats = [
            'total_patients' => Patient::count(),
            'total_appointments' => Appointment::count(),
            'total_doctors' => Doctor::count(),
            'pending_appointments' => Appointment::where('status', 'ausstehend')->count(),
            'confirmed_appointments' => Appointment::where('status', 'bestätigt')->count(),
            'completed_appointments' => Appointment::where('status', 'abgeschlossen')->count(),
            'cancelled_appointments' => Appointment::where('status', 'cancelled')->count(),
        ];

        // Recent appointments
        $recentAppointments = Appointment::with(['patient', 'appointmentType', 'timeSlot', 'user'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Appointments by day (last 30 days)
        $appointmentsByDay = Appointment::select(
                DB::raw('DATE(appointment_date) as date'),
                DB::raw('count(*) as count')
            )
            ->where('appointment_date', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Appointments by status
        $appointmentsByStatus = Appointment::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->status => $item->count];
            });

        // Appointments by type
        $appointmentsByType = Appointment::select('appointment_type_id', DB::raw('count(*) as count'))
            ->with('appointmentType')
            ->groupBy('appointment_type_id')
            ->get()
            ->map(function ($item) {
                return [
                    'type' => $item->appointmentType->name ?? 'Unknown',
                    'count' => $item->count
                ];
            });

        // Recent patients
        $recentPatients = Patient::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Today's appointments
        $todayAppointments = Appointment::with(['patient', 'appointmentType', 'timeSlot'])
            ->whereDate('appointment_date', today())
            ->orderBy('appointment_date')
            ->get();

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'recentAppointments' => $recentAppointments,
            'appointmentsByDay' => $appointmentsByDay,
            'appointmentsByStatus' => $appointmentsByStatus,
            'appointmentsByType' => $appointmentsByType,
            'recentPatients' => $recentPatients,
            'todayAppointments' => $todayAppointments,
        ]);
    }

    /**
     * Get dashboard statistics API
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function statistics()
    {
        $stats = [
            'total_patients' => Patient::count(),
            'new_patients_this_month' => Patient::whereMonth('created_at', now()->month)->count(),
            'total_appointments' => Appointment::count(),
            'appointments_this_month' => Appointment::whereMonth('created_at', now()->month)->count(),
            'total_doctors' => Doctor::count(),
            'active_users' => User::whereNotNull('email_verified_at')->count(),
        ];

        return response()->json([
            'success' => true,
            'statistics' => $stats
        ]);
    }
}
