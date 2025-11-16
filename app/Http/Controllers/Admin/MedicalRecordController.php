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
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class MedicalRecordController extends Controller
{
    protected $pdfService;

    public function __construct(PdfGeneratorService $pdfService)
    {
        $this->pdfService = $pdfService;
    }

    public function index(Request $request)
    {
        $medicalRecords = QueryBuilder::for(MedicalRecord::class)
            ->allowedFilters([
                AllowedFilter::scope('search'),
                AllowedFilter::scope('patient_id', 'forPatient'),
                AllowedFilter::scope('doctor_id', 'forDoctor'),
                AllowedFilter::scope('consultation_type', 'byConsultationType'),
                AllowedFilter::scope('from_date', 'createdBetween'),
                AllowedFilter::scope('to_date', 'createdBetween'),
                AllowedFilter::scope('today'),
                AllowedFilter::scope('this_week', 'thisWeek'),
                AllowedFilter::scope('this_month', 'thisMonth'),
                AllowedFilter::scope('recent'),
                AllowedFilter::scope('with_diagnosis', 'withDiagnosis'),
                AllowedFilter::scope('with_vitals', 'withVitals'),
                AllowedFilter::scope('requires_follow_up', 'requiresFollowUp'),
                AllowedFilter::scope('icd_code', 'byIcdCode'),
            ])
            ->allowedSorts([
                'created_at',
                'diagnosis',
                'consultation_type',
                'next_appointment_date',
            ])
            ->defaultSort('-created_at')
            ->with(['patient.user', 'doctor.user', 'appointment'])
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Admin/MedicalRecords/Index', [
            'medicalRecords' => $medicalRecords,
            'filters' => $request->only(['search', 'patient_id', 'doctor_id', 'consultation_type', 'from_date', 'to_date']),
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
