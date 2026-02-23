<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'email' => 'required|email|unique:users',
            'firstname' => 'required|string',
            'middlename' => 'nullable|string',
            'lastname' => 'required|string',
            'preferred_name' => 'nullable|string',
            'country_id' => 'nullable|integer',
            'allow_login' => 'nullable|boolean',
            'agent_id' => 'nullable|integer',
        ];
    }

    /**
     * Get custom error messages for validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.unique' => 'A student with this email address already exists.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'firstname.required' => 'First name is required.',
            'lastname.required' => 'Last name is required.',
        ];
    }
}
