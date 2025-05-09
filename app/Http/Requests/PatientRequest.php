<?php

namespace App\Http\Requests;

use App\Enums\Gender;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;

class PatientRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }


    protected function prepareForValidation()
    {

        $user = Auth::user();

        $this->merge([
    
            'user_id' => $user->id,
            'email' => $this->input('email') ?: $user->email,
        ]);
    }
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date|before:today',
            'gender' => ['required', 'string', Rule::in(Gender::values())], 
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'primary_insurance' => 'nullable|string|max:255',
            'doctor' => 'nullable|string|max:255',
            'relation' => 'nullable|string|max:255',
            'comment' => 'nullable|string|max:1000',
            'allergies' => 'nullable|string|max:500',
            'user_id' => 'required|exists:users,id',
        
        ];
    }
}