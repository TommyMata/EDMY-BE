<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class WellspringHighlightedSchoolWithProgramsResource extends JsonResource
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
            'logo' => $this->logo_url,
            'country' => new WellspringCountryResource($this->country),
            'address' => $this->whenLoaded('address', function () {
                return new WellspringSchoolAddressResource($this->address);
            }),
            'groups' => $this->groups2->pluck('name')->join(', '),
            'ranking_national_university' => optional($this->ranking_national_university)->ranking,
            'ranking_national_public_university' => optional($this->ranking_national_public_university)->ranking,
            'ranking_world_university' => optional($this->ranking_world_university)->ranking,
            'programs' => WellspringProgramSearchResource::collection($this->programs),
        ];
    }
}