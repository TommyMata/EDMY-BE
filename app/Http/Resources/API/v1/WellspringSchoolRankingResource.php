<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;
use Str;

class WellspringSchoolRankingResource extends JsonResource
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
            'national_university' => new WellspringSchoolRankNUResource($this->ranking_national_university),
            'national_public_university' => new WellspringSchoolRankNUResource($this->ranking_national_public_university),
            'liberal_arts_university' => new WellspringSchoolRankLAUResource($this->ranking_liberal_arts_university),
            'regional_university' => new WellspringSchoolRankRUResource($this->ranking_regional_university),
            'regional_college' => new WellspringSchoolRankRCResource($this->ranking_regional_college),
            'world_university' => new WellspringSchoolRankWUResource($this->ranking_world_university),
            'custom' => WellspringSchoolRankCustomResource::collection($this->ranking_custom),
        ];
    }
}