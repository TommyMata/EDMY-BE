<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class WellspringProgramSlateResource extends JsonResource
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
            'score' => $this->score,
            'inst' => $this->inst,
            'note' => $this->note,
        ];
    }
}
