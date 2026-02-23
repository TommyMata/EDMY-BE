<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class GetStudentFilesForRequirementRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'userId' => 'required|integer',
            'applicationId' => 'required|integer',
            'requirementId' => 'required|integer',
        ];
    }
}
