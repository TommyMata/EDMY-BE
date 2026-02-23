<?php
namespace App\Http\Requests\API\v1;
use Illuminate\Foundation\Http\FormRequest;




class UpdateStudentRefenceRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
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
