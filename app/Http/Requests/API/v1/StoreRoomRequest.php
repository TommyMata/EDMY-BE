<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class StoreRoomRequest extends FormRequest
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
            'school_id' => 'required|integer|exists:schools,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'desc' => 'nullable|string',
            'board_included' => 'required|boolean',
            'location_type_id' => 'required|integer|in:1,2',

            'level_id' => 'required|array',
            'level_id.*' => 'integer|exists:program_level,id'
        ];
    }
}