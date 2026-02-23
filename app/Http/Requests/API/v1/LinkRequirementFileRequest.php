<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class LinkRequirementFileRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'fileIds' => 'required|array',
            'fileIds.*' => 'integer',
            'applicationId' => 'required|integer',
            'requirementId' => 'required|integer',
        ];
    }
}
