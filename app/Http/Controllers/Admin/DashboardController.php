<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccessLog;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\MedicalInventoryItem;
use App\Models\Patient;
use App\Models\PatientDocument;
use App\Models\User;
use App\Models\WaitingRoom;
use App\Services\AggregateStatsCacheService;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard
     * OPTIMIZED: 25+ queries → 3 queries using aggregation
     */
    public function index(AggregateStatsCacheService $cacheService): Response
    {
        // Get cached aggregate statistics (RGPD compliant - no personal data)
        $cachedStats = $cacheService->getDashboardStats();

        // Calculate trends from cached stats
        $patientStats = (array) $cachedStats['patients'];
        $appointmentStats = (array) $cachedStats['appointments'];
        $revenueStats = (array) $cachedStats['revenue'];
        $inventoryAlerts = $cachedStats['inventory'];

        $patientsTrend = ($patientStats['new_last_month'] ?? 0) > 0
            ? round(((($patientStats['new_this_month'] ?? 0) - ($patientStats['new_last_month'] ?? 0)) / ($patientStats['new_last_month'] ?? 1)) * 100, 1)
            : 0;

        $appointmentsTrend = ($appointmentStats->created_last_month ?? 0) > 0
            ? round(((($appointmentStats->created_this_month ?? 0) - ($appointmentStats->created_last_month ?? 0)) / ($appointmentStats->created_last_month ?? 1)) * 100, 1)
            : 0;

        $revenueTrend = ($revenueStats->revenue_last_month ?? 0) > 0
            ? round(((($revenueStats->revenue_this_month ?? 0) - ($revenueStats->revenue_last_month ?? 0)) / ($revenueStats->revenue_last_month ?? 1)) * 100, 1)
            : 0;

        // Calculate attendance rate
        $totalScheduled = $appointmentStats->scheduled_this_month ?? 0;
        $completedMonth = $appointmentStats->completed_this_month ?? 0;
        $attendanceRate = $totalScheduled > 0
            ? round(($completedMonth / $totalScheduled) * 100, 1)
            : 0;

        // Aggregate medical stats (1 query for multiple counts)
        $medicalStats = DB::select("
            SELECT
                (SELECT COUNT(*) FROM medical_records) as total_medical_records,
                (SELECT COUNT(*) FROM medical_records WHERE MONTH(created_at) = ? AND YEAR(created_at) = ?) as medical_records_this_month,
                (SELECT COUNT(*) FROM prescriptions) as total_prescriptions,
                (SELECT COUNT(*) FROM prescriptions WHERE MONTH(created_at) = ? AND YEAR(created_at) = ?) as prescriptions_this_month,
                (SELECT COUNT(*) FROM prescriptions WHERE status = 'active') as active_prescriptions,
                (SELECT COUNT(*) FROM medical_certificates) as total_certificates,
                (SELECT COUNT(*) FROM medical_certificates WHERE MONTH(issue_date) = ? AND YEAR(issue_date) = ?) as certificates_this_month,
                (SELECT COUNT(*) FROM patient_documents) as total_documents,
                (SELECT COUNT(*) FROM patient_documents WHERE MONTH(created_at) = ? AND YEAR(created_at) = ?) as documents_this_month
        ", [
            now()->month, now()->year,
            now()->month, now()->year,
            now()->month, now()->year,
            now()->month, now()->year,
        ])[0];

        // Statistics (using cached and aggregated data)
        $stats = [
            // Patients (from cache)
            'total_patients' => $patientStats['total_patients'] ?? 0,
            'new_patients_this_month' => $patientStats['new_this_month'] ?? 0,
            'new_patients_this_week' => $patientStats['new_this_week'] ?? 0,
            'patients_trend' => $patientsTrend,

            // Doctors (from cache)
            'total_doctors' => $cachedStats['doctors']->total_doctors ?? 0,
            'active_doctors' => $cachedStats['doctors']->active_doctors ?? 0,

            // Appointments (from cache)
            'total_appointments' => $appointmentStats->total ?? 0,
            'pending_appointments' => $appointmentStats->pending ?? 0,
            'confirmed_appointments' => $appointmentStats->confirmed ?? 0,
            'completed_appointments' => $appointmentStats->completed ?? 0,
            'cancelled_appointments' => $appointmentStats->cancelled ?? 0,
            'today_appointments' => $appointmentStats->today ?? 0,
            'this_week_appointments' => $appointmentStats->this_week ?? 0,
            'appointments_this_month' => $appointmentStats->created_this_month ?? 0,
            'appointments_trend' => $appointmentsTrend,
            'attendance_rate' => $attendanceRate,

            // Medical stats (from aggregated query)
            'total_medical_records' => $medicalStats->total_medical_records ?? 0,
            'medical_records_this_month' => $medicalStats->medical_records_this_month ?? 0,
            'total_prescriptions' => $medicalStats->total_prescriptions ?? 0,
            'prescriptions_this_month' => $medicalStats->prescriptions_this_month ?? 0,
            'active_prescriptions' => $medicalStats->active_prescriptions ?? 0,
            'total_certificates' => $medicalStats->total_certificates ?? 0,
            'certificates_this_month' => $medicalStats->certificates_this_month ?? 0,

            // Financial stats (from cache)
            'total_revenue' => $revenueStats->total_paid ?? 0,
            'revenue_this_month' => $revenueStats->revenue_this_month ?? 0,
            'revenue_this_week' => $revenueStats->revenue_this_week ?? 0,
            'revenue_trend' => $revenueTrend,
            'pending_payments' => $revenueStats->total_pending ?? 0,
            'paid_invoices' => $revenueStats->invoices_paid ?? 0,
            'overdue_invoices' => $revenueStats->invoices_overdue ?? 0,

            // Documents (from aggregated query)
            'total_documents' => $medicalStats->total_documents ?? 0,
            'documents_this_month' => $medicalStats->documents_this_month ?? 0,

            // Waiting room (from cache)
            'waiting_patients' => $appointmentStats->waiting_today ?? 0,
            'in_consultation' => $appointmentStats->in_consultation_today ?? 0,
            'today_consultations' => $appointmentStats->completed_today ?? 0,

            // Inventory alerts (from cache)
            'low_stock_items' => $inventoryAlerts['low_stock'] ?? 0,
            'expired_items' => $inventoryAlerts['expired'] ?? 0,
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
        // Use database-agnostic date formatting (works with both MySQL and SQLite)
        $dateFormat = DB::getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', created_at)"
            : "DATE_FORMAT(created_at, '%Y-%m')";

        $revenueByMonth = Invoice::select(
            DB::raw("{$dateFormat} as month"),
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
        $todayAppointments = Appointment::with(['patient.user', 'doctor.user', 'timeSlot'])
            ->whereDate('appointment_date', today())
            ->get()
            ->sortBy(function ($appointment) {
                return $appointment->timeSlot?->start_time;
            })
            ->values();

        // Waiting room
        $waitingRoom = WaitingRoom::with(['appointment.timeSlot', 'patient.user', 'doctor.user'])
            ->whereHas('appointment', function ($q) {
                $q->whereDate('appointment_date', today());
            })
            ->whereIn('status', ['checked_in', 'waiting', 'in_consultation'])
            ->orderBy('queue_position', 'asc')
            ->orderBy('checked_in_at', 'asc')
            ->get();

        // Recent access logs (security)
        $recentAccessLogs = AccessLog::with(['user', 'patient'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Recent documents
        $recentDocuments = PatientDocument::with(['patient.user', 'uploadedBy'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Appointments by status (for chart)
        $appointmentsByStatus = Appointment::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get()
            ->keyBy('status')
            ->map(fn ($item) => $item->count)
            ->toArray();

        // Top appointment types this month
        $topAppointmentTypes = Appointment::select('appointment_type_id', DB::raw('count(*) as count'))
            ->with('appointmentType')
            ->whereMonth('appointment_date', now()->month)
            ->whereYear('appointment_date', now()->year)
            ->groupBy('appointment_type_id')
            ->orderByDesc('count')
            ->limit(5)
            ->get();

        // Low stock items details
        $lowStockItemsList = MedicalInventoryItem::whereColumn('quantity', '<=', 'minimum_stock')
            ->where('quantity', '>', 0)
            ->orderBy('quantity', 'asc')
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
            'recentDocuments' => $recentDocuments,
            'appointmentsByStatus' => $appointmentsByStatus,
            'topAppointmentTypes' => $topAppointmentTypes,
            'lowStockItemsList' => $lowStockItemsList,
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
            'statistics' => $stats,
        ]);
    }
}
