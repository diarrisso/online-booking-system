<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePrescriptionRequest;
use App\Http\Requests\UpdatePrescriptionRequest;
use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Prescription;
use App\Services\DocumentEncryptionService;
use App\Services\PdfGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class PrescriptionController extends Controller
{
    protected PdfGeneratorService $pdfService;

    protected DocumentEncryptionService $encryptionService;

    public function __construct(PdfGeneratorService $pdfService, DocumentEncryptionService $encryptionService)
    {
        $this->pdfService = $pdfService;
        $this->encryptionService = $encryptionService;
    }

    public function index(Request $request)
    {
        $prescriptions = QueryBuilder::for(Prescription::class)
            ->allowedFilters([
                AllowedFilter::scope('search'),
                AllowedFilter::exact('status'),
                AllowedFilter::scope('patient_id', 'forPatient'),
                AllowedFilter::scope('doctor_id', 'forDoctor'),
                AllowedFilter::scope('prescription_type', 'byType'),
                AllowedFilter::scope('from_date', 'createdBetween'),
                AllowedFilter::scope('to_date', 'createdBetween'),
                AllowedFilter::scope('active'),
                AllowedFilter::scope('expired'),
                AllowedFilter::scope('dispensed'),
                AllowedFilter::scope('cancelled'),
                AllowedFilter::scope('renewable'),
                AllowedFilter::scope('narcotic'),
                AllowedFilter::scope('expiring_soon', 'expiringSoon'),
                AllowedFilter::scope('this_month', 'thisMonth'),
                AllowedFilter::scope('recent'),
                AllowedFilter::scope('has_renewals', 'hasRenewals'),
            ])
            ->allowedSorts([
                'prescription_number',
                'prescription_date',
                'valid_until',
                'status',
                'created_at',
            ])
            ->defaultSort('-created_at')
            ->with(['patient.user', 'doctor.user', 'medicalRecord'])
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Admin/Prescriptions/Index', [
            'prescriptions' => $prescriptions,
            'filters' => $request->only(['search', 'status', 'patient_id', 'doctor_id', 'prescription_type', 'from_date', 'to_date']),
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

    public function store(StorePrescriptionRequest $request)
    {
        $validated = $request->validated();

        DB::beginTransaction();
        try {
            $validated['created_by'] = auth()->id();
            $validated['status'] = 'active';

            $prescription = Prescription::create($validated);

            // Generate PDF with user's locale
            $locale = $request->input('locale', app()->getLocale());
            $this->pdfService->generatePrescriptionPdf($prescription, $locale);

            DB::commit();

            return redirect()->route('admin.prescriptions.show', $prescription)
                ->with('success', 'Ordonnance créée avec succès');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error' => 'Erreur lors de la création: '.$e->getMessage()]);
        }
    }

    public function show(Prescription $prescription)
    {
        $prescription->load([
            'patient.user',
            'doctor.user',
            'medicalRecord',
            'appointment',
            'createdBy',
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

    public function update(UpdatePrescriptionRequest $request, Prescription $prescription)
    {
        $validated = $request->validated();

        DB::beginTransaction();
        try {
            $validated['updated_by'] = auth()->id();

            $prescription->update($validated);

            // Regenerate PDF with user's locale
            $locale = $request->input('locale', app()->getLocale());
            $this->pdfService->generatePrescriptionPdf($prescription, $locale);

            DB::commit();

            return redirect()->route('admin.prescriptions.show', $prescription)
                ->with('success', 'Ordonnance mise à jour avec succès');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error' => 'Erreur lors de la mise à jour: '.$e->getMessage()]);
        }
    }

    public function destroy(Prescription $prescription)
    {
        try {
            $prescription->delete();

            return redirect()->route('admin.prescriptions.index')
                ->with('success', 'Ordonnance supprimée avec succès');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Erreur lors de la suppression: '.$e->getMessage()]);
        }
    }

    public function downloadPdf(Request $request, Prescription $prescription)
    {
        // Check if user has access to this document
        if (! $this->encryptionService->canAccessDocument(auth()->user(), 'prescription')) {
            abort(403, 'Vous n\'avez pas l\'autorisation d\'accéder à ce document.');
        }

        // Allow specifying locale in the download URL (?locale=de)
        $locale = $request->input('locale', app()->getLocale());

        if (! $prescription->pdf_path || ! Storage::disk('public')->exists($prescription->pdf_path)) {
            $this->pdfService->generatePrescriptionPdf($prescription, $locale);
        } else {
            // Regenerate if locale is specified explicitly
            if ($request->has('locale')) {
                $this->pdfService->generatePrescriptionPdf($prescription, $locale);
            }
        }

        // Log access for audit trail
        $this->encryptionService->logAccess(
            auth()->id(),
            $prescription->pdf_path,
            'prescription',
            'download'
        );

        // Decrypt and download the PDF
        return $this->encryptionService->downloadDecryptedPdf(
            $prescription->pdf_path,
            $prescription->prescription_number.'.pdf',
            'public'
        );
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

            return back()->withErrors(['error' => 'Erreur: '.$e->getMessage()]);
        }
    }

    public function renew(Request $request, Prescription $prescription)
    {
        if (! $prescription->is_renewable) {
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

            // Generate PDF with user's locale
            $locale = $request->input('locale', app()->getLocale());
            $this->pdfService->generatePrescriptionPdf($newPrescription, $locale);

            DB::commit();

            return redirect()->route('admin.prescriptions.show', $newPrescription)
                ->with('success', 'Ordonnance renouvelée avec succès');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error' => 'Erreur lors du renouvellement: '.$e->getMessage()]);
        }
    }
}
