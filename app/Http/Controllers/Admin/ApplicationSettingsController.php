<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApplicationSettings;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ApplicationSettingsController extends Controller
{
    /**
     * Display application settings
     */
    public function index(): Response
    {
        $settings = ApplicationSettings::current() ?? new ApplicationSettings;

        return Inertia::render('Admin/Settings/Application', [
            'settings' => $settings,
            'countries' => $this->getCountries(),
            'currencies' => $this->getCurrencies(),
            'timezones' => $this->getTimezones(),
            'languages' => $this->getLanguages(),
        ]);
    }

    /**
     * Update application settings
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'facility_type' => 'required|in:clinic,private_practice',
            'facility_name' => 'required|string|max:255',
            'country_code' => 'required|string|size:2',
            'currency' => 'required|string|size:3',
            'timezone' => 'required|string',
            'language' => 'required|string|max:5',
            'enabled_languages' => 'required|array',
            'default_vat_rate' => 'required|numeric|min:0|max:100',
            'vat_rates' => 'nullable|array',
            'enable_hospitalizations' => 'boolean',
            'enable_operating_rooms' => 'boolean',
            'enable_delivery_rooms' => 'boolean',
            'enable_emergency_rooms' => 'boolean',
            'enable_german_insurance' => 'boolean',
            'enable_inventory' => 'boolean',
            'auto_invoice_generation' => 'boolean',
            'require_payment_before_consultation' => 'boolean',
            'appointment_duration_default' => 'required|integer|min:5|max:240',
            'max_appointments_per_day' => 'nullable|integer|min:1',
            'business_hours' => 'nullable|array',
        ]);

        // Validation : empêcher désactivation de modules si données actives existent
        $this->validateModuleDeactivation($validated);

        // Validation conditionnelle : certaines fonctionnalités uniquement pour cliniques
        if ($validated['facility_type'] === 'private_practice') {
            $validated['enable_hospitalizations'] = false;
            $validated['enable_operating_rooms'] = false;
            $validated['enable_delivery_rooms'] = false;
            $validated['enable_emergency_rooms'] = false;
        }

        ApplicationSettings::updateSettings($validated);

        return back()->with('success', 'Paramètres mis à jour avec succès. ⚠️ Certains changements nécessitent un rechargement de l\'application.');
    }

    /**
     * Switch facility type (Cabinet ↔ Clinique)
     */
    public function switchFacilityType(Request $request)
    {
        $validated = $request->validate([
            'facility_type' => 'required|in:clinic,private_practice',
            'confirmation' => 'required|accepted',
        ]);

        $settings = ApplicationSettings::current();

        if (! $settings) {
            return back()->withErrors(['error' => 'Settings not initialized']);
        }

        $newType = $validated['facility_type'];

        // Update facility type
        $settings->facility_type = $newType;

        // Automatically disable clinic features if switching to private practice
        if ($newType === 'private_practice') {
            $settings->enable_hospitalizations = false;
            $settings->enable_operating_rooms = false;
            $settings->enable_delivery_rooms = false;
            $settings->enable_emergency_rooms = false;
        }

        $settings->save();

        return back()->with('success', "Type d'établissement modifié avec succès : ".($newType === 'clinic' ? 'Clinique' : 'Cabinet médical'));
    }

    /**
     * Update VAT rates
     */
    public function updateVatRates(Request $request)
    {
        $validated = $request->validate([
            'default_vat_rate' => 'required|numeric|min:0|max:100',
            'vat_rates' => 'required|array',
            'vat_rates.*.category' => 'required|string',
            'vat_rates.*.rate' => 'required|numeric|min:0|max:100',
        ]);

        $settings = ApplicationSettings::current();

        $vatRates = [];
        foreach ($validated['vat_rates'] as $vat) {
            $vatRates[$vat['category']] = $vat['rate'];
        }

        $settings->update([
            'default_vat_rate' => $validated['default_vat_rate'],
            'vat_rates' => $vatRates,
        ]);

        return back()->with('success', 'Taux de TVA mis à jour avec succès');
    }

    /**
     * Update business hours
     */
    public function updateBusinessHours(Request $request)
    {
        $validated = $request->validate([
            'business_hours' => 'required|array',
            'business_hours.*.day' => 'required|string|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'business_hours.*.is_open' => 'required|boolean',
            'business_hours.*.start' => 'nullable|required_if:business_hours.*.is_open,true|date_format:H:i',
            'business_hours.*.end' => 'nullable|required_if:business_hours.*.is_open,true|date_format:H:i|after:business_hours.*.start',
        ]);

        $settings = ApplicationSettings::current();

        $businessHours = [];
        foreach ($validated['business_hours'] as $hours) {
            $businessHours[$hours['day']] = [
                'is_open' => $hours['is_open'],
                'start' => $hours['start'] ?? null,
                'end' => $hours['end'] ?? null,
            ];
        }

        $settings->update(['business_hours' => $businessHours]);

        return back()->with('success', 'Horaires d\'ouverture mis à jour avec succès');
    }

    /**
     * Get available countries
     */
    private function getCountries(): array
    {
        return [
            ['code' => 'DE', 'name' => 'Allemagne', 'currency' => 'EUR', 'vat' => 19.00],
            ['code' => 'FR', 'name' => 'France', 'currency' => 'EUR', 'vat' => 20.00],
            ['code' => 'GN', 'name' => 'Guinée', 'currency' => 'GNF', 'vat' => 0.00],
            ['code' => 'BE', 'name' => 'Belgique', 'currency' => 'EUR', 'vat' => 21.00],
            ['code' => 'CH', 'name' => 'Suisse', 'currency' => 'CHF', 'vat' => 7.70],
            ['code' => 'LU', 'name' => 'Luxembourg', 'currency' => 'EUR', 'vat' => 17.00],
        ];
    }

    /**
     * Get available currencies
     */
    private function getCurrencies(): array
    {
        return [
            ['code' => 'EUR', 'name' => 'Euro', 'symbol' => '€'],
            ['code' => 'GNF', 'name' => 'Franc guinéen', 'symbol' => 'FG'],
            ['code' => 'CHF', 'name' => 'Franc suisse', 'symbol' => 'CHF'],
            ['code' => 'USD', 'name' => 'Dollar américain', 'symbol' => '$'],
        ];
    }

    /**
     * Get available timezones
     */
    private function getTimezones(): array
    {
        return [
            // Guinée
            ['value' => 'Africa/Conakry', 'label' => 'Guinée - Conakry (GMT)'],

            // Afrique
            ['value' => 'Africa/Dakar', 'label' => 'Sénégal - Dakar (GMT)'],
            ['value' => 'Africa/Abidjan', 'label' => "Côte d'Ivoire - Abidjan (GMT)"],
            ['value' => 'Africa/Bamako', 'label' => 'Mali - Bamako (GMT)'],
            ['value' => 'Africa/Ouagadougou', 'label' => 'Burkina Faso - Ouagadougou (GMT)'],
            ['value' => 'Africa/Lagos', 'label' => 'Nigeria - Lagos (WAT)'],
            ['value' => 'Africa/Douala', 'label' => 'Cameroun - Douala (WAT)'],
            ['value' => 'Africa/Casablanca', 'label' => 'Maroc - Casablanca (WET)'],
            ['value' => 'Africa/Tunis', 'label' => 'Tunisie - Tunis (CET)'],
            ['value' => 'Africa/Algiers', 'label' => 'Algérie - Alger (CET)'],

            // Europe
            ['value' => 'Europe/Paris', 'label' => 'France - Paris (CET)'],
            ['value' => 'Europe/Berlin', 'label' => 'Allemagne - Berlin (CET)'],
            ['value' => 'Europe/Brussels', 'label' => 'Belgique - Bruxelles (CET)'],
            ['value' => 'Europe/Luxembourg', 'label' => 'Luxembourg (CET)'],
            ['value' => 'Europe/Zurich', 'label' => 'Suisse - Zurich (CET)'],
            ['value' => 'Europe/London', 'label' => 'Royaume-Uni - Londres (GMT)'],
            ['value' => 'Europe/Madrid', 'label' => 'Espagne - Madrid (CET)'],
            ['value' => 'Europe/Rome', 'label' => 'Italie - Rome (CET)'],
            ['value' => 'Europe/Amsterdam', 'label' => 'Pays-Bas - Amsterdam (CET)'],
            ['value' => 'Europe/Vienna', 'label' => 'Autriche - Vienne (CET)'],
        ];
    }

    /**
     * Get available languages
     */
    private function getLanguages(): array
    {
        return [
            ['code' => 'de', 'name' => 'Deutsch'],
            ['code' => 'fr', 'name' => 'Français'],
            ['code' => 'en', 'name' => 'English'],
        ];
    }

    /**
     * Validate module deactivation - prevent if active data exists
     */
    private function validateModuleDeactivation(array $validated): void
    {
        $currentSettings = ApplicationSettings::current();

        if (! $currentSettings) {
            return;
        }

        // Check hospitalizations
        if (
            $currentSettings->enable_hospitalizations &&
            ! ($validated['enable_hospitalizations'] ?? true)
        ) {
            $activeHospitalizations = \App\Models\Hospitalization::where('status', 'active')->count();
            if ($activeHospitalizations > 0) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'enable_hospitalizations' => "Impossible de désactiver : {$activeHospitalizations} hospitalisation(s) active(s) en cours.",
                ]);
            }
        }

        // Check operating rooms
        if (
            $currentSettings->enable_operating_rooms &&
            ! ($validated['enable_operating_rooms'] ?? true)
        ) {
            $activeSchedules = \App\Models\OperatingRoomSchedule::whereDate('scheduled_date', '>=', now())->count();
            if ($activeSchedules > 0) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'enable_operating_rooms' => "Impossible de désactiver : {$activeSchedules} opération(s) planifiée(s).",
                ]);
            }
        }

        // Check delivery rooms
        if (
            $currentSettings->enable_delivery_rooms &&
            ! ($validated['enable_delivery_rooms'] ?? true)
        ) {
            $activeDeliveries = \App\Models\Delivery::whereIn('status', ['in_progress', 'scheduled'])->count();
            if ($activeDeliveries > 0) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'enable_delivery_rooms' => "Impossible de désactiver : {$activeDeliveries} accouchement(s) en cours ou planifié(s).",
                ]);
            }
        }

        // Check emergency rooms
        if (
            $currentSettings->enable_emergency_rooms &&
            ! ($validated['enable_emergency_rooms'] ?? true)
        ) {
            $activeEmergencies = \App\Models\EmergencyAdmission::whereIn('status', ['waiting', 'in_treatment'])->count();
            if ($activeEmergencies > 0) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'enable_emergency_rooms' => "Impossible de désactiver : {$activeEmergencies} admission(s) d'urgence active(s).",
                ]);
            }
        }

        // Check inventory
        if (
            $currentSettings->enable_inventory &&
            ! ($validated['enable_inventory'] ?? true)
        ) {
            $inventoryItems = \App\Models\InventoryItem::where('quantity', '>', 0)->count();
            if ($inventoryItems > 0) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'enable_inventory' => "Impossible de désactiver : {$inventoryItems} article(s) en stock.",
                ]);
            }
        }
    }
}
