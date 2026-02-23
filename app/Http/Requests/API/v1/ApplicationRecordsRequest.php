<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class ApplicationRecordsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // default pagination
        $this->mergeIfMissing([
            'limit' => 10,
            'page' => 1,
        ]);

        // normalize any filters to null if not set
        collect([
            'agent_rep',
            'status',
            'state',
            'student_status',
            'agency',
            'school',
        ])->each(function (string $key) {
            $val = $this->input($key, null);
            $this->merge([
                $key => $val === '-1' ? null : $val,
            ]);
        });
    }

    public function rules(): array
    {
        return [
            'limit' => ['integer', 'min:1'],
            'page' => ['integer', 'min:1'],

            'student_name' => ['nullable', 'string', 'max:255'],

            'agent_rep' => ['nullable', 'integer'],

            'status' => ['nullable', 'integer'],

            'state' => ['nullable', 'integer'],

            'student_status' => ['nullable', 'integer'],

            'agency' => ['nullable', 'integer'],

            'school' => ['nullable', 'integer'],

            'bucket_id' => ['nullable', 'integer'],
        ];
    }
}
