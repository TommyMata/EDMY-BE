<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class StoreApplicationRequest extends FormRequest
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
            'is_ws_app' => 'required|boolean',
            'student_id' => 'required|integer',
            'level_id' => 'required|integer',
            'school_id' => 'nullable|integer',
            'program_id' => 'nullable|integer',
            'program_type_id' => 'nullable|integer',
            'term_id' => 'nullable|integer',
            'school_name' => 'nullable|string|max:255',
            'program_name' => 'nullable|string|max:255',
            'state_id' => 'nullable|integer',
        ];
    }
}
