<?php
namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePassportRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return[
            'user_id' => 'required|integer',
            'number' => 'required|string|max:50',
            'country_of_issue' => 'required|integer',
            'issue_date' => 'required|date',
            'exp_date' => 'required|date',
            'birth_data' => 'required|date',
        ];
    }
}
