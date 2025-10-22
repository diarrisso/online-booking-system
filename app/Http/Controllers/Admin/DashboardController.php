<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccessLog;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\MedicalCertificate;
use App\Models\MedicalInventoryItem;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\PatientDocument;
use App\Models\Prescription;
use App\Models\User;
use App\Models\WaitingRoom;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard
     */
    public function index(): Response
    {
        // Calculate month-over-month trends
        $lastMonthPatientsCount = Patient::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->count();
        $lastMonthRevenueTotal = Invoice::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->sum('total') ?? 0;
        $lastMonthAppointmentsCount = Appointment::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->count();

        // Current month stats
        $currentMonthPatientsCount = Patient::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        $currentMonthRevenueTotal = Invoice::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total') ?? 0;
        $currentMonthAppointmentsCount = Appointment::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Calculate trends
        $patientsTrend = $lastMonthPatientsCount > 0
            ? round((($currentMonthPatientsCount - $lastMonthPatientsCount) / $lastMonthPatientsCount) * 100, 1)
            : 0;
        $revenueTrend = $lastMonthRevenueTotal > 0
            ? round((($currentMonthRevenueTotal - $lastMonthRevenueTotal) / $lastMonthRevenueTotal) * 100, 1)
            : 0;
        $appointmentsTrend = $lastMonthAppointmentsCount > 0
            ? round((($currentMonthAppointmentsCount - $lastMonthAppointmentsCount) / $lastMonthAppointmentsCount) * 100, 1)
            : 0;

        // Attendance rate (completed vs total for this month)
        $totalScheduledThisMonth = Appointment::whereMonth('appointment_date', now()->month)
            ->whereYear('appointment_date', now()->year)
            ->whereNotIn('status', ['cancelled'])
            ->count();
        $completedThisMonth = Appointment::whereMonth('appointment_date', now()->month)
            ->whereYear('appointment_date', now()->year)
            ->where('status', 'completed')
            ->count();
        $attendanceRate = $totalScheduledThisMonth > 0
            ? round(($completedThisMonth / $totalScheduledThisMonth) * 100, 1)
            : 0;

        // Inventory alerts
        $lowStockItems = MedicalInventoryItem::whereColumn('quantity', '<=', 'minimum_stock')
            ->where('quantity', '>', 0)
            ->count();
        $expiredItems = MedicalInventoryItem::where('expiration_date', '<', now())
            ->count();

        // Statistics
        $stats = [
            // Patients
            'total_patients' => Patient::count(),
            'new_patients_this_month' => $currentMonthPatientsCount,
            'new_patients_this_week' => Patient::where('created_at', '>=', now()->subDays(7))->count(),
            'patients_trend' => $patientsTrend,

            // Doctors
            'total_doctors' => Doctor::count(),
            'active_doctors' => Doctor::whereHas('user', function ($q) {
                $q->whereNotNull('email_verified_at');
            })->count(),

            // Appointments
            'total_appointments' => Appointment::count(),
            'pending_appointments' => Appointment::where('status', 'pending')->count(),
            'confirmed_appointments' => Appointment::where('status', 'confirmed')->count(),
            'completed_appointments' => Appointment::where('status', 'completed')->count(),
            'cancelled_appointments' => Appointment::where('status', 'cancelled')->count(),
            'today_appointments' => Appointment::whereDate('appointment_date', today())->count(),
            'this_week_appointments' => Appointment::whereBetween('appointment_date', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'appointments_this_month' => $currentMonthAppointmentsCount,
            'appointments_trend' => $appointmentsTrend,
            'attendance_rate' => $attendanceRate,

            // Medical stats
            'total_medical_records' => MedicalRecord::count(),
            'medical_records_this_month' => MedicalRecord::whereMonth('created_at', now()->month)->count(),
            'total_prescriptions' => Prescription::count(),
            'prescriptions_this_month' => Prescription::whereMonth('created_at', now()->month)->count(),
            'active_prescriptions' => Prescription::where('status', 'active')->count(),
            'total_certificates' => MedicalCertificate::count(),
            'certificates_this_month' => MedicalCertificate::whereMonth('issue_date', now()->month)->count(),

            // Financial stats
            'total_revenue' => Invoice::sum('total') ?? 0,
            'revenue_this_month' => $currentMonthRevenueTotal,
            'revenue_this_week' => Invoice::where('created_at', '>=', now()->subDays(7))->sum('total') ?? 0,
            'revenue_trend' => $revenueTrend,
            'pending_payments' => Invoice::where('payment_status', '!=', 'paid')->sum('balance') ?? 0,
            'paid_invoices' => Invoice::where('payment_status', 'paid')->count(),
            'overdue_invoices' => Invoice::where('payment_status', 'overdue')->count(),

            // Documents
            'total_documents' => PatientDocument::count(),
            'documents_this_month' => PatientDocument::whereMonth('created_at', now()->month)->count(),

            // Waiting room (aujourd'hui)
            'waiting_patients' => Appointment::whereDate('appointment_date', today())
                ->whereIn('status', ['checked_in', 'waiting'])
                ->count(),
            'in_consultation' => Appointment::whereDate('appointment_date', today())
                ->where('status', 'in_consultation')
                ->count(),
            'today_consultations' => Appointment::whereDate('appointment_date', today())
                ->where('status', 'completed')
                ->count(),

            // Inventory alerts
            'low_stock_items' => $lowStockItems,
            'expired_items' => $expiredItems,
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
