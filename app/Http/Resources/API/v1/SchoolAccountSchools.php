<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class SchoolAccountSchools extends JsonResource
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
            'token' => $this->token,
            'logo' => $this->logo,
            'name' => $this->name,
            'description' => $this->desc,
            'programs_count' => count($this->program ?? []),
            'applications_count' => count($this->applications ?? []),
        ];
    }
}
