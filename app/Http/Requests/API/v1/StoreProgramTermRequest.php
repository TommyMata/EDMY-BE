<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class StoreProgramTermRequest extends FormRequest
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
            'school_id'    => 'required|integer|exists:schools,id',
            'edu_levels'   => 'required|array|min:1',
            'edu_levels.*' => 'integer|exists:program_level,id', 
            'name'         => 'required|string|max:255',
            'term_year'    => 'required|integer|min:2000|max:2100',
            'can_apply'    => 'required|boolean',
            'deadline_date'=> 'required|date',
            'start_date'   => 'required|date',
            'end_date'     => 'required|date|after_or_equal:start_date',
        ];
    }
}