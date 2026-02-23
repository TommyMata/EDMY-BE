<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTourRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => 'string|max:255',
            'description' => 'string',
            'destination' => 'string|max:255',
            'price' => 'numeric|min:0',
            'duration_days' => 'integer|min:1',
            'max_capacity' => 'integer|min:1',
            'start_date' => 'date',
            'end_date' => 'date',
            'itinerary' => 'nullable|json',
            'included_services' => 'nullable|json',
            'image_url' => 'nullable|string',
            'is_active' => 'boolean'
        ];
    }
}
