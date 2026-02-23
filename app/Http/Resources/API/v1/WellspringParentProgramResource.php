<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class WellspringParentProgramResource extends JsonResource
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
            'name' => $this->name,
            'type' => new WellspringProgramTypeResource($this->type),
            'tofel' => new WellspringProgramTOFELResource($this->tofel),
            'ielts' => new WellspringProgramIELTSResource($this->ielts),
            'gmat' => new WellspringProgramGMATResource($this->gmat),
            'duolingo' => new WellspringProgramDuolingoResource($this->duolingo),
        ];
    }
}
