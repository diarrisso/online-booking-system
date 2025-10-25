<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDataRetentionPolicyRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'data_type' => 'required|in:medical_records,prescriptions,lab_results,invoices,appointments,images,documents,consent_forms,access_logs,communications,insurance_data,payment_data,custom',
            'custom_data_type' => 'nullable|required_if:data_type,custom|string|max:255',
            'description' => 'nullable|string',
            'retention_period_months' => 'required|integer|min:1',
            'legal_basis' => 'required|in:legal_obligation,contract,consent,legitimate_interest,public_interest,vital_interest',
            'legal_reference' => 'nullable|string',
            'expiry_action' => 'required|in:delete,anonymize,archive,review,transfer',
            'applies_to_minors' => 'boolean',
            'applies_to_deceased' => 'boolean',
            'deceased_retention_extension_months' => 'nullable|integer|min:0',
            'exceptions' => 'nullable|string',
            'legal_hold_override' => 'boolean',
            'auto_delete_enabled' => 'boolean',
            'auto_anonymize_enabled' => 'boolean',
            'warning_days_before_expiry' => 'nullable|integer|min:1',
            'notify_patient' => 'boolean',
            'notify_admin' => 'boolean',
            'archive_location' => 'nullable|string|max:255',
            'archive_format' => 'nullable|in:encrypted_database,encrypted_files,physical_archive,external_service',
            'gdpr_compliant' => 'boolean',
            'gdpr_notes' => 'nullable|string',
            'requires_dpo_approval' => 'boolean',
            'is_active' => 'boolean',
            'effective_from' => 'nullable|date',
            'effective_until' => 'nullable|date|after:effective_from',
        ];
    }
}
