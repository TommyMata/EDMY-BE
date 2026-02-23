<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class GetExpectedApplicationsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Ensure all expected keys exist (defaulting to null)
        $this->merge([
            'search' => $this->input('search', null),
            'app_school_id' => $this->input('app_school_id', null),
            'app_edu_level_id' => $this->input('app_edu_level_id', null),
            'terms_status' => $this->input('terms_status', null),
        ]);
    }

    public function rules(): array
    {
        return [
            'limit' => ['integer', 'min:1'],
            'page' => ['integer', 'min:1'],
            'search' => ['nullable', 'string', 'max:255'],

            'app_school_id' => ['nullable', 'integer'],
            'app_edu_level_id' => ['nullable', 'integer'],
            'terms_status' => ['nullable', 'in:current'],
        ];
    }
}