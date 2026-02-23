<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentReferenceRequest extends FormRequest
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
            'student_id' => 'required|exists:users,id|integer',
            'relationship' => 'required|string|max:255',
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'country_id' => 'required|integer',
            'org' => 'nullable|string|max:255',
            'org_address' => 'nullable|string|max:255',
            'org_url' => 'nullable|string|max:255',
            'native_lang_id' => 'nullable|integer',
            'eng_proficient' => 'nullable|integer',
        ];
    }
}
