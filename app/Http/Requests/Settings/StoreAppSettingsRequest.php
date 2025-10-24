<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppSettingsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Only admins can update application settings
        return $this->user()?->hasRole('admin') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'primary_color' => ['required', 'string', 'max:50', 'regex:/^\d+\s+\d+%\s+\d+%$/'],
            'secondary_color' => ['required', 'string', 'max:50', 'regex:/^\d+\s+\d+%\s+\d+%$/'],
            'default_locale' => ['required', 'string', 'in:en,fr,de'],
            'fallback_locale' => ['nullable', 'string', 'max:5'],
            'app_name' => ['required', 'string', 'max:255'],
            'timezone' => ['required', 'string', 'timezone'],
            'default_theme' => ['nullable', 'string', 'in:light,dark,system'],
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'primary_color.required' => __('validation.required', ['attribute' => __('ui.settings.primary_color')]),
            'primary_color.regex' => __('validation.hsl_format', ['attribute' => __('ui.settings.primary_color')]),
            'secondary_color.required' => __('validation.required', ['attribute' => __('ui.settings.secondary_color')]),
            'secondary_color.regex' => __('validation.hsl_format', ['attribute' => __('ui.settings.secondary_color')]),
            'default_locale.required' => __('validation.required', ['attribute' => __('ui.settings.default_language')]),
            'default_locale.in' => __('validation.in', ['attribute' => __('ui.settings.default_language')]),
            'app_name.required' => __('validation.required', ['attribute' => __('ui.settings.app_name')]),
            'app_name.max' => __('validation.max.string', ['attribute' => __('ui.settings.app_name'), 'max' => 255]),
            'timezone.required' => __('validation.required', ['attribute' => __('ui.settings.timezone')]),
            'timezone.timezone' => __('validation.timezone', ['attribute' => __('ui.settings.timezone')]),
            'default_theme.in' => __('validation.in', ['attribute' => __('ui.settings.default_theme')]),
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'primary_color' => __('ui.settings.primary_color'),
            'secondary_color' => __('ui.settings.secondary_color'),
            'default_locale' => __('ui.settings.default_language'),
            'fallback_locale' => __('ui.settings.fallback_language'),
            'app_name' => __('ui.settings.app_name'),
            'timezone' => __('ui.settings.timezone'),
            'default_theme' => __('ui.settings.default_theme'),
        ];
    }
}
