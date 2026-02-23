<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AgencySchoolResource extends JsonResource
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
            'school_name' => $this->name,
            'type_school' => $this->type->name,
            'country_name' => $this->country->country_name,
            'country_flag_url' => $this->country->flag_img_url,
        ];
    }
}