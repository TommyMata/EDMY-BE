<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class WellspringProgramTOFELResource extends JsonResource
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
            'required' => $this->required,
            'ibt' => $this->ibt,
            'ibt_max' => $this->ibt_max,
            'cb' => $this->cb,
            'cb_max' => $this->cb_max,
            'pb' => $this->pb,
            'pb_max' => $this->pb_max,
        ];
    }
}