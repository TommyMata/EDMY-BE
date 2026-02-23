<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class CreateReferralApplicationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true; // Public endpoint - no authentication required
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            // User account fields
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email|max:255',
            'password' => 'required|string|min:8|confirmed',

            // Application fields
            'school_id' => 'required|integer|exists:wellspring_schools,id',
            'program_id' => 'required|integer|exists:wellspring_programs,id',
            'term_id' => 'nullable|integer|exists:wellspring_program_terms,id',
            'level_id' => 'nullable|integer|exists:wellspring_program_levels,id',

            // Referral tracking
            'aid' => 'nullable|integer|exists:users,id',
        ];
    }

    /**
     * Get custom validation messages
     *
     * @return array
     */
    public function messages()
    {
        return [
            'firstname.required' => 'First name is required',
            'lastname.required' => 'Last name is required',
            'email.required' => 'Email address is required',
            'email.email' => 'Please provide a valid email address',
            'email.unique' => 'This email is already registered',
            'password.required' => 'Password is required',
            'password.min' => 'Password must be at least 8 characters',
            'password.confirmed' => 'Password confirmation does not match',
            'school_id.required' => 'School selection is required',
            'school_id.exists' => 'Selected school does not exist',
            'program_id.required' => 'Program selection is required',
            'program_id.exists' => 'Selected program does not exist',
            'aid.exists' => 'Invalid referral agent',
        ];
    }
}
