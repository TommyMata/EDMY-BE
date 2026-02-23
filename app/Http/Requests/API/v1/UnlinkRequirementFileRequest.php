<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class UnlinkRequirementFileRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'fileId' => 'required|integer',
            'applicationId' => 'required|integer',
            'requirementId' => 'required|integer',
        ];
    }
}
