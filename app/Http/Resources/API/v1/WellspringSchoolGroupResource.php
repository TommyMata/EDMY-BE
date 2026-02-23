<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class WellspringSchoolGroupResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $school = $this->school;
        
        return [
            'id' => $school->id,
            'name' => $school->name,
            'country' => new WellspringCountryResource($school->country),
            'total_programs' => $school->programs_count,
        ];
    }
}
