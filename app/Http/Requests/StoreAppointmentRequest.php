<?php

namespace App\Http\Requests;

use App\Enums\Gender;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAppointmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation(): void
    {
        if ($this->has(0)) {
            $data = $this->get(0);
            $this->replace($data);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {


        if (isset($this->selectedUserId) && $this->selectedUserId > 0) {

            return [
                'insurance' => 'required|exists:insurances,id',
                'appointmentType' => 'required|exists:appointment_types,id',
                'doctor' => 'required|exists:doctors,id',
                'date' => 'required|date|after_or_equal:today',
                'slot.id' => 'required|exists:time_slots,id',
                'user' => 'required|array',
                'user.id' => 'required|exists:users,id',
                'user.name' => 'required|string',
                'user.email' => 'required|email'
            ];

        } else {
            return [
                'firstName' => 'required|string|max:255',
                'lastname' => 'required|string|max:255',
                'gender' => ['required', 'string', Rule::in(Gender::values())],
                'birthDate' => 'required|date',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:20',
                'message' => 'nullable|string',
                'insurance' => 'required|exists:insurances,id',
                'appointmentType' => 'required|exists:appointment_types,id',
                'doctor' => 'required|exists:doctors,id',
                'date' => 'required|date|after_or_equal:today',
                'slot.id' => 'required|exists:time_slots,id'

            ];
        }

    }

    public function messages()
    {
        return [
            'firstName.required' => 'First name is required.',
            'lastname.required' => 'Last name is required.',
            'gender.required' => 'Gender is required.',
            'birthDate.required' => 'Date of birth is required.',
            'email.required' => 'Email is required.',
            'phone.required' => 'Phone number is required.',
            'insurance.required' => 'Insurance is required.',
            'appointmentType.required' => 'Appointment type is required.',
            'doctor.required' => 'Doctor is required.',
            'date.required' => 'Date is required.',
            'slot.id.required' => 'Time slot is required.',
        ];
    }

}
