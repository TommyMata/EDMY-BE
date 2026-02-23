<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class StoreSchoolTermsRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'school_ids' => 'required|array',
            'school_ids.*' => 'required|integer',
            'term_name' => 'required',
            'term_year' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'school_ids.required' => 'School IDs are required.',
            'school_ids.array' => 'School IDs must be an array.',
            'school_ids.*.required' => 'Each school ID is required.',
            'school_ids.*.integer' => 'Each school ID must be an integer.',
            'term_name.required' => 'Term name is required.',
            'term_year.required' => 'Term year is required.',
        ];
    }
}