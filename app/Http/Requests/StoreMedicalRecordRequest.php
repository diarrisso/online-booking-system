<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMedicalRecordRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create-medical-records');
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
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'visit_date' => 'required|date',
            'chief_complaint' => 'nullable|string',
            'history_of_present_illness' => 'nullable|string',
            'physical_examination' => 'nullable|string',
            'diagnosis' => 'nullable|string',
            'diagnosis_code' => 'nullable|string',
            'treatment_plan' => 'nullable|string',
            'follow_up_date' => 'nullable|date',
            'follow_up_instructions' => 'nullable|string',
            'referral_needed' => 'boolean',
            'referral_specialty' => 'nullable|string',
            'referral_notes' => 'nullable|string',
            'lab_tests_ordered' => 'nullable|string',
            'imaging_ordered' => 'nullable|string',
            'vital_signs' => 'nullable|array',
            'height' => 'nullable|numeric',
            'weight' => 'nullable|numeric',
            'allergies_noted' => 'nullable|string',
            'current_medications' => 'nullable|string',
            'private_notes' => 'nullable|string',
            'patient_consent_given' => 'boolean',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'patient_id.required' => 'Le patient est obligatoire',
            'patient_id.exists' => 'Le patient sélectionné n\'existe pas',
            'doctor_id.required' => 'Le médecin est obligatoire',
            'doctor_id.exists' => 'Le médecin sélectionné n\'existe pas',
            'visit_date.required' => 'La date de visite est obligatoire',
            'visit_date.date' => 'La date de visite doit être une date valide',
            'follow_up_date.date' => 'La date de suivi doit être une date valide',
            'height.numeric' => 'La taille doit être un nombre',
            'weight.numeric' => 'Le poids doit être un nombre',
        ];
    }
}
