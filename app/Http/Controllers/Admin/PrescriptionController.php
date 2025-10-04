<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prescription;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Services\PdfGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class PrescriptionController extends Controller
{
    protected $pdfService;

    public function __construct(PdfGeneratorService $pdfService)
    {
        $this->pdfService = $pdfService;
    }

    public function index(Request $request)
    {
        $query = Prescription::with(['patient.user', 'doctor.user', 'medicalRecord'])
            ->latest();

        // Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Filter by patient
        if ($request->patient_id) {
            $query->where('patient_id', $request->patient_id);
        }

        // Filter by doctor
        if ($request->doctor_id) {
            $query->where('doctor_id', $request->doctor_id);
        }

        // Search by prescription number
        if ($request->search) {
            $query->where('prescription_number', 'like', "%{$request->search}%");
        }

        $prescriptions = $query->paginate(15);

        return Inertia::render('Admin/Prescriptions/Index', [
            'prescriptions' => $prescriptions,
            'filters' => $request->only(['status', 'patient_id', 'doctor_id', 'search']),
            'patients' => Patient::with('user')->get(),
            'doctors' => Doctor::with('user')->get(),
        ]);
    }

    public function create(Request $request)
    {
        return Inertia::render('Admin/Prescriptions/Create', [
            'patients' => Patient::with('user')->get(),
            'doctors' => Doctor::with('user')->get(),
            'medicalRecords' => MedicalRecord::with(['patient.user'])->get(),
            'patientId' => $request->patient_id,
            'medicalRecordId' => $request->medical_record_id,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'medical_record_id' => 'nullable|exists:medical_records,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'prescription_date' => 'required|date',
            'valid_until' => 'nullable|date|after:prescription_date',
            'is_renewable' => 'boolean',
            'prescription_type' => 'required|in:initial,renewal,chronic,acute,preventive',
            'medications' => 'required|array|min:1',
            'medications.*.name' => 'required|string',
            'medications.*.dosage' => 'required|string',
            'medications.*.frequency' => 'required|string',
            'medications.*.duration' => 'nullable|string',
            'medications.*.instructions' => 'nullable|string',
            'general_instructions' => 'nullable|string',
            'warnings' => 'nullable|string',
            'requires_id_verification' => 'boolean',
            'is_narcotic' => 'boolean',
            'controlled_substance_details' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $validated['created_by'] = auth()->id();
            $validated['status'] = 'active';

            $prescription = Prescription::create($validated);

            // Generate PDF
            $this->pdfService->generatePrescriptionPdf($prescription);

            DB::commit();

            return redirect()->route('admin.prescriptions.show', $prescription)
                ->with('success', 'Ordonnance créée avec succès');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Erreur lors de la création: ' . $e->getMessage()]);
        }
    }

    public function show(Prescription $prescription)
    {
        $prescription->load([
            'patient.user',
            'doctor.user',
            'medicalRecord',
            'appointment',
            'createdBy'
        ]);

        return Inertia::render('Admin/Prescriptions/Show', [
            'prescription' => $prescription,
        ]);
    }

    public function edit(Prescription $prescription)
    {
        $prescription->load(['patient.user', 'doctor.user']);

        return Inertia::render('Admin/Prescriptions/Edit', [
            'prescription' => $prescription,
            'patients' => Patient::with('user')->get(),
            'doctors' => Doctor::with('user')->get(),
            'medicalRecords' => MedicalRecord::with(['patient.user'])->get(),
        ]);
    }

    public function update(Request $request, Prescription $prescription)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'medical_record_id' => 'nullable|exists:medical_records,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'prescription_date' => 'required|date',
            'valid_until' => 'nullable|date',
            'is_renewable' => 'boolean',
            'prescription_type' => 'required|in:initial,renewal,chronic,acute,preventive',
            'medications' => 'required|array|min:1',
            'medications.*.name' => 'required|string',
            'medications.*.dosage' => 'required|string',
            'medications.*.frequency' => 'required|string',
            'medications.*.duration' => 'nullable|string',
            'medications.*.instructions' => 'nullable|string',
            'general_instructions' => 'nullable|string',
            'warnings' => 'nullable|string',
            'status' => 'required|in:active,dispensed,cancelled,expired',
        ]);

        DB::beginTransaction();
        try {
            $validated['updated_by'] = auth()->id();

            $prescription->update($validated);

            // Regenerate PDF
            $this->pdfService->generatePrescriptionPdf($prescription);

            DB::commit();

            return redirect()->route('admin.prescriptions.show', $prescription)
                ->with('success', 'Ordonnance mise à jour avec succès');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Erreur lors de la mise à jour: ' . $e->getMessage()]);
        }
    }

    public function destroy(Prescription $prescription)
    {
        try {
            $prescription->delete();
            return redirect()->route('admin.prescriptions.index')
                ->with('success', 'Ordonnance supprimée avec succès');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Erreur lors de la suppression: ' . $e->getMessage()]);
        }
    }

    public function downloadPdf(Prescription $prescription)
    {
        if (!$prescription->pdf_path || !Storage::disk('public')->exists($prescription->pdf_path)) {
            $this->pdfService->generatePrescriptionPdf($prescription);
        }

        return Storage::disk('public')->download($prescription->pdf_path, $prescription->prescription_number . '.pdf');
    }

    public function markAsDispensed(Prescription $prescription)
    {
        DB::beginTransaction();
        try {
            $prescription->update([
                'status' => 'dispensed',
                'dispensed_at' => now(),
                'dispensed_by' => auth()->id(),
            ]);

            DB::commit();

            return back()->with('success', 'Ordonnance marquée comme délivrée');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Erreur: ' . $e->getMessage()]);
        }
    }

    public function renew(Prescription $prescription)
    {
        if (!$prescription->is_renewable) {
            return back()->withErrors(['error' => 'Cette ordonnance n\'est pas renouvelable']);
        }

        DB::beginTransaction();
        try {
            $newPrescription = $prescription->replicate();
            $newPrescription->prescription_number = null; // Will be auto-generated
            $newPrescription->prescription_date = now();
            $newPrescription->valid_until = now()->addMonths(3);
            $newPrescription->prescription_type = 'renewal';
            $newPrescription->renewal_count = ($prescription->renewal_count ?? 0) + 1;
            $newPrescription->status = 'active';
            $newPrescription->dispensed_at = null;
            $newPrescription->dispensed_by = null;
            $newPrescription->created_by = auth()->id();
            $newPrescription->save();

            // Generate PDF
            $this->pdfService->generatePrescriptionPdf($newPrescription);

            DB::commit();

            return redirect()->route('admin.prescriptions.show', $newPrescription)
                ->with('success', 'Ordonnance renouvelée avec succès');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Erreur lors du renouvellement: ' . $e->getMessage()]);
        }
    }
}
