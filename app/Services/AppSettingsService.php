<?php

namespace App\Services;

use App\Models\AppSetting;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AppSettingsService
{
    /**
     * Get all application settings
     */
    public function getSettings(): AppSetting
    {
        return AppSetting::get();
    }

    /**
     * Update application settings with validation
     *
     * @throws ValidationException
     */
    public function updateSettings(array $data): AppSetting
    {
        $this->validateSettings($data);

        AppSetting::updateSettings($data);

        return AppSetting::get();
    }

    /**
     * Validate settings data
     *
     * @throws ValidationException
     */
    private function validateSettings(array $data): void
    {
        $validator = Validator::make($data, [
            'primary_color' => ['nullable', 'string', 'max:50', 'regex:/^\d+\s+\d+%\s+\d+%$/'],
            'secondary_color' => ['nullable', 'string', 'max:50', 'regex:/^\d+\s+\d+%\s+\d+%$/'],
            'default_locale' => ['nullable', 'string', 'in:en,fr,de'],
            'fallback_locale' => ['nullable', 'string', 'max:5'],
            'app_name' => ['nullable', 'string', 'max:255'],
            'timezone' => ['nullable', 'string', 'timezone'],
            'default_theme' => ['nullable', 'string', 'in:light,dark,system'],
        ], [
            'primary_color.regex' => 'Primary color must be in HSL format (e.g., "204 70% 57%")',
            'secondary_color.regex' => 'Secondary color must be in HSL format (e.g., "0 0% 92.1%")',
            'default_locale.in' => 'Default locale must be one of: en, fr, de',
            'default_theme.in' => 'Default theme must be one of: light, dark, system',
            'timezone.timezone' => 'Invalid timezone',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
    }

    /**
     * Get a specific setting value
     */
    public function getSetting(string $key, mixed $default = null): mixed
    {
        return AppSetting::getSetting($key, $default);
    }

    /**
     * Reset settings to defaults
     */
    public function resetToDefaults(): AppSetting
    {
        $defaults = [
            'primary_color' => '204 70% 57%',
            'secondary_color' => '0 0% 92.1%',
            'default_locale' => 'fr',
            'fallback_locale' => 'en',
            'app_name' => 'Cabinet Médical',
            'timezone' => 'Europe/Paris',
            'default_theme' => 'system',
        ];

        AppSetting::updateSettings($defaults);

        return AppSetting::get();
    }

    /**
     * Convert HEX color to HSL format for Tailwind
     */
    public function hexToHsl(string $hex): string
    {
        // Remove # if present
        $hex = ltrim($hex, '#');

        // Convert to RGB
        $r = hexdec(substr($hex, 0, 2)) / 255;
        $g = hexdec(substr($hex, 2, 2)) / 255;
        $b = hexdec(substr($hex, 4, 2)) / 255;

        $max = max($r, $g, $b);
        $min = min($r, $g, $b);
        $l = ($max + $min) / 2;

        if ($max === $min) {
            $h = $s = 0; // achromatic
        } else {
            $d = $max - $min;
            $s = $l > 0.5 ? $d / (2 - $max - $min) : $d / ($max + $min);

            switch ($max) {
                case $r:
                    $h = (($g - $b) / $d + ($g < $b ? 6 : 0)) / 6;
                    break;
                case $g:
                    $h = (($b - $r) / $d + 2) / 6;
                    break;
                case $b:
                    $h = (($r - $g) / $d + 4) / 6;
                    break;
            }
        }

        $h = round($h * 360);
        $s = round($s * 100);
        $l = round($l * 100);

        return "{$h} {$s}% {$l}%";
    }

    /**
     * Validate HSL color format
     */
    public function isValidHslColor(string $color): bool
    {
        return (bool) preg_match('/^\d+\s+\d+%\s+\d+%$/', $color);
    }

    /**
     * Clear settings cache
     */
    public function clearCache(): void
    {
        AppSetting::clearCache();
    }
}
