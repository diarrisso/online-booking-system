<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePrescriptionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('edit-prescriptions');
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
            'medical_record_id' => 'nullable|exists:medical_records,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'prescription_date' => 'required|date',
            'valid_until' => 'nullable|date',
            'is_renewable' => 'boolean',
            'prescription_type' => 'required|in:initial,renewal,chronic,acute,preventive',
            'medications' => 'required|array|min:1',
            'medications.*.name' => 'required|string',
            'medications.*.dosage' => 'required|string',
            'medications.*.frequency' => 'required|string',
            'medications.*.duration' => 'nullable|string',
            'medications.*.instructions' => 'nullable|string',
            'general_instructions' => 'nullable|string',
            'warnings' => 'nullable|string',
            'status' => 'required|in:active,dispensed,cancelled,expired',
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
            'prescription_date.required' => 'La date de prescription est obligatoire',
            'prescription_date.date' => 'La date de prescription doit être une date valide',
            'valid_until.date' => 'La date de validité doit être une date valide',
            'prescription_type.required' => 'Le type de prescription est obligatoire',
            'prescription_type.in' => 'Le type de prescription n\'est pas valide',
            'medications.required' => 'Au moins un médicament est obligatoire',
            'medications.array' => 'Les médicaments doivent être une liste',
            'medications.min' => 'Au moins un médicament est obligatoire',
            'medications.*.name.required' => 'Le nom du médicament est obligatoire',
            'medications.*.dosage.required' => 'La posologie est obligatoire',
            'medications.*.frequency.required' => 'La fréquence est obligatoire',
            'status.required' => 'Le statut est obligatoire',
            'status.in' => 'Le statut n\'est pas valide',
        ];
    }
}
