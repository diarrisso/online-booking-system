<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInvoiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create-invoices');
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
            'subtotal' => 'required|numeric|min:0',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'discount' => 'nullable|numeric|min:0',
            'issue_date' => 'required|date',
            'due_date' => 'required|date|after:issue_date',
            'insurance_id' => 'nullable|exists:insurances,id',
            'insurance_coverage' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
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
            'subtotal.required' => 'Le sous-total est obligatoire',
            'subtotal.numeric' => 'Le sous-total doit être un nombre',
            'subtotal.min' => 'Le sous-total doit être positif',
            'tax_rate.required' => 'Le taux de taxe est obligatoire',
            'tax_rate.numeric' => 'Le taux de taxe doit être un nombre',
            'tax_rate.min' => 'Le taux de taxe doit être positif',
            'tax_rate.max' => 'Le taux de taxe ne peut pas dépasser 100%',
            'issue_date.required' => 'La date d\'émission est obligatoire',
            'issue_date.date' => 'La date d\'émission doit être une date valide',
            'due_date.required' => 'La date d\'échéance est obligatoire',
            'due_date.date' => 'La date d\'échéance doit être une date valide',
            'due_date.after' => 'La date d\'échéance doit être après la date d\'émission',
        ];
    }
}
