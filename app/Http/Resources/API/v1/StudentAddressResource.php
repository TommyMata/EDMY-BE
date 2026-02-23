<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class StudentAddressResource extends JsonResource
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
            'id'               => $this->id,
            'name'             => $this->name,
            'line1'            => $this->line1,
            'line2'            => $this->line2,
            'line3'            => $this->line3,
            'city'             => $this->city,
            'province'         => $this->province,
            'zip'              => $this->zip,
            'is_primary'       => $this->is_primary,
            'address_country'  => $this->country_id,
            'country_name'     => $this->whenLoaded('country', $this->country->country_name ?? ''),
            'usa_state_code'   => $this->usa_state_code ?? '',
            'postal_code'      => $this->postal_code ?? '',
        ];
    }
}
