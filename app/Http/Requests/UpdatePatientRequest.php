<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePatientRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('edit-patients');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $patientId = $this->route('patient');

        // Get patient to access user_id
        $patient = \App\Models\Patient::findOrFail($patientId);

        return [
            'email' => 'required|email|unique:users,email,'.$patient->user_id,
            'password' => 'nullable|min:8',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'date_of_birth' => 'required|date|before:today',
            'gender' => 'required|in:male,female,other',
            'national_id' => 'nullable|string|max:50',
            'blood_type' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'address' => 'nullable|string',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'allergies' => 'nullable|string',
            'chronic_diseases' => 'nullable|string',
            'primary_doctor_id' => 'nullable|exists:doctors,id',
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
            'email.required' => 'L\'email est obligatoire',
            'email.email' => 'L\'email doit être une adresse valide',
            'email.unique' => 'Cet email est déjà utilisé',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères',
            'first_name.required' => 'Le prénom est obligatoire',
            'last_name.required' => 'Le nom est obligatoire',
            'phone.required' => 'Le numéro de téléphone est obligatoire',
            'date_of_birth.required' => 'La date de naissance est obligatoire',
            'date_of_birth.before' => 'La date de naissance doit être antérieure à aujourd\'hui',
            'gender.required' => 'Le sexe est obligatoire',
            'gender.in' => 'Le sexe doit être: homme, femme ou autre',
            'blood_type.in' => 'Le groupe sanguin n\'est pas valide',
            'primary_doctor_id.exists' => 'Le médecin sélectionné n\'existe pas',
        ];
    }
}
