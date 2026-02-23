<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class WellspringSchoolSearchResource extends JsonResource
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
            'desc' => $this->desc,
            'logo' => $this->logo_url, // Use the accessor for logo URL
            'country' => new WellspringCountryResource($this->country),
            'image' => new WellspringSchoolFrontPageImageResource($this->image),
            'address' => $this->whenLoaded('address', function () {
                return new WellspringSchoolAddressResource($this->address);
            }),
            'has_sacm_program' => $this->has_sacm_program,
            'status_id' => $this->status_id,
            'deleted_at' => $this->deleted_at,
        ];
    }
}