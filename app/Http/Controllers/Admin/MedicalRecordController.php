<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMedicalRecordRequest;
use App\Http\Requests\UpdateMedicalRecordRequest;
use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Services\PdfGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class MedicalRecordController extends Controller
{
    protected $pdfService;

    public function __construct(PdfGeneratorService $pdfService)
    {
        $this->pdfService = $pdfService;
    }

    public function index(Request $request)
    {
        $query = MedicalRecord::with(['patient.user', 'doctor.user', 'appointment'])
            ->latest();

        // Filter by patient
        if ($request->patient_id) {
            $query->where('patient_id', $request->patient_id);
        }

        // Filter by doctor
        if ($request->doctor_id) {
            $query->where('doctor_id', $request->doctor_id);
        }

        // Search
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('patient.user', function ($subQ) use ($request) {
                    $subQ->where('first_name', 'like', "%{$request->search}%")
                        ->orWhere('last_name', 'like', "%{$request->search}%");
                });
            });
        }

        $medicalRecords = $query->paginate(15);

        return Inertia::render('Admin/MedicalRecords/Index', [
            'medicalRecords' => $medicalRecords,
            'filters' => $request->only(['patient_id', 'doctor_id', 'search']),
            'patients' => Patient::with('user')->get(),
            'doctors' => Doctor::with('user')->get(),
        ]);
    }

    public function create(Request $request)
    {
        return Inertia::render('Admin/MedicalRecords/Create', [
            'patients' => Patient::with('user')->get(),
            'doctors' => Doctor::with('user')->get(),
            'patientId' => $request->patient_id,
            'appointmentId' => $request->appointment_id,
        ]);
    }

    public function store(StoreMedicalRecordRequest $request)
    {
        $validated = $request->validated();

        DB::beginTransaction();
        try {
            $validated['created_by'] = auth()->id();
            $validated['last_accessed_by'] = auth()->id();
            $validated['last_accessed_at'] = now();

            $medicalRecord = MedicalRecord::create($validated);

            DB::commit();

            return redirect()->route('admin.medical-records.show', $medicalRecord)
                ->with('success', 'Dossier médical créé avec succès');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error' => 'Erreur lors de la création: '.$e->getMessage()]);
        }
    }

    public function show(MedicalRecord $medicalRecord)
    {
        $medicalRecord->load([
            'patient.user',
            'doctor.user',
            'appointment',
            'createdBy',
            'lastAccessedBy',
        ]);

        // Update last accessed
        $medicalRecord->update([
            'last_accessed_by' => auth()->id(),
            'last_accessed_at' => now(),
        ]);

        return Inertia::render('Admin/MedicalRecords/Show', [
            'medicalRecord' => $medicalRecord,
        ]);
    }

    public function edit(MedicalRecord $medicalRecord)
    {
        $medicalRecord->load(['patient.user', 'doctor.user']);

        return Inertia::render('Admin/MedicalRecords/Edit', [
            'medicalRecord' => $medicalRecord,
            'patients' => Patient::with('user')->get(),
            'doctors' => Doctor::with('user')->get(),
        ]);
    }

    public function update(UpdateMedicalRecordRequest $request, MedicalRecord $medicalRecord)
    {
        $validated = $request->validated();

        DB::beginTransaction();
        try {
            $validated['updated_by'] = auth()->id();
            $validated['last_accessed_by'] = auth()->id();
            $validated['last_accessed_at'] = now();

            $medicalRecord->update($validated);

            DB::commit();

            return redirect()->route('admin.medical-records.show', $medicalRecord)
                ->with('success', 'Dossier médical mis à jour avec succès');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error' => 'Erreur lors de la mise à jour: '.$e->getMessage()]);
        }
    }

    public function destroy(MedicalRecord $medicalRecord)
    {
        try {
            $medicalRecord->delete();

            return redirect()->route('admin.medical-records.index')
                ->with('success', 'Dossier médical supprimé avec succès');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Erreur lors de la suppression: '.$e->getMessage()]);
        }
    }

    public function downloadPdf(MedicalRecord $medicalRecord)
    {
        if (! $medicalRecord->pdf_path || ! Storage::disk('public')->exists($medicalRecord->pdf_path)) {
            $this->pdfService->generateMedicalRecordPdf($medicalRecord);
        }

        $filename = 'dossier-medical-'.$medicalRecord->id.'.pdf';

        return Storage::disk('public')->download($medicalRecord->pdf_path, $filename);
    }
}
