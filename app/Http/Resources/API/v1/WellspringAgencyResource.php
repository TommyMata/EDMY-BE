<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WellspringAgencyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'country' => $this->whenLoaded('country', function () {
                return new WellspringCountryResource($this->country);
            }),
            'agent_reps' => $this->whenLoaded('agentRep', function () {
                return $this->agentRep->map(function ($rep) {
                    return trim($rep->firstname . ' ' . $rep->lastname);
                })->implode(', ');
            }),
        ];
    }
}
