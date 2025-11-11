<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Inertia\Inertia;
use Inertia\Response;

class SettingsController extends Controller
{
    public function index(): Response
    {
        $aiSettings = [
            'ai_enabled' => Setting::get('ai_enabled', config('ai.enabled', false)),
            'ai_provider' => Setting::get('ai_provider', config('ai.provider', 'ollama')),
            'ai_api_key' => Setting::get('ai_api_key', config('ai.api_key')) ? '********' : null, // Masquer la clé
            'ai_model' => Setting::get('ai_model', config('ai.model', 'llama3:70b')),
            'ollama_url' => Setting::get('ollama_url', config('ai.ollama.url', 'http://localhost:11434')),
        ];

        return Inertia::render('Admin/Settings/Unified', [
            'settings' => array_merge([
                // General settings
                'clinic_name' => config('app.clinic_name', ''),
                'clinic_address' => config('app.clinic_address', ''),
                'clinic_phone' => config('app.clinic_phone', ''),
                'clinic_email' => config('app.clinic_email', ''),
                'clinic_website' => config('app.clinic_website', ''),
                'opening_hours' => config('app.opening_hours', ''),
                'appointment_duration' => config('app.appointment_duration', 30),
                'booking_advance_days' => config('app.booking_advance_days', 30),
                'cancel_hours_before' => config('app.cancel_hours_before', 24),
                'reminder_hours_before' => config('app.reminder_hours_before', 24),
                'email_notifications' => config('app.email_notifications', true),
                'sms_notifications' => config('app.sms_notifications', false),

                // Application settings
                'facility_type' => config('app.facility_type', 'clinic'),
                'facility_name' => config('app.facility_name', config('app.name', 'Cabinet Médical')),
                'country_code' => config('app.country_code', 'FR'),
                'currency' => config('app.currency', 'EUR'),
                'timezone' => config('app.timezone', 'Europe/Paris'),
                'language' => config('app.locale', 'fr'),
                'enabled_languages' => ['fr', 'de', 'en'],
                'default_vat_rate' => config('app.default_vat_rate', 20),
                'enable_hospitalizations' => config('app.enable_hospitalizations', false),
                'enable_operating_rooms' => config('app.enable_operating_rooms', false),
                'enable_delivery_rooms' => config('app.enable_delivery_rooms', false),
                'enable_emergency_rooms' => config('app.enable_emergency_rooms', false),
                'enable_german_insurance' => config('app.enable_german_insurance', false),
                'enable_inventory' => config('app.enable_inventory', false),
                'auto_invoice_generation' => config('app.auto_invoice_generation', false),

                // Appearance settings
                'primary_color' => config('app.primary_color', '#3b82f6'),
                'secondary_color' => config('app.secondary_color', '#8b5cf6'),
                'default_locale' => config('app.locale', 'fr'),
                'fallback_locale' => config('app.fallback_locale', 'en'),
                'app_name' => config('app.name', 'Cabinet Médical'),
                'default_theme' => config('app.default_theme', 'system'),
            ], $aiSettings),
            'countries' => [
                ['code' => 'FR', 'name' => 'France', 'currency' => 'EUR', 'vat' => 20],
                ['code' => 'DE', 'name' => 'Allemagne', 'currency' => 'EUR', 'vat' => 19],
                ['code' => 'CH', 'name' => 'Suisse', 'currency' => 'CHF', 'vat' => 7.7],
                ['code' => 'BE', 'name' => 'Belgique', 'currency' => 'EUR', 'vat' => 21],
            ],
            'currencies' => [
                ['code' => 'EUR', 'name' => 'Euro', 'symbol' => '€'],
                ['code' => 'CHF', 'name' => 'Franc Suisse', 'symbol' => 'CHF'],
                ['code' => 'USD', 'name' => 'Dollar', 'symbol' => '$'],
            ],
            'timezones' => [
                ['value' => 'Europe/Paris', 'label' => 'Europe/Paris (UTC+1)'],
                ['value' => 'Europe/Berlin', 'label' => 'Europe/Berlin (UTC+1)'],
                ['value' => 'Europe/Zurich', 'label' => 'Europe/Zurich (UTC+1)'],
            ],
            'languages' => [
                ['code' => 'fr', 'name' => 'Français'],
                ['code' => 'de', 'name' => 'Deutsch'],
                ['code' => 'en', 'name' => 'English'],
            ],
            'availableLocales' => [
                ['code' => 'fr', 'name' => 'Français', 'flag' => '🇫🇷'],
                ['code' => 'de', 'name' => 'Deutsch', 'flag' => '🇩🇪'],
                ['code' => 'en', 'name' => 'English', 'flag' => '🇬🇧'],
            ],
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            // AI Settings
            'ai_enabled' => 'nullable|boolean',
            'ai_provider' => 'nullable|string|in:openai,anthropic,ollama',
            'ai_api_key' => 'nullable|string',
            'ai_model' => 'nullable|string',
            'ollama_url' => 'nullable|url',
        ]);

        // Sauvegarder les paramètres AI
        if (isset($validated['ai_enabled'])) {
            Setting::set('ai_enabled', $validated['ai_enabled'], 'boolean');
        }

        if (isset($validated['ai_provider'])) {
            Setting::set('ai_provider', $validated['ai_provider'], 'string');
        }

        if (isset($validated['ai_api_key']) && $validated['ai_api_key'] !== '********') {
            Setting::set('ai_api_key', $validated['ai_api_key'], 'string');
        }

        if (isset($validated['ai_model'])) {
            Setting::set('ai_model', $validated['ai_model'], 'string');
        }

        if (isset($validated['ollama_url'])) {
            Setting::set('ollama_url', $validated['ollama_url'], 'string');
        }

        // Clear config cache pour recharger les nouvelles valeurs
        Artisan::call('config:clear');

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Paramètres IA mis à jour avec succès',
        ]);
    }
}
