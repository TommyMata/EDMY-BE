<?php

namespace App\Http\Requests\API\v1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProgramAdmissionRequest extends FormRequest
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

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'passport.required' => 'sometimes|required|boolean',
            'passport.inst' => 'nullable|string',
            'passport.note' => 'nullable|string',

            'personal_statement.required' => 'sometimes|required|boolean',
            'personal_statement.desc' => 'nullable|string',
            'personal_statement.inst' => 'nullable|string',
            'personal_statement.note' => 'nullable|string',

            'financial_statement.required' => 'sometimes|required|boolean',
            'financial_statement.inst' => 'nullable|string',
            'financial_statement.link' => 'nullable|string',
            'financial_statement.file' => 'sometimes|file|mimes:pdf,doc,docx|max:10240', // 10MB max
            'financial_statement.note' => 'nullable|string',

            'reference.required' => 'sometimes|required|boolean',
            'reference.qty' => 'nullable|numeric',
            'reference.inst' => 'nullable|string',
            'reference.note' => 'nullable|string',

            'c_transcript.required' => 'sometimes|required|boolean',
            'c_transcript.inst' => 'nullable|string',
            'c_transcript.note' => 'nullable|string',

            'h_transcript.required' => 'sometimes|required|boolean',
            'h_transcript.inst' => 'nullable|string',
            'h_transcript.note' => 'nullable|string',

            'slate.required' => 'sometimes|required|boolean',
            'slate.score' => 'nullable|numeric',
            'slate.inst' => 'nullable|string',
            'slate.note' => 'nullable|string',

            'sepa.required' => 'sometimes|required|boolean',
            'sepa.score' => 'nullable|numeric',
            'sepa.inst' => 'nullable|string',
            'sepa.note' => 'nullable|string',

            'resume.required' => 'sometimes|required|boolean',
            'resume.inst' => 'nullable|string',
            'resume.note' => 'nullable|string',

            'ielts.required' => 'sometimes|required|boolean',
            'ielts.score' => 'nullable|numeric',
            'ielts.score_max' => 'nullable|numeric',

            'tofel.required' => 'sometimes|required|boolean',
            'tofel.ibt' => 'nullable|numeric',
            'tofel.ibt_max' => 'nullable|numeric',
            'tofel.cb' => 'nullable|numeric',
            'tofel.cb_max' => 'nullable|numeric',
            'tofel.pb' => 'nullable|numeric',
            'tofel.pb_max' => 'nullable|numeric',

            'gmat.required' => 'sometimes|required|boolean',
            'gmat.score' => 'nullable|numeric',
            'gmat.note' => 'nullable|string',

            'act.required' => 'sometimes|required|boolean',
            'act.score' => 'nullable|numeric',
            'act.note' => 'nullable|string',

            'ssat.required' => 'sometimes|required|boolean',
            'ssat.score' => 'nullable|numeric',
            'ssat.note' => 'nullable|string',

            'gre.required' => 'sometimes|required|boolean',
            'gre.score' => 'nullable|numeric',
            'gre.note' => 'nullable|string',

            'sat.required' => 'sometimes|required|boolean',
            'sat.score' => 'nullable|numeric',
            'sat.note' => 'nullable|string',

            'gpa.required' => 'sometimes|required|boolean',
            'gpa.gpa' => 'nullable|numeric',
            'gpa.note' => 'nullable|string',

            'duolingo.required' => 'sometimes|required|boolean',
            'duolingo.score' => 'nullable|numeric',
            'duolingo.score_max' => 'nullable|numeric',

            'other_requirements' => 'sometimes|required|array',
            'other_requirements.*.title' => 'sometimes|required|string',
            'other_requirements.*.desc' => 'nullable|string',
            'other_requirements.*.link' => 'nullable|string',
            'other_requirements.*.file' => 'sometimes|file|mimes:pdf,doc,docx|max:10240', // 10MB max
            'other_requirements.*.inst' => 'nullable|string',
            'other_requirements.*.note' => 'nullable|string',

            'foundation_child' => 'sometimes|required|array',
            'foundation_child.required' => 'sometimes|required|boolean',
            'foundation_child.*.label' => 'sometimes|required|string',
            'foundation_child.*.ielts_min' => 'nullable|numeric',
            'foundation_child.*.ielts_max' => 'nullable|numeric',
            'foundation_child.*.toefl_ibt_min' => 'nullable|numeric',
            'foundation_child.*.toefl_ibt_max' => 'nullable|numeric',
            'foundation_child.*.toefl_cb_min' => 'nullable|numeric',
            'foundation_child.*.toefl_cb_max' => 'nullable|numeric',
            'foundation_child.*.toefl_pb_min' => 'nullable|numeric',
            'foundation_child.*.toefl_pb_max' => 'nullable|numeric',
            'foundation_child.*.gpa_min' => 'nullable|numeric',
        ];
    }
}