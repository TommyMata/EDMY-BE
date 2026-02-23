<?php
namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateApplicationStatusRequest extends FormRequest{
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
            'application_id' => 'required|numeric',
            'status_id' => 'required|numeric',
            'note' => 'nullable|string',
            'self_copy' => 'boolean',
            'email_notification' => 'nullable|array',
            'scholarship_note' => 'nullable|string',
            'scholarship_amount' => 'nullable|numeric',
        ];
    }

}
