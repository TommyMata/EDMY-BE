<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class SearchAgencyRequest extends FormRequest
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
            'agency_approve' => 'nullable|boolean',
            'agency_status' => 'nullable|integer',
            'agency_sub' => 'nullable|boolean',
            'agency_ws_agent' => 'nullable|array',
            'agency_country' => 'nullable|array',
            'source' => 'nullable|string',
        ];
    }
}
