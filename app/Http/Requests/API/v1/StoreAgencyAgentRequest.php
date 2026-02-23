<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class StoreAgencyAgentRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'email' => 'required|unique:users|max:255',
            'agent_firstname' => 'required|min:2|max:45',
            'agent_lastname' => 'required|min:2|max:45',
            'agent_middlename' => 'nullable|min:2|max:45',
            'country_id' => 'nullable',
            'password' => 'nullable|string',
            'send_activation' => 'nullable|boolean',
            'is_reviewer' => 'nullable|boolean',
            'see_discount' => 'nullable|boolean',
            'see_commission' => 'nullable|boolean',
            'use_default_public_infos' => 'nullable|boolean',
            'user_public_email' => 'nullable|string|max:255',
            'user_public_phone' => 'nullable|string|max:255',
            'user_public_phone_country_id' => 'nullable',
        ];
    }
}
