<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class ApplicationAgentRepResource extends JsonResource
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
            'agent_rep_id' => $this->id,
            'agent_rep_name' => $this->firstname . ' ' . $this->lastname,
        ];
    }
}
