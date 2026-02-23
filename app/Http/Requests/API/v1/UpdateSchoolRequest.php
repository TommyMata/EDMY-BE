<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSchoolRequest extends FormRequest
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
            'is_ws_school' => 'sometimes|required|boolean',
            // 'name' => 'sometimes|required|string|unique:schools,name,'. $this->id,
            'name' => 'sometimes|required|string',
            'desc' => 'nullable|string',
            'file_ext' => 'nullable|string',
            'app_submit_email' => 'nullable|email',
            'url' => 'nullable|url',
            'country_id' => 'sometimes|required|exists:country,id',
            'type_id' => 'sometimes|required|exists:type_school,id',
            'tier_level' => 'sometimes|required|integer|between:1,5',
            'status_id' => 'sometimes|required|exists:post_status,id',
            'fp_status_id' => 'sometimes|required|exists:post_status,id',
            'term_type_id' => 'sometimes|required|exists:school_term_type,id',
            'is_premium_profile' => 'sometimes|required|in:0,1',
            'line1' => 'sometimes|required|string|max:255',
            'line2' => 'nullable|string|max:255',
            'line3' => 'nullable|string|max:255',
            'city' => 'sometimes|required|string|max:100',
            'youtube_url' => 'nullable|url|max:255',
            'youku_url' => 'nullable|url|max:255',
            'province' => 'nullable|string|max:100',
            'usa_state_code' => 'nullable|string|size:2',
            'postal_code' => 'nullable|string|max:20',
            'sm_school_id' => 'nullable|uuid|exists:pgsql2.universities,id',
        ];
    }
}
