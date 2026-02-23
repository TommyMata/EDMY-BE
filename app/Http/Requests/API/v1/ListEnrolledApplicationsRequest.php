<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class ListEnrolledApplicationsRequest extends FormRequest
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
            'app_agency_id' => $this->input('app_agency_id', null),
            'app_school_id' => $this->input('app_school_id', null),
            'app_edu_level_id' => $this->input('app_edu_level_id', null),
            'app_ws_invoice' => $this->input('app_ws_invoice', null),
            'app_ws_paid' => $this->input('app_ws_paid', null),
            'app_agent_paid' => $this->input('app_agent_paid', null),
            'app_term_id' => $this->input('app_term_id', null),
            'app_status_id' => $this->input('app_status_id', null),
        ]);
    }

    public function rules(): array
    {
        return [
            'limit' => ['integer', 'min:1'],
            'page' => ['integer', 'min:1'],
            'search' => ['nullable', 'string', 'max:255'],

            'app_agency_id' => ['nullable', 'integer'],
            'app_school_id' => ['nullable', 'integer'],
            'app_edu_level_id' => ['nullable', 'integer'],
            'app_ws_invoice' => ['nullable', 'boolean'],
            'app_ws_paid' => ['nullable', 'boolean'],
            'app_agent_paid' => ['nullable', 'boolean'],
            'app_term_id' => ['nullable', 'integer'],
            'app_status_id' => ['nullable', 'integer'],
        ];
    }
}
