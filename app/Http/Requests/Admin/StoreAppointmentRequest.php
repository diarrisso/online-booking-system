<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create-appointments');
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
            'appointment_type_id' => 'required|exists:appointment_types,id',
            'appointment_date' => 'required|date',
            'time_slot_id' => 'required|exists:time_slots,id',
            'insurance_id' => 'nullable|exists:insurances,id',
            'note' => 'nullable|string',
            'status' => 'required|in:ausstehend,bestätigt,abgeschlossen,cancelled',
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
            'appointment_type_id.required' => 'Le type de rendez-vous est obligatoire',
            'appointment_type_id.exists' => 'Le type de rendez-vous sélectionné n\'existe pas',
            'appointment_date.required' => 'La date du rendez-vous est obligatoire',
            'appointment_date.date' => 'La date du rendez-vous doit être une date valide',
            'time_slot_id.required' => 'Le créneau horaire est obligatoire',
            'time_slot_id.exists' => 'Le créneau horaire sélectionné n\'existe pas',
            'insurance_id.exists' => 'L\'assurance sélectionnée n\'existe pas',
            'status.required' => 'Le statut est obligatoire',
            'status.in' => 'Le statut doit être: ausstehend, bestätigt, abgeschlossen ou cancelled',
        ];
    }
}
