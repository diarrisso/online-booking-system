<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PatientHistoryController extends Controller
{
    /**
     * Display complete patient history
     */
    public function show(Patient $patient)
    {
        // Load all patient data with relationships
        $patient->load([
            'user',
            'insurance',
            'emergencyContact'
        ]);

        // Get all appointments with doctor info
        $appointments = $patient->appointments()
            ->with(['doctor.user', 'timeSlot'])
            ->orderBy('appointment_date', 'desc')
            ->get();

        // Get all medical records with full details
        $medicalRecords = $patient->medicalRecords()
            ->with(['doctor.user', 'appointment', 'createdBy', 'lastAccessedBy'])
            ->orderBy('visit_date', 'desc')
            ->get();

        // Get all prescriptions
        $prescriptions = $patient->prescriptions()
            ->with(['doctor.user', 'medicalRecord'])
            ->orderBy('prescription_date', 'desc')
            ->get();

        // Get all medical certificates
        $certificates = $patient->medicalCertificates()
            ->with(['doctor.user'])
            ->orderBy('issue_date', 'desc')
            ->get();

        // Get all invoices with payments
        $invoices = $patient->invoices()
            ->with(['doctor.user', 'payments', 'insurance'])
            ->orderBy('issue_date', 'desc')
            ->get();

        // Get all uploaded documents
        $documents = $patient->documents()
            ->orderBy('uploaded_at', 'desc')
            ->get();

        // Calculate statistics
        $statistics = [
            'total_appointments' => $appointments->count(),
            'completed_appointments' => $appointments->where('status', 'completed')->count(),
            'total_consultations' => $medicalRecords->count(),
            'total_prescriptions' => $prescriptions->count(),
            'active_prescriptions' => $prescriptions->where('status', 'active')->where('valid_until', '>=', now())->count(),
            'total_certificates' => $certificates->count(),
            'total_invoices' => $invoices->count(),
            'total_amount_billed' => $invoices->sum('total'),
            'total_amount_paid' => $invoices->sum('paid_amount'),
            'balance_due' => $invoices->sum('balance'),
            'total_documents' => $documents->count(),
        ];

        // Timeline - Combine all events chronologically
        $timeline = collect();

        // Add appointments to timeline
        foreach ($appointments as $appointment) {
            $timeline->push([
                'type' => 'appointment',
                'date' => $appointment->appointment_date,
                'title' => 'Rendez-vous',
                'status' => $appointment->status,
                'data' => $appointment,
            ]);
        }

        // Add medical records to timeline
        foreach ($medicalRecords as $record) {
            $timeline->push([
                'type' => 'consultation',
                'date' => $record->visit_date,
                'title' => 'Consultation médicale',
                'data' => $record,
            ]);
        }

        // Add prescriptions to timeline
        foreach ($prescriptions as $prescription) {
            $timeline->push([
                'type' => 'prescription',
                'date' => $prescription->prescription_date,
                'title' => 'Ordonnance',
                'data' => $prescription,
            ]);
        }

        // Add certificates to timeline
        foreach ($certificates as $certificate) {
            $timeline->push([
                'type' => 'certificate',
                'date' => $certificate->issue_date,
                'title' => 'Certificat médical',
                'data' => $certificate,
            ]);
        }

        // Add invoices to timeline
        foreach ($invoices as $invoice) {
            $timeline->push([
                'type' => 'invoice',
                'date' => $invoice->issue_date,
                'title' => 'Facture',
                'data' => $invoice,
            ]);
        }

        // Sort timeline by date descending
        $timeline = $timeline->sortByDesc('date')->values();

        return Inertia::render('Admin/Patients/History', [
            'patient' => $patient,
            'appointments' => $appointments,
            'medicalRecords' => $medicalRecords,
            'prescriptions' => $prescriptions,
            'certificates' => $certificates,
            'invoices' => $invoices,
            'documents' => $documents,
            'statistics' => $statistics,
            'timeline' => $timeline,
        ]);
    }

    /**
     * Export patient history to PDF
     */
    public function exportPdf(Patient $patient)
    {
        $patient->load([
            'user',
            'appointments.doctor.user',
            'medicalRecords.doctor.user',
            'prescriptions.doctor.user',
            'certificates.doctor.user',
            'invoices.payments'
        ]);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdfs.patient-history', [
            'patient' => $patient,
        ]);

        return $pdf->download('historique-' . $patient->user->last_name . '-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Export patient data to Excel
     */
    public function exportExcel(Patient $patient)
    {
        // TODO: Implement Excel export using Laravel Excel or similar
        // This would export all patient data in a structured Excel file

        return back()->with('info', 'Export Excel sera disponible prochainement');
    }
}
