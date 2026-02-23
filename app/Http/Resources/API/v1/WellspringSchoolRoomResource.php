<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class WellspringSchoolRoomResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $isLevelLoaded = $this->relationLoaded('levels');

        return [
            'id' => $this->id,
            'school_id' => $this->school_id,
            'name' => $this->name,
            'price' => $this->price,
            'desc' => $this->desc,
            'board_included' => $this->board_included,
            'location_type_id' => $this->location_type_id,
            'level_id' => $this->when($isLevelLoaded, function () {
                return $this->levels->pluck('level_id');
            }),
        ];
    }
}