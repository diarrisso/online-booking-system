<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\PatientConsent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class PatientConsentController extends Controller
{
    public function index(Request $request)
    {
        $patient = $request->user()->patient;

        if (! $patient) {
            abort(403, 'Patient profile not found');
        }

        $consents = PatientConsent::where('patient_id', $patient->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $pendingCount = $consents->where('status', 'pending')->count();
        $grantedCount = $consents->where('status', 'granted')->count();

        return Inertia::render('Patient/Consents/Index', [
            'consents' => $consents,
            'stats' => [
                'pending' => $pendingCount,
                'granted' => $grantedCount,
                'total' => $consents->count(),
            ],
        ]);
    }

    public function show(PatientConsent $consent)
    {
        $patient = auth()->user()->patient;

        if (! $patient || $consent->patient_id !== $patient->id) {
            abort(403, 'Unauthorized');
        }

        return Inertia::render('Patient/Consents/Show', [
            'consent' => $consent,
        ]);
    }

    public function sign(Request $request, PatientConsent $consent)
    {
        $patient = auth()->user()->patient;

        if (! $patient || $consent->patient_id !== $patient->id) {
            abort(403, 'Unauthorized');
        }

        if ($consent->status !== 'pending') {
            return back()->with('error', 'Ce consentement ne peut plus être signé.');
        }

        $validated = $request->validate([
            'action' => 'required|in:grant,deny',
            'signature' => 'required_if:action,grant|nullable|string',
        ]);

        if ($validated['action'] === 'grant') {
            // Save signature as image
            $signaturePath = null;
            if (! empty($validated['signature'])) {
                $signatureData = $validated['signature'];

                // Remove data URL prefix
                $signatureData = str_replace('data:image/png;base64,', '', $signatureData);
                $signatureData = str_replace(' ', '+', $signatureData);
                $imageData = base64_decode($signatureData);

                // Save to storage
                $filename = 'signatures/consent_'.$consent->id.'_'.time().'.png';
                Storage::disk('private')->put($filename, $imageData);
                $signaturePath = $filename;
            }

            $consent->update([
                'status' => 'granted',
                'granted_at' => now(),
                'signature_method' => 'electronic',
                'signature_path' => $signaturePath,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return redirect()
                ->route('patient.consents.index')
                ->with('success', 'Consentement accordé avec succès.');
        } else {
            $consent->update([
                'status' => 'denied',
                'denied_at' => now(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return redirect()
                ->route('patient.consents.index')
                ->with('success', 'Consentement refusé.');
        }
    }

    public function revoke(Request $request, PatientConsent $consent)
    {
        $patient = auth()->user()->patient;

        if (! $patient || $consent->patient_id !== $patient->id) {
            abort(403, 'Unauthorized');
        }

        if ($consent->status !== 'granted') {
            return back()->with('error', 'Ce consentement ne peut pas être révoqué.');
        }

        $validated = $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        $consent->update([
            'status' => 'revoked',
            'revoked_at' => now(),
            'revocation_reason' => $validated['reason'] ?? null,
        ]);

        return redirect()
            ->route('patient.consents.index')
            ->with('success', 'Consentement révoqué avec succès.');
    }
}
