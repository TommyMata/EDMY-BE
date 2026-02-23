<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ChangeProgramRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'selected_program_id' => ['required', 'integer', Rule::exists('programs', 'id')],
            'level_id' => ['required', 'integer', Rule::exists('program_level', 'id')],
            'program_collection_id' => ['nullable', 'integer'],
            'application_id' => ['required', 'integer', Rule::exists('applications', 'id')],
        ];
    }
}
