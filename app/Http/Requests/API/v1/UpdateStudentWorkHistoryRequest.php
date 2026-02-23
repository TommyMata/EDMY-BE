<?php
namespace App\Http\Requests\API\v1;
use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentWorkHistoryRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return[
            'student_id' => 'required|exists:users,id|integer',
            'job_title' => 'required|string|max:255',
            'job_desc' => 'required|string',
            'employer' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date',
            'boss_firstname' => 'nullable|string|max:255',
            'boss_lastname' => 'nullable|string|max:255',
            'boss_gender' => 'nullable|string|max:1',
            'boss_phone' => 'nullable|string|max:20',
            'boss_country_id' => 'required|integer',
            'boss_email' => 'nullable|email|max:255',
            'boss_native_lang' => 'nullable|integer|max:255',
            'boss_eng_proficient' => 'nullable|integer',
        ];
    }

}
