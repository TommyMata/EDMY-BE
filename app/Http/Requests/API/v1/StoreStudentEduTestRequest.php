<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentEduTestRequest extends FormRequest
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
            'test_id' => 'required|exists:eng_test,id',
            'score' => 'nullable|numeric',
            'test_date' => 'nullable|date',
            'valid_until' => 'nullable|date',
            'expected_test_date' => 'nullable|date',
            'test_center' => 'nullable|string|max:255',
            'report_number' => 'nullable|string|max:255',
        ];
    }
}