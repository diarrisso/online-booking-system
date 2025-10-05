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
use App\Models\MedicalCertificate;
use App\Models\PatientDocument;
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
            // Patients
            'total_patients' => Patient::count(),
            'new_patients_this_month' => Patient::whereMonth('created_at', now()->month)->count(),
            'new_patients_this_week' => Patient::where('created_at', '>=', now()->subDays(7))->count(),

            // Doctors
            'total_doctors' => Doctor::count(),
            'active_doctors' => Doctor::whereHas('user', function($q) {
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
            'revenue_this_month' => Invoice::whereMonth('created_at', now()->month)->sum('total') ?? 0,
            'revenue_this_week' => Invoice::where('created_at', '>=', now()->subDays(7))->sum('total') ?? 0,
            'pending_payments' => Invoice::where('status', '!=', 'paid')->sum('balance') ?? 0,
            'paid_invoices' => Invoice::where('status', 'paid')->count(),
            'overdue_invoices' => Invoice::where('status', 'overdue')->count(),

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
        $todayAppointments = Appointment::with(['patient.user', 'doctor.user'])
            ->whereDate('appointment_date', today())
            ->orderBy('appointment_time')
            ->get();

        // Waiting room
        $waitingRoom = Appointment::with(['patient.user', 'doctor.user'])
            ->whereDate('appointment_date', today())
            ->whereIn('status', ['checked_in', 'waiting', 'in_consultation'])
            ->orderBy('check_in_time')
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
            ->map(fn($item) => $item->count)
            ->toArray();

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
