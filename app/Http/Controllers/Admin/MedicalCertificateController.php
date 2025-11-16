<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HasQueryFiltering;
use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\MedicalCertificate;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Services\PdfGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Spatie\QueryBuilder\AllowedFilter;

class MedicalCertificateController extends Controller
{
    use HasQueryFiltering;

    protected $pdfService;

    public function __construct(PdfGeneratorService $pdfService)
    {
        $this->pdfService = $pdfService;
    }

    public function index(Request $request)
    {
        $certificates = $this->buildFilteredQuery(
            modelClass: MedicalCertificate::class,
            allowedFilters: [
                AllowedFilter::scope('search'),
                AllowedFilter::exact('type', 'certificate_type'),
                AllowedFilter::scope('certificate_type', 'byType'),
                AllowedFilter::exact('status'),
                AllowedFilter::scope('patient_id', 'forPatient'),
                AllowedFilter::scope('doctor_id', 'forDoctor'),
                AllowedFilter::scope('active'),
                AllowedFilter::scope('expired'),
                AllowedFilter::scope('sick_leave', 'sickLeave'),
                AllowedFilter::scope('work_accident', 'workAccident'),
                AllowedFilter::scope('sent_to_employer', 'sentToEmployer'),
                AllowedFilter::scope('this_month', 'thisMonth'),
            ],
            allowedSorts: ['certificate_number', 'issue_date', 'valid_until', 'created_at'],
            with: ['patient.user', 'doctor.user', 'medicalRecord']
        );

        return Inertia::render('Admin/MedicalCertificates/Index', [
            'certificates' => $certificates,
            'filters' => $request->only(['search', 'type', 'status', 'patient_id', 'doctor_id']),
            'patients' => Patient::with('user')->get(),
            'doctors' => Doctor::with('user')->get(),
        ]);
    }

    public function create(Request $request)
    {
        return Inertia::render('Admin/MedicalCertificates/Create', [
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
            'certificate_type' => 'required|in:sick_leave,fitness_to_work,sports,school,disability,death,birth,vaccination,general,driving,travel',
            'issue_date' => 'required|date',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after:valid_from',
            'duration_days' => 'nullable|integer|min:1',
            'diagnosis_summary' => 'nullable|string',
            'medical_findings' => 'nullable|string',
            'recommendations' => 'nullable|string',
            'restrictions' => 'nullable|string',
            'additional_notes' => 'nullable|string',
            'with_hospital_stay' => 'boolean',
            'work_accident' => 'boolean',
            'allows_outings' => 'boolean',
            'workplace_restrictions' => 'nullable|string',
            'sports_level' => 'nullable|string',
            'sports_restrictions' => 'nullable|string',
            'is_confidential' => 'boolean',
            'patient_consent' => 'boolean',
        ]);

        DB::beginTransaction();
        try {
            $validated['created_by'] = auth()->id();
            $validated['status'] = 'active';

            if ($validated['patient_consent']) {
                $validated['consent_given_at'] = now();
            }

            $certificate = MedicalCertificate::create($validated);

            // Generate PDF
            $this->pdfService->generateCertificatePdf($certificate);

            DB::commit();

            return redirect()->route('admin.medical-certificates.show', $certificate)
                ->with('success', 'Certificat médical créé avec succès');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error' => 'Erreur lors de la création: '.$e->getMessage()]);
        }
    }

    public function show(MedicalCertificate $medicalCertificate)
    {
        $medicalCertificate->load([
            'patient.user',
            'doctor.user',
            'medicalRecord',
            'appointment',
            'createdBy',
            'amendedBy',
        ]);

        return Inertia::render('Admin/MedicalCertificates/Show', [
            'certificate' => $medicalCertificate,
        ]);
    }

    public function edit(MedicalCertificate $medicalCertificate)
    {
        $medicalCertificate->load(['patient.user', 'doctor.user']);

        return Inertia::render('Admin/MedicalCertificates/Edit', [
            'certificate' => $medicalCertificate,
            'patients' => Patient::with('user')->get(),
            'doctors' => Doctor::with('user')->get(),
            'medicalRecords' => MedicalRecord::with(['patient.user'])->get(),
        ]);
    }

    public function update(Request $request, MedicalCertificate $medicalCertificate)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'medical_record_id' => 'nullable|exists:medical_records,id',
            'certificate_type' => 'required|in:sick_leave,fitness_to_work,sports,school,disability,death,birth,vaccination,general,driving,travel',
            'issue_date' => 'required|date',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date',
            'duration_days' => 'nullable|integer|min:1',
            'diagnosis_summary' => 'nullable|string',
            'medical_findings' => 'nullable|string',
            'recommendations' => 'nullable|string',
            'restrictions' => 'nullable|string',
            'additional_notes' => 'nullable|string',
            'with_hospital_stay' => 'boolean',
            'work_accident' => 'boolean',
            'allows_outings' => 'boolean',
            'workplace_restrictions' => 'nullable|string',
            'sports_level' => 'nullable|string',
            'sports_restrictions' => 'nullable|string',
            'status' => 'required|in:active,expired,amended,cancelled',
        ]);

        DB::beginTransaction();
        try {
            $validated['updated_by'] = auth()->id();

            $medicalCertificate->update($validated);

            // Regenerate PDF
            $this->pdfService->generateCertificatePdf($medicalCertificate);

            DB::commit();

            return redirect()->route('admin.medical-certificates.show', $medicalCertificate)
                ->with('success', 'Certificat médical mis à jour avec succès');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error' => 'Erreur lors de la mise à jour: '.$e->getMessage()]);
        }
    }

    public function destroy(MedicalCertificate $medicalCertificate)
    {
        try {
            $medicalCertificate->delete();

            return redirect()->route('admin.medical-certificates.index')
                ->with('success', 'Certificat médical supprimé avec succès');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Erreur lors de la suppression: '.$e->getMessage()]);
        }
    }

    public function downloadPdf(MedicalCertificate $medicalCertificate)
    {
        if (! $medicalCertificate->pdf_path || ! Storage::disk('public')->exists($medicalCertificate->pdf_path)) {
            $this->pdfService->generateCertificatePdf($medicalCertificate);
        }

        return Storage::disk('public')->download($medicalCertificate->pdf_path, $medicalCertificate->certificate_number.'.pdf');
    }

    public function sendToEmployer(MedicalCertificate $medicalCertificate)
    {
        DB::beginTransaction();
        try {
            $medicalCertificate->update([
                'sent_to_employer' => true,
                'employer_sent_at' => now(),
            ]);

            DB::commit();

            // TODO: Implement actual employer transmission logic (email, API, etc.)
            return back()->with('success', 'Certificat envoyé à l\'employeur');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error' => 'Erreur lors de l\'envoi: '.$e->getMessage()]);
        }
    }

    public function sendToInsurance(MedicalCertificate $medicalCertificate)
    {
        DB::beginTransaction();
        try {
            $medicalCertificate->update([
                'sent_to_insurance' => true,
                'insurance_sent_at' => now(),
            ]);

            DB::commit();

            // TODO: Implement actual insurance transmission logic
            return back()->with('success', 'Certificat envoyé à l\'assurance');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error' => 'Erreur lors de l\'envoi: '.$e->getMessage()]);
        }
    }

    public function verify(Request $request)
    {
        $validated = $request->validate([
            'certificate_number' => 'required_without:token|string',
            'verification_code' => 'required_without:token|string',
            'token' => 'required_without_all:certificate_number,verification_code|string',
        ]);

        // Support both parameter styles: (certificate_number + verification_code) OR token
        $query = MedicalCertificate::query();

        if (isset($validated['token'])) {
            // Token mode: treat token as verification_code
            $query->where('verification_code', $validated['token']);
        } else {
            // Standard mode: require both certificate_number and verification_code
            $query->where('certificate_number', $validated['certificate_number'])
                ->where('verification_code', $validated['verification_code']);
        }

        $certificate = $query->with(['doctor.user'])->first();

        if (! $certificate) {
            return response()->json([
                'success' => true,
                'status' => 'invalid',
                'reason' => 'not_found',
                'message' => 'Certificat non trouvé ou code de vérification invalide',
            ], 200);
        }

        // Check if certificate is cancelled
        if ($certificate->status === 'cancelled') {
            return response()->json([
                'success' => true,
                'status' => 'invalid',
                'reason' => 'cancelled',
                'message' => 'Ce certificat a été annulé',
                'data' => [
                    'certificate_number' => $certificate->certificate_number,
                    'issue_date' => $certificate->issue_date->format('Y-m-d'),
                ],
            ], 200);
        }

        // Check if certificate is expired
        if ($certificate->isExpired()) {
            return response()->json([
                'success' => true,
                'status' => 'invalid',
                'reason' => 'expired',
                'message' => 'Ce certificat a expiré',
                'data' => [
                    'certificate_number' => $certificate->certificate_number,
                    'issue_date' => $certificate->issue_date->format('Y-m-d'),
                    'valid_until' => $certificate->valid_until?->format('Y-m-d'),
                ],
            ], 200);
        }

        // Certificate is valid
        return response()->json([
            'success' => true,
            'status' => 'valid',
            'message' => 'Certificat valide',
            'data' => [
                'certificate_number' => $certificate->certificate_number,
                'issue_date' => $certificate->issue_date->format('Y-m-d'),
                'valid_until' => $certificate->valid_until?->format('Y-m-d'),
                'type' => $certificate->certificate_type,
                'doctor_name' => $certificate->doctor->user->first_name.' '.$certificate->doctor->user->last_name,
                'status' => $certificate->status,
            ],
        ], 200);
    }
}
