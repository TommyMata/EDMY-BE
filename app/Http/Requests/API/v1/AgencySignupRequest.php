<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class AgencySignupRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'agency_email' => 'required|string|max:255',
            'agency_name' => 'required|string|min:2|max:100',
            'agency_country_id' => 'required|integer',
            'website' => 'nullable|url|max:255',
            'agent_firstname' => 'required|string|min:1|max:45',
            'agent_lastname' => 'required|string|min:1|max:45',
            'agent_office_number' => 'required|string|min:7'
        ];
    }
}