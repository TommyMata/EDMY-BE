<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudenEducationHistory extends FormRequest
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
          'student_id' => 'required|exists:users,id',
          'level_id' => 'required|integer',
          'program' => 'nullable|string|max:255',
          'degree' => 'nullable|string|max:255',
          'school_name' => 'required|string|max:255',
          'school_city' => 'nullable|string|max:255',
          'school_country' => 'required|integer:exists:country,id',
          'school_address' => 'nullable|string|max:255',
          'school_phone' => 'nullable|string|max:20',
          'school_url' => 'nullable|string|max:255|url',
          'status_id' => 'nullable|integer',
          'start_month' => 'nullable|integer|min:1|max:12',
          'start_year' => 'nullable|integer|min:1900',
          'end_month' => 'nullable|integer|min:1|max:12',
          'end_year' => 'nullable|integer|min:1900',
          'gpa' => 'nullable|numeric|min:0|max:100',
          'gpa_max' => 'nullable|numeric|min:0|max:100'
        ];
    }
}