<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProgramTermRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'term_year' => 'required|digits:4|integer|min:2000',
            'can_apply' => 'required|boolean',
            'deadline_date' => 'required|date_format:Y-m-d',
            'start_date' => 'required|date_format:Y-m-d|after_or_equal:deadline_date',
            'end_date' => 'required|date_format:Y-m-d|after_or_equal:start_date',
        ];
    }
}