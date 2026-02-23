<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;
use Str;

class WellspringSchoolFrontPageResource extends JsonResource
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
            'youtube_url' => $this->youtube_url,
            'youku_url' => $this->youku_url,
            'image' => new WellspringSchoolFrontPageImageResource($this->image),
            'academic' => new WellspringSchoolAcademicResource($this->academic),
            'campus' => new WellspringSchoolCampusResource($this->campus),
            'community' => new WellspringSchoolCommunityResource($this->community),
            'studentLife' => new WellspringSchoolStudentLifeResource($this->studentLife),
            'housing' => new WellspringSchoolHousingResource($this->housing),
            'dinning' => new WellspringSchoolDinningResource($this->dinning),
            'sport' => new WellspringSchoolSportResource($this->sport),
        ];
    }
}