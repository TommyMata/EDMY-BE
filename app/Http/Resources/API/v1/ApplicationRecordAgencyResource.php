<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class ApplicationRecordAgencyResource extends JsonResource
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
            'name' => mb_substr($this->name, 0, 20),
            'country_code' => $this->country->country_code,
            'agent_rep' => AgencyAgentRepResource::collection($this->agentRep),
        ];
    }
}
