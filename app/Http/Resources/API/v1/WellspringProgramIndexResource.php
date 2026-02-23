<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Services\WellspringProgramService;

class WellspringProgramIndexResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        // Load services
        $wellspringProgramService = app(WellspringProgramService::class);

        // Fetch from request
        $isActive = $request->boolean('is_active', true);

        // Base data
        $data = [
            'id' => $this->id,
            'name' => $this->name,
            'school' => $this->whenLoaded('school', function () {
                return [
                    'id' => $this->school->id,
                    'name' => $this->school->name,
                ];
            }),
        ];

        // Check for active state
        if ($isActive) {
            $data = array_merge($data, [
                'types' => $wellspringProgramService->getRelatedTypes($this, 'name'),
                'status' => $this->whenLoaded('postStatus', function () {
                    return [
                        'id' => $this->postStatus->id,
                        'name' => $this->postStatus->name,
                    ];
                }),
                'currency' => new WellspringCountryResource($this->currency),
                'tuition' => $this->whenLoaded('tuition', function () {
                    return $this->tuition->amount;
                }),
            ]);
        } else {
            $data = array_merge($data, [
                'deleted_at' => optional($this->deleted_at)->format('M d, Y'),
                'status' => 'Deleted',
            ]);
        }

        return $data;
    }
}
