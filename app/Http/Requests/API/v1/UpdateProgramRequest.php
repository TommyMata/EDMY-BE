<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProgramRequest extends FormRequest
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
            'can_apply' => 'required|boolean',
            'program_type_id' => 'required|integer|exists:type_program,id',
            'parent_program_id' => 'nullable|integer|exists:programs,id',
            'school_id' => 'required|integer|exists:schools,id',
            'name' => 'required|string|max:255',
            'level_id' => 'required|integer|exists:program_level,id',
            'desc_short' => 'nullable|string|max:500',
            'desc' => 'nullable|string',
            'ask_for_preferred_usa_states' => 'required|boolean',
            'note' => 'nullable|string',
            'score_report_inst' => 'nullable|string',
            'status_id' => 'required|integer|exists:post_status,id',
            'sacm_type_id' => 'required|integer|exists:program_sacm_type,id',
            'currency_id' => 'required|integer|exists:country,id',
            'program_fee' => 'required|integer',
            'tuition_fee' => 'required|integer',
            'tuition_scale_id' => 'required|integer|exists:program_tuition_scale,id',
            'tuition_note' => 'nullable|string',
            'has_discount' => 'required|boolean',
            'cal_type_id' => 'nullable|integer|exists:calculation_type,id',
            'discount_amount' => 'nullable|numeric|min:0',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'discount_description' => 'nullable|string'
        ];
    }
}
