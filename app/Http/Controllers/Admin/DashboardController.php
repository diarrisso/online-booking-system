<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use App\Models\MedicalRecord;
use App\Models\Prescription;
use App\Models\Invoice;
use App\Models\AccessLog;
use App\Models\WaitingRoom;
use App\Models\MedicalInventory;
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
            'new_patients_this_month' => Patient::whereMonth('created_at', now()->month)->count(),
            'total_appointments' => Appointment::count(),
            'total_doctors' => Doctor::count(),
            'pending_appointments' => Appointment::where('status', 'ausstehend')->count(),
            'confirmed_appointments' => Appointment::where('status', 'bestätigt')->count(),
            'completed_appointments' => Appointment::where('status', 'abgeschlossen')->count(),
            'cancelled_appointments' => Appointment::where('status', 'cancelled')->count(),

            // Medical stats
            'total_medical_records' => MedicalRecord::count(),
            'total_prescriptions' => Prescription::count(),
            'prescriptions_this_month' => Prescription::whereMonth('created_at', now()->month)->count(),

            // Financial stats
            'total_revenue' => Invoice::sum('total'),
            'revenue_this_month' => Invoice::whereMonth('created_at', now()->month)->sum('total'),
            'pending_payments' => Invoice::where('payment_status', 'pending')->sum('balance'),
            'paid_invoices' => Invoice::where('payment_status', 'paid')->count(),

            // Today
            'today_appointments' => Appointment::whereDate('appointment_date', today())->count(),
            'today_consultations' => MedicalRecord::whereDate('created_at', today())->count(),

            // Waiting room
            'waiting_patients' => WaitingRoom::whereIn('status', ['checked_in', 'waiting'])->count(),

            // Inventory alerts
            'low_stock_items' => MedicalInventory::where('is_low_stock', true)->count(),
            'expired_items' => MedicalInventory::where('is_expired', true)->count(),
        ];

        // Recent appointments
        $recentAppointments = Appointment::with(['patient.user', 'appointmentType', 'timeSlot'])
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

        // Revenue by month (last 12 months)
        $revenueByMonth = Invoice::select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('sum(total) as revenue'),
                DB::raw('sum(balance) as pending')
            )
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Recent patients
        $recentPatients = Patient::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Today's appointments
        $todayAppointments = Appointment::with(['patient.user', 'appointmentType', 'timeSlot'])
            ->whereDate('appointment_date', today())
            ->orderBy('appointment_date')
            ->get();

        // Waiting room
        $waitingRoom = WaitingRoom::with(['appointment.patient.user', 'appointment.doctor.user'])
            ->whereIn('status', ['checked_in', 'waiting'])
            ->orderBy('queue_position')
            ->get();

        // Recent access logs (security)
        $recentAccessLogs = AccessLog::with(['user', 'patient.user'])
            ->where('accessed_at', '>=', now()->subDays(7))
            ->orderBy('accessed_at', 'desc')
            ->limit(10)
            ->get();

        // Flagged access logs
        $flaggedAccess = AccessLog::with(['user', 'patient.user'])
            ->where('is_flagged', true)
            ->orWhere('is_legitimate_access', false)
            ->orderBy('accessed_at', 'desc')
            ->limit(5)
            ->get();

        // Low stock inventory
        $lowStockItems = MedicalInventory::where('is_low_stock', true)
            ->orderBy('quantity')
            ->limit(10)
            ->get();

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'recentAppointments' => $recentAppointments,
            'appointmentsByDay' => $appointmentsByDay,
            'revenueByMonth' => $revenueByMonth,
            'recentPatients' => $recentPatients,
            'todayAppointments' => $todayAppointments,
            'waitingRoom' => $waitingRoom,
            'recentAccessLogs' => $recentAccessLogs,
            'flaggedAccess' => $flaggedAccess,
            'lowStockItems' => $lowStockItems,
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
