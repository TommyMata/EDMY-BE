<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSchoolFrontPageRequest extends FormRequest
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
            'file_ext' => 'nullable|string',
            'fp_academic' => 'sometimes|required|string',
            'fp_campus' => 'sometimes|required|string',
            'fp_community' => 'sometimes|required|string',
            'fp_dinning' => 'sometimes|required|string',
            'fp_housing' => 'sometimes|required|string',
            'fp_sport' => 'sometimes|required|string',
            'fp_student_life' => 'sometimes|required|string',
            'youtube_url' => 'nullable|url|max:255',
            'youku_url' => 'nullable|url|max:255',
            'file' => 'sometimes|required|file|mimes:jpg,jpeg,png,webp|max:10240', 
        ];
    }
}