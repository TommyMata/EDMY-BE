<?php

namespace App\Http\Resources\API\v1\ProgramRequirements;

use Illuminate\Http\Resources\Json\JsonResource;

class ProgramRequirementRelationResource extends JsonResource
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
            'program_id' => $this->program_id,
            'requirement_id' => $this->requirement_id
        ];
    }
}
