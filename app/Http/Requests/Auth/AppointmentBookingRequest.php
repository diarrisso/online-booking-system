<?php

namespace App\Http\Requests\Auth;

use App\Enums\Gender;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;

class AppointmentBookingRequest extends FormRequest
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
            'firstName' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'gendre' => ['required', 'string', Rule::in(Gender::values())],
            'birthDate' => 'required|date',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'message' => 'nullable|string',
            'insurance' => 'required|exists:insurances,id',
            'appointmentType' => 'required|exists:appointment_types,id',
            'doctor' => 'required|exists:doctors,id',
            'date' => 'required|date|after_or_equal:today',
            'slot' => 'required|array',
            'slot.time' => 'required|string',
        ];
    }
}