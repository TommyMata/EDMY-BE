<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class WellspringProgramFoundationChildResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'label' => $this->label,
            'required' => $this->is_academic_english,
            'ielts_min' => $this->ielts_min,
            'ielts_max' => $this->ielts_max,
            'toefl_ibt_min' => $this->toefl_ibt_min,
            'toefl_ibt_max' => $this->toefl_ibt_max,
            'toefl_cb_min' => $this->toefl_cb_min,
            'toefl_cb_max' => $this->toefl_cb_max,
            'toefl_pb_min' => $this->toefl_pb_min,
            'toefl_pb_max' => $this->toefl_pb_max,
            'gpa_min' => $this->gpa_min,
        ];
    }
}