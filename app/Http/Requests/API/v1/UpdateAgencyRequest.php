<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAgencyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization is handled in the controller
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'agency_name' => 'required|string|min:2|max:60',
            'agency_email' => 'required|email|max:100',
            'agency_phone' => 'required|string|min:6|max:20',
            'agency_country_id' => 'required|integer',
            'agency_desc' => 'nullable|string',
            'agency_logo' => 'nullable',
            'file_ext' => 'nullable|string'
        ];

        if ($this->has('agency_contact_person')) {
            $rules['agency_contact_person'] = 'required|array|min:1';
            $rules['agency_contact_person.*'] = 'integer|min:0';
        }

        if ($this->has('agency_agent_rep_id')) {
            $rules['agency_agent_rep_id'] = 'required|array|min:1';
            $rules['agency_agent_rep_id.*'] = 'integer|min:0';
        }

        if ($this->has('application_submission_flow_id')) {
            $rules['application_submission_flow_id'] = 'required|integer';
        }

        if ($this->has('agency_see_commission')) {
            $rules['agency_see_commission'] = [
                'required',
                Rule::in([0, 1, '0', '1'])
            ];
        }

        if ($this->has('agency_see_discount')) {
            $rules['agency_see_discount'] = [
                'required',
                Rule::in([0, 1, '0', '1'])
            ];
        }

        // Only validate file if it's actually uploaded
        if ($this->hasFile('agency_logo') && $this->file('agency_logo') !== null) {
            $rules['agency_logo'] = 'file';
        }

        return $rules;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $mergeData = [];

        // Handle nullable fields - convert empty strings to null
        if ($this->has('agency_desc') && $this->agency_desc === '') {
            $mergeData['agency_desc'] = null;
        }

        if ($this->has('file_ext') && $this->file_ext === '') {
            $mergeData['file_ext'] = null;
        }

        // Handle logo removal - if no file is uploaded but logo field is present, it means user wants to remove it
        if ($this->has('agency_logo') && !$this->hasFile('agency_logo') && $this->agency_logo === '') {
            $mergeData['agency_logo'] = null;
        }

        // Only convert commission and discount fields if they are present in the request
        if ($this->has('agency_see_commission')) {
            $mergeData['agency_see_commission'] = $this->convertToInteger($this->agency_see_commission);
        }

        if ($this->has('agency_see_discount')) {
            $mergeData['agency_see_discount'] = $this->convertToInteger($this->agency_see_discount);
        }

        if (!empty($mergeData)) {
            $this->merge($mergeData);
        }
    }

    /**
     * Convert various boolean representations to integer.
     */
    private function convertToInteger($value): int
    {
        if ($value === 'true' || $value === true || $value === 1 || $value === '1') {
            return 1;
        }
        return 0;
    }
}
