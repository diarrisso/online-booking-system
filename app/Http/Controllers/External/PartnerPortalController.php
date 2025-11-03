<?php

namespace App\Http\Controllers\External;

use App\Http\Controllers\Controller;
use App\Models\ExternalPartner;
use App\Models\Patient;
use App\Models\PatientDocument;
use App\Models\User;
use App\Notifications\ExternalResultsUploaded;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Inertia\Inertia;
use Inertia\Response;

class PartnerPortalController extends Controller
{
    /**
     * Show partner login page
     */
    public function login(): Response
    {
        return Inertia::render('External/Login');
    }

    /**
     * Authenticate partner
     */
    public function authenticate(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $partner = ExternalPartner::where('contact_email', $validated['email'])
            ->where('status', 'active')
            ->first();

        if (! $partner || ! Hash::check($validated['password'], $partner->password)) {
            return back()->withErrors([
                'email' => 'Les identifiants fournis sont incorrects.',
            ]);
        }

        // Store partner in session
        session(['external_partner_id' => $partner->id]);

        return redirect()->route('external.dashboard');
    }

    /**
     * Partner dashboard
     */
    public function dashboard(): Response
    {
        $partner = $this->getAuthenticatedPartner();

        // Get recent submissions
        $recentDocuments = PatientDocument::where('uploaded_by_partner_id', $partner->id)
            ->with(['patient.user'])
            ->latest()
            ->take(10)
            ->get()
            ->map(function ($doc) {
                return [
                    'id' => $doc->id,
                    'patient_id' => $doc->patient->id,
                    'patient_identifier' => $doc->patient->insurance_number ?? 'PAT-'.$doc->patient->id,
                    'document_type' => $doc->document_type,
                    'uploaded_at' => $doc->created_at->format('d/m/Y H:i'),
                    'status' => $doc->status,
                ];
            });

        // Get statistics
        $stats = [
            'total_submissions' => PatientDocument::where('uploaded_by_partner_id', $partner->id)->count(),
            'pending_orders' => 0, // TODO: implement orders
            'today_submissions' => PatientDocument::where('uploaded_by_partner_id', $partner->id)
                ->whereDate('created_at', today())
                ->count(),
        ];

        return Inertia::render('External/Dashboard', [
            'partner' => [
                'id' => $partner->id,
                'name' => $partner->name,
                'type' => $partner->type,
                'contact_email' => $partner->contact_email,
            ],
            'recentDocuments' => $recentDocuments,
            'stats' => $stats,
        ]);
    }

    /**
     * Show upload form
     */
    public function uploadForm(): Response
    {
        $partner = $this->getAuthenticatedPartner();

        // Get list of patient identifiers (RGPD compliant - only IDs)
        $patients = Patient::with('user')
            ->get()
            ->map(function ($patient) {
                return [
                    'id' => $patient->id,
                    'identifier' => $patient->insurance_number ?? 'PAT-'.str_pad($patient->id, 6, '0', STR_PAD_LEFT),
                    'display_name' => $patient->insurance_number ? "Assurance N° {$patient->insurance_number}" : 'Patient ID: PAT-'.str_pad($patient->id, 6, '0', STR_PAD_LEFT),
                ];
            });

        return Inertia::render('External/UploadResults', [
            'partner' => [
                'id' => $partner->id,
                'name' => $partner->name,
                'type' => $partner->type,
            ],
            'patients' => $patients,
        ]);
    }

    /**
     * Upload results document
     */
    public function uploadResults(Request $request)
    {
        $partner = $this->getAuthenticatedPartner();

        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'document_type' => 'required|string|in:laboratory_result,imaging_result,pathology_report,other',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240', // 10MB max
            'test_date' => 'nullable|date',
        ]);

        // Get patient
        $patient = Patient::findOrFail($validated['patient_id']);

        // Store document
        $file = $request->file('document');
        $filename = time().'_'.$file->getClientOriginalName();
        $path = $file->storeAs('patient_documents', $filename, 'private');

        // Create document record
        $document = PatientDocument::create([
            'patient_id' => $patient->id,
            'user_id' => $patient->user_id,
            'document_type' => $validated['document_type'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'file_path' => $path,
            'file_name' => $filename,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'uploaded_by' => 'external_partner',
            'uploaded_by_partner_id' => $partner->id,
            'uploaded_by_partner_name' => $partner->name,
            'status' => 'active',
            'is_encrypted' => true,
            'metadata' => [
                'test_date' => $validated['test_date'] ?? null,
                'partner_type' => $partner->type,
                'submission_date' => now()->toIso8601String(),
            ],
        ]);

        // Send notifications to patient
        $patient->user->notify(new ExternalResultsUploaded($document, $partner->name, $partner->type));

        // Send notification to patient's doctor if assigned
        if ($patient->doctor_id) {
            $doctor = $patient->doctor;
            if ($doctor && $doctor->user) {
                $doctor->user->notify(new ExternalResultsUploaded($document, $partner->name, $partner->type));
            }
        }

        // Send notification to admins
        $adminUsers = User::whereHas('roles', function ($query) {
            $query->where('name', 'admin');
        })->get();

        Notification::send($adminUsers, new ExternalResultsUploaded($document, $partner->name, $partner->type));

        return redirect()->route('external.dashboard')
            ->with('success', 'Résultats téléchargés avec succès. Le patient et son médecin ont été notifiés.');
    }

    /**
     * Logout partner
     */
    public function logout()
    {
        session()->forget('external_partner_id');

        return redirect()->route('external.login')
            ->with('success', 'Déconnexion réussie.');
    }

    /**
     * Get authenticated partner or redirect
     */
    private function getAuthenticatedPartner(): ExternalPartner
    {
        $partnerId = session('external_partner_id');

        if (! $partnerId) {
            abort(redirect()->route('external.login'));
        }

        $partner = ExternalPartner::find($partnerId);

        if (! $partner || $partner->status !== 'active') {
            session()->forget('external_partner_id');
            abort(redirect()->route('external.login')->withErrors(['error' => 'Compte partenaire inactif.']));
        }

        return $partner;
    }
}
