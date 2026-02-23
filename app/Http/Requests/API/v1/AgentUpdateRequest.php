<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class AgentUpdateRequest extends FormRequest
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
            'firstname' => 'required|string|min:2|max:45',
            'middlename' => 'nullable|string|min:2|max:45',
            'lastname' => 'required|string|min:2|max:45',
            'preferred_name' => 'nullable|string|min:2|max:45',
            'email' => 'required|email|max:255|unique:users,email,' . $this->id,
            'country_id' => 'required|exists:country,id',
            'gender' => 'required|in:M,F',
        ];
    }
}
