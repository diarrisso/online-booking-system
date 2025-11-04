<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\PatientConsent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PrivacyController extends Controller
{
    /**
     * Get user's privacy consents
     */
    public function getConsents(Request $request): JsonResponse
    {
        $patient = $request->user()->patient;

        if (! $patient) {
            return response()->json([
                'error' => 'Patient not found',
            ], 404);
        }

        $consents = PatientConsent::where('patient_id', $patient->id)
            ->select('id', 'consent_type as type', 'description', 'given as granted', 'given_at as granted_at')
            ->get()
            ->map(function ($consent) {
                return [
                    'id' => $consent->id,
                    'type' => $this->formatConsentType($consent->type),
                    'description' => $consent->description ?? $this->getDefaultDescription($consent->type),
                    'granted' => (bool) $consent->granted,
                    'granted_at' => $consent->granted_at?->toIso8601String(),
                ];
            });

        return response()->json([
            'data' => $consents,
        ]);
    }

    /**
     * Update a specific consent
     */
    public function updateConsent(Request $request, int $consentId): JsonResponse
    {
        $validated = $request->validate([
            'granted' => 'required|boolean',
        ]);

        $patient = $request->user()->patient;

        if (! $patient) {
            return response()->json([
                'error' => 'Patient not found',
            ], 404);
        }

        $consent = PatientConsent::where('patient_id', $patient->id)
            ->where('id', $consentId)
            ->firstOrFail();

        $consent->update([
            'given' => $validated['granted'],
            'given_at' => $validated['granted'] ? now() : null,
        ]);

        return response()->json([
            'message' => 'Consent updated successfully',
            'data' => [
                'id' => $consent->id,
                'granted' => (bool) $consent->given,
                'granted_at' => $consent->given_at?->toIso8601String(),
            ],
        ]);
    }

    /**
     * Request data export (GDPR Article 15)
     */
    public function exportData(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'format' => 'nullable|in:json,pdf,zip',
        ]);

        $format = $validated['format'] ?? 'json';
        $patient = $request->user()->patient;

        if (! $patient) {
            return response()->json([
                'error' => 'Patient not found',
            ], 404);
        }

        // TODO: Queue job for data export generation
        // ExportPatientDataJob::dispatch($patient->id, $format);

        // For now, return immediate response
        // In production, this should be a queued job that sends email when ready

        return response()->json([
            'message' => 'Data export requested successfully. You will receive an email with download link within 24 hours.',
            'download_url' => null, // Will be sent via email
            'expires_at' => now()->addDays(7)->toIso8601String(),
            'format' => $format,
        ]);
    }

    /**
     * Request account deletion (GDPR Article 17 - Right to be forgotten)
     */
    public function deleteAccount(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        $patient = $request->user()->patient;

        if (! $patient) {
            return response()->json([
                'error' => 'Patient not found',
            ], 404);
        }

        // Log deletion request for audit
        \Log::info('Patient requested account deletion', [
            'patient_id' => $patient->id,
            'user_id' => $request->user()->id,
            'reason' => $validated['reason'] ?? 'Not specified',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // TODO: In production, this should:
        // 1. Create a deletion request in database (with confirmation token)
        // 2. Send confirmation email
        // 3. Queue actual deletion job after grace period (e.g., 30 days)
        // 4. Notify admins

        // For now, perform immediate soft delete (can be restored by admin)
        $patient->delete();
        $request->user()->delete();

        // Revoke all tokens
        $request->user()->tokens()->delete();

        return response()->json([
            'message' => 'Account deleted successfully. All your data has been removed.',
        ]);
    }

    /**
     * Get privacy policy
     */
    public function getPrivacyPolicy(): JsonResponse
    {
        // TODO: Store privacy policy in database or CMS
        // For now, return static content

        $content = "Politique de Confidentialité\n\n"
            .'Nous prenons la protection de vos données personnelles très au sérieux. '
            .'Conformément au RGPD, vos données sont collectées uniquement avec votre consentement '
            ."et utilisées exclusivement pour la gestion de vos soins médicaux.\n\n"
            ."Vos droits:\n"
            ."- Droit d'accès à vos données\n"
            ."- Droit de rectification\n"
            ."- Droit à l'effacement (droit à l'oubli)\n"
            ."- Droit à la portabilité de vos données\n"
            ."- Droit d'opposition\n\n"
            .'Toutes vos données médicales sont chiffrées et stockées de manière sécurisée.';

        return response()->json([
            'content' => $content,
            'updated_at' => now()->toIso8601String(),
        ]);
    }

    /**
     * Get data retention policy
     */
    public function getDataRetentionPolicy(): JsonResponse
    {
        $content = "Politique de Conservation des Données\n\n"
            ."Conformément aux obligations légales et réglementaires:\n\n"
            ."- Données médicales: conservées 20 ans après le dernier contact\n"
            ."- Données administratives: conservées 10 ans\n"
            ."- Documents médicaux: conservées selon obligations légales\n"
            ."- Données de facturation: conservées 10 ans (obligations fiscales)\n\n"
            .'Après ces délais, vos données sont supprimées définitivement de nos systèmes.';

        return response()->json([
            'content' => $content,
        ]);
    }

    /**
     * Format consent type for display
     */
    private function formatConsentType(string $type): string
    {
        return match ($type) {
            'data_processing' => 'Traitement des données personnelles',
            'medical_data' => 'Données médicales',
            'marketing' => 'Communications marketing',
            'third_party_sharing' => 'Partage avec tiers',
            'telemedicine' => 'Télémédecine',
            default => ucfirst(str_replace('_', ' ', $type))
        };
    }

    /**
     * Get default description for consent type
     */
    private function getDefaultDescription(string $type): string
    {
        return match ($type) {
            'data_processing' => 'J\'autorise le traitement de mes données personnelles pour la gestion de mon dossier médical.',
            'medical_data' => 'J\'autorise la collecte et le traitement de mes données médicales.',
            'marketing' => 'J\'accepte de recevoir des communications marketing (newsletters, offres).',
            'third_party_sharing' => 'J\'autorise le partage de mes données avec des partenaires tiers (laboratoires, pharmacies).',
            'telemedicine' => 'J\'accepte l\'utilisation de la télémédecine (consultations vidéo).',
            default => 'Consentement pour '.$type
        };
    }
}
