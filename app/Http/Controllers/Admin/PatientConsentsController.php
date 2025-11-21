<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\PatientConsent;
use App\QueryFilters\SearchFilter;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class PatientConsentsController extends Controller
{
    public function index(Request $request)
    {
        $consents = QueryBuilder::for(PatientConsent::class)
            ->with(['patient.user'])
            ->allowedFilters([
                AllowedFilter::custom('search', new SearchFilter(['consent_type', 'purpose'])),
                AllowedFilter::exact('patient_id'),
                AllowedFilter::exact('consent_type'),
                AllowedFilter::exact('status'),
            ])
            ->allowedSorts(['consent_type', 'status', 'granted_at', 'expires_at', 'created_at'])
            ->defaultSort('-created_at')
            ->paginate($request->get('per_page', 15))
            ->withQueryString();

        $patients = Patient::with('user')->get();

        return Inertia::render('Admin/PatientConsents/Index', [
            'consents' => $consents,
            'patients' => $patients,
            'filters' => $request->only(['filter', 'sort', 'per_page']),
        ]);
    }

    public function create()
    {
        $patients = Patient::with('user')->get();

        return Inertia::render('Admin/PatientConsents/Create', [
            'patients' => $patients,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'consent_type' => 'required|in:medical_treatment,data_sharing,research,marketing,photography,emergency_contact,third_party_sharing,electronic_records,telehealth,organ_donation,autopsy,genetic_testing,billing_contact,custom',
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:500',
            'full_text' => 'nullable|string',
            'status' => 'required|in:pending,granted,denied,revoked,expired',
            'granted_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after:granted_at',
        ]);

        $validated['created_by'] = auth()->id();

        PatientConsent::create($validated);

        return redirect()
            ->route('admin.patient-consents.index')
            ->with('success', 'Consentement créé avec succès.');
    }

    public function show(PatientConsent $patientConsent)
    {
        $patientConsent->load(['patient.user', 'grantedBy']);

        return Inertia::render('Admin/PatientConsents/Show', [
            'consent' => $patientConsent,
        ]);
    }

    public function edit(PatientConsent $patientConsent)
    {
        $patientConsent->load(['patient.user']);
        $patients = Patient::with('user')->get();

        return Inertia::render('Admin/PatientConsents/Edit', [
            'consent' => $patientConsent,
            'patients' => $patients,
        ]);
    }

    public function update(Request $request, PatientConsent $patientConsent)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'consent_type' => 'required|in:medical_treatment,data_sharing,research,marketing,photography,emergency_contact,third_party_sharing,electronic_records,telehealth,organ_donation,autopsy,genetic_testing,billing_contact,custom',
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:500',
            'full_text' => 'nullable|string',
            'status' => 'required|in:pending,granted,denied,revoked,expired',
            'granted_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after:granted_at',
        ]);

        $patientConsent->update($validated);

        return redirect()
            ->route('admin.patient-consents.show', $patientConsent)
            ->with('success', 'Consentement mis à jour avec succès.');
    }

    public function destroy(PatientConsent $patientConsent)
    {
        $patientConsent->delete();

        return redirect()
            ->route('admin.patient-consents.index')
            ->with('success', 'Consentement supprimé avec succès.');
    }

    public function grant(PatientConsent $patientConsent)
    {
        $patientConsent->update([
            'status' => 'granted',
            'granted_at' => now(),
            'granted_by' => auth()->id(),
        ]);

        return redirect()
            ->route('admin.patient-consents.show', $patientConsent)
            ->with('success', 'Consentement accordé avec succès.');
    }

    public function deny(PatientConsent $patientConsent)
    {
        $patientConsent->update([
            'status' => 'denied',
        ]);

        return redirect()
            ->route('admin.patient-consents.show', $patientConsent)
            ->with('success', 'Consentement refusé.');
    }

    public function withdraw(Request $request, PatientConsent $patientConsent)
    {
        $validated = $request->validate([
            'withdrawal_reason' => 'nullable|string|max:500',
        ]);

        $patientConsent->update([
            'status' => 'withdrawn',
            'withdrawn_at' => now(),
            'withdrawal_reason' => $validated['withdrawal_reason'] ?? null,
        ]);

        return redirect()
            ->route('admin.patient-consents.show', $patientConsent)
            ->with('success', 'Consentement révoqué avec succès.');
    }

    public function export(Request $request)
    {
        $query = PatientConsent::query()
            ->with(['patient.user'])
            ->latest();

        // Apply same filters as index
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('patient.user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })
                    ->orWhere('consent_type', 'like', "%{$search}%")
                    ->orWhere('purpose', 'like', "%{$search}%");
            });
        }

        if ($request->has('patient_id')) {
            $query->where('patient_id', $request->patient_id);
        }

        if ($request->has('consent_type')) {
            $query->where('consent_type', $request->consent_type);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $consents = $query->get();

        // Generate CSV
        $filename = 'patient_consents_'.now()->format('Y-m-d_His').'.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($consents) {
            $file = fopen('php://output', 'w');

            // CSV header
            fputcsv($file, [
                'ID',
                'Patient',
                'Type',
                'Objet',
                'Statut',
                'Accordé le',
                'Expire le',
                'Révoqué le',
                'Raison révocation',
            ]);

            // CSV rows
            foreach ($consents as $consent) {
                fputcsv($file, [
                    $consent->id,
                    $consent->patient?->user?->name ?? 'N/A',
                    $consent->consent_type,
                    $consent->purpose,
                    $consent->status,
                    $consent->granted_at?->format('Y-m-d H:i:s') ?? 'N/A',
                    $consent->expires_at?->format('Y-m-d H:i:s') ?? 'N/A',
                    $consent->withdrawn_at?->format('Y-m-d H:i:s') ?? 'N/A',
                    $consent->withdrawal_reason ?? 'N/A',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
