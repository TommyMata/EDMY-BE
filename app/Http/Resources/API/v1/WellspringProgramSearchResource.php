<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Services\WellspringProgramService;

class WellspringProgramSearchResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        // load services
        $wellspringProgramService = app(WellspringProgramService::class);

        // fetch from relationship
        $school = $this->school;
        $currency = $this->currency;
        $tuition = $this->tuition;
        $level = $this->level;

        // get all types from parent, children & foundation
        $relatedTypes = $wellspringProgramService->getRelatedTypes($this, true);

        return [
            'id' => $this->id,
            'name' => $this->name,
            'school' => [
                'id' => $school->id,
                'name' => $school->name,
                'logo' => $school->logo_url,
            ],
            'level' => new WellspringProgramLevelResource($level),
            'currency' => new WellspringCountryResource($currency),
            'tuition' => new WellspringProgramTuitionResource($tuition),
            'related_type' => $relatedTypes,
        ];
    }
}