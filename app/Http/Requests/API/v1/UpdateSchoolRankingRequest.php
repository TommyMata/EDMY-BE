<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSchoolRankingRequest extends FormRequest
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
            'ranking_national_university.ranking' => 'sometimes|required|numeric',
            'ranking_national_university.note' => 'sometimes|required|string',

            'ranking_national_public_university.ranking' => 'sometimes|required|numeric',
            'ranking_national_public_university.note' => 'sometimes|required|string',

            'ranking_liberal_arts_university.ranking' => 'sometimes|required|numeric',
            'ranking_liberal_arts_university.note' => 'sometimes|required|string',

            'ranking_world_university.ranking' => 'sometimes|required|numeric',
            'ranking_world_university.note' => 'sometimes|required|string',

            'ranking_regional_university.ranking' => 'sometimes|required|numeric',
            'ranking_regional_university.note' => 'sometimes|required|string',
            'ranking_regional_university.region_id' => 'sometimes|required|numeric|exists:ranking_regions,id',

            'ranking_regional_college.ranking' => 'sometimes|required|numeric',
            'ranking_regional_college.note' => 'sometimes|required|string',
            'ranking_regional_college.region_id' => 'sometimes|required|numeric|exists:ranking_regions,id',

            'ranking_custom' => 'sometimes|array',
            'ranking_custom.*.name' => 'sometimes|required|string',
            'ranking_custom.*.note' => 'sometimes|required|string',
        ];
    }
}