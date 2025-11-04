<?php

namespace App\Http\Middleware;

use App\Models\ApplicationSettings;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckFacilityFeature
{
    /**
     * Handle an incoming request.
     *
     * Verify if a specific facility feature is enabled before allowing access
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $feature): Response
    {
        $settings = ApplicationSettings::current();

        // Feature mapping
        $featureMap = [
            'hospitalizations' => 'enable_hospitalizations',
            'operating_rooms' => 'enable_operating_rooms',
            'delivery_rooms' => 'enable_delivery_rooms',
            'emergency' => 'enable_emergency_rooms',
            'inventory' => 'enable_inventory',
            'german_insurance' => 'enable_german_insurance',
        ];

        $settingKey = $featureMap[$feature] ?? null;

        // Check if feature exists and is enabled
        if (! $settingKey || ! $settings?->$settingKey) {
            $featureName = match ($feature) {
                'hospitalizations' => 'Hospitalisations',
                'operating_rooms' => "Salles d'Opération",
                'delivery_rooms' => "Salles d'Accouchement",
                'emergency' => "Services d'Urgence",
                'inventory' => 'Gestion d\'Inventaire',
                'german_insurance' => 'Assurance Allemande',
                default => ucfirst($feature)
            };

            // JSON response for API requests
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Feature not enabled',
                    'message' => "The {$feature} module is not enabled for this facility",
                    'feature' => $feature,
                    'enabled' => false,
                ], 403);
            }

            // Web response with redirect
            return back()
                ->with('error', "Le module \"{$featureName}\" n'est pas activé pour cet établissement. Contactez l'administrateur pour l'activer dans les paramètres de l'application.");
        }

        // Check clinic-only features (hospitalizations, operating_rooms, etc.)
        $clinicOnlyFeatures = ['hospitalizations', 'operating_rooms', 'delivery_rooms', 'emergency'];

        if (in_array($feature, $clinicOnlyFeatures) && $settings->isPrivatePractice()) {
            $featureName = match ($feature) {
                'hospitalizations' => 'Hospitalisations',
                'operating_rooms' => "Salles d'Opération",
                'delivery_rooms' => "Salles d'Accouchement",
                'emergency' => "Services d'Urgence",
                default => ucfirst($feature)
            };

            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Clinic feature only',
                    'message' => "The {$feature} module is only available for clinic facilities",
                    'feature' => $feature,
                    'facility_type' => 'private_practice',
                ], 403);
            }

            return back()
                ->with('error', "Le module \"{$featureName}\" est uniquement disponible pour les cliniques. Votre établissement est configuré comme Cabinet Privé.");
        }

        return $next($request);
    }
}
