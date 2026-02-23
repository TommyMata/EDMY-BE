<?php


namespace App\Http\Requests\API\v1;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StoreSchoolAccountRequests extends FormRequest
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


    public function rules(): array
    {
        return [
            'email'           => 'required|email|unique:users,email|max:255',
            'firstname'       => 'required|min:2|max:45',
            'middlename'      => 'nullable|min:2|max:45',
            'lastname'        => 'required|min:2|max:45',
            'preferred_name'  => 'nullable|min:2|max:45',
            'country_id'      => 'nullable|integer|exists:country,id',
            'allow_login'     => 'nullable|boolean',
            'schools'         => 'required|array',
            'schools.*.id'    => [
                'required',
                'integer',
                Rule::exists('schools', 'id')
            ],
        ];
    }
}