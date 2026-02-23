<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Services\WellspringProgramService;

class WellspringProgramResource extends JsonResource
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

        // calculate discount
        $discountedAmount = $wellspringProgramService->calculateDiscount($this->tuition, $this->discount, $this->program_discount_by_country);

        // get all types from parent, children & foundation
        $relatedTypes = $wellspringProgramService->getRelatedTypes($this, true);

        return [
            'id' => $this->id,
            'name' => $this->name,
            'status' => [
                'id' => $this->postStatus->id,
                'name' => $this->postStatus->name,
            ],
            'sacm' => new WellspringProgramSACMTypeResource($this->sacm->type),
            'currency' => new WellspringCountryResource($this->currency),
            'tuition' => new WellspringProgramTuitionResource($this->tuition),
            'commission' => optional($this->program_commission)->amount,
            'type' => new WellspringProgramTypeResource($this->type),
            'related_type' => $relatedTypes,
            'discount' => $discountedAmount,
            'status_id' => $this->status_id,
            'deleted_at' => $this->deleted_at,
        ];
    }
}
