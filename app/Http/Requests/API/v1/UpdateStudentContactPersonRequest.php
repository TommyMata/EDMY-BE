<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentContactPersonRequest extends FormRequest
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
            'contactId'    => 'required|integer',
            'userId'       => 'required|integer',
            'relationship' => 'required|string|max:50',
            'firstName'    => 'required|string|max:45',
            'middleName'   => 'nullable|string|max:45',
            'lastName'     => 'required|string|max:100',
            'addressId'    => 'required|integer',
            'countryId'    => 'required|integer',
            'phoneNumber'  => 'required|string|max:20',
            'email'        => 'required|email|max:100',
        ];
    }
}
