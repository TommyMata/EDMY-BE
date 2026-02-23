<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class StudentContactPersonResource extends JsonResource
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
            'relationship' => $this->relationship,
            'firstname' => $this->firstname,
            'middlename' => $this->middlename,
            'lastname' => $this->lastname,
            'phone' => $this->phone,
            'email' => $this->email,
            'address_id' => $this->address_id,
            'line1' => $this->address ? $this->address->line1 : null,
            'line2' => $this->address ? $this->address->line2 : null,
            'line3' => $this->address ? $this->address->line3 : null,
            'city' => $this->address ? $this->address->city : null,
            'province' => $this->address ? $this->address->province : null,
            'zip' => $this->address ? $this->address->zip : null,
            'country_id' => $this->country_id,
            'country_name' => $this->country ? $this->country->country_name : null,
            'country_phone_code' => $this->country ? $this->country->country_phone_code : null,
        ];
    }
}