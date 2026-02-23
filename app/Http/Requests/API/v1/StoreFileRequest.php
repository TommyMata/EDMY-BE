<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class StoreFileRequest extends FormRequest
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
            'userId' => 'required|integer',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png,octet-stream|max:10240',
            'fileName' => 'required|string|max:200',
            'applicationId' => 'nullable|integer',
            'requirementId' => 'nullable|integer',
            'categoryId' => 'nullable|integer',
            'description' => 'nullable|string',
        ];
    }
}