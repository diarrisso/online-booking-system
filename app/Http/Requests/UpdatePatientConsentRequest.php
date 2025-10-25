<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePatientConsentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'patient_id' => 'required|exists:patients,id',
            'consent_type' => 'required|in:treatment,data_processing,communication,research,marketing,third_party_sharing',
            'purpose' => 'required|string|max:500',
            'consent_text' => 'required|string',
            'status' => 'required|in:pending,granted,denied,withdrawn,expired',
            'granted_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after:granted_at',
            'withdrawn_at' => 'nullable|date',
            'withdrawal_reason' => 'nullable|string|max:500',
        ];
    }
}
