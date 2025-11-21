<?php

namespace App\Http\Middleware;

use App\Models\PatientConsent;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPatientConsents
{
    /**
     * Handle an incoming request.
     * Block appointment booking if patient has unsigned consents.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->patient) {
            return $next($request);
        }

        $pendingConsents = PatientConsent::where('patient_id', $user->patient->id)
            ->where('status', 'pending')
            ->count();

        if ($pendingConsents > 0) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Vous devez signer vos consentements avant de prendre un rendez-vous.',
                    'pending_consents' => $pendingConsents,
                    'redirect' => route('patient.consents.index'),
                ], 403);
            }

            return redirect()
                ->route('patient.consents.index')
                ->with('warning', "Vous avez {$pendingConsents} consentement(s) en attente de signature. Veuillez les signer avant de prendre un rendez-vous.");
        }

        return $next($request);
    }
}
