<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MedicalIntakeFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Accessible publiquement via token
    }

    public function rules(): array
    {
        return [
            // Informations personnelles (obligatoires)
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'gender' => ['nullable', 'in:male,female,other'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],

            // Adresse (optionnel)
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'country' => ['nullable', 'string', 'max:255'],

            // Informations médicales de base
            'blood_type' => ['nullable', 'string', 'max:5'],
            'allergies' => ['nullable', 'string', 'max:2000'],
            'current_medications' => ['nullable', 'string', 'max:2000'],
            'chronic_conditions' => ['nullable', 'string', 'max:2000'],

            // Antécédents médicaux (JSON arrays)
            'medical_history' => ['nullable', 'array'],
            'medical_history.*.condition' => ['required', 'string', 'max:255'],
            'medical_history.*.year' => ['nullable', 'integer', 'min:1900', 'max:' . date('Y')],

            'surgical_history' => ['nullable', 'array'],
            'surgical_history.*.procedure' => ['required', 'string', 'max:255'],
            'surgical_history.*.year' => ['nullable', 'integer', 'min:1900', 'max:' . date('Y')],

            'family_history' => ['nullable', 'array'],
            'family_history.*.relation' => ['required', 'string', 'max:100'],
            'family_history.*.condition' => ['required', 'string', 'max:255'],

            // Motif de consultation
            'chief_complaint' => ['nullable', 'string', 'max:1000'],
            'symptoms' => ['nullable', 'string', 'max:2000'],
            'symptoms_start_date' => ['nullable', 'date', 'before_or_equal:today'],

            // Style de vie
            'smoking_status' => ['nullable', 'in:never,former,current'],
            'alcohol_consumption' => ['nullable', 'in:never,occasional,regular,heavy'],
            'occupation' => ['nullable', 'string', 'max:255'],

            // Contact d'urgence
            'emergency_contact_name' => ['nullable', 'string', 'max:255'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:20'],
            'emergency_contact_relationship' => ['nullable', 'string', 'max:100'],

            // Assurance
            'insurance_id' => ['nullable', 'exists:insurances,id'],
            'insurance_policy_number' => ['nullable', 'string', 'max:100'],

            // Consentements (obligatoires)
            'gdpr_consent' => ['required', 'accepted'],
            'data_sharing_consent' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => __('Le prénom est obligatoire.'),
            'last_name.required' => __('Le nom est obligatoire.'),
            'date_of_birth.required' => __('La date de naissance est obligatoire.'),
            'date_of_birth.before' => __('La date de naissance doit être antérieure à aujourd\'hui.'),
            'phone.required' => __('Le numéro de téléphone est obligatoire.'),
            'email.email' => __('L\'adresse email doit être valide.'),
            'gdpr_consent.required' => __('Vous devez accepter les conditions RGPD.'),
            'gdpr_consent.accepted' => __('Vous devez accepter les conditions RGPD.'),
        ];
    }
}
