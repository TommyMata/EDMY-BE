<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEnrollmentRequest extends FormRequest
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
      public function rules()
    {
        return [
            'term_id'              => 'required|integer|exists:program_terms,id',
            'tuition_amount'       => 'nullable|numeric',
            'enrolled_date'        => 'nullable|date',
            'ws_fee_amount'        => 'nullable|numeric',
            'ws_invoice'           => 'nullable|boolean',
            'ws_paid'              => 'nullable|boolean',
            'commission_amount'    => 'nullable|numeric',
            'bonus_amount'         => 'nullable|numeric',
            'agent_paid'           => 'nullable|boolean',
        ];
    }
}
