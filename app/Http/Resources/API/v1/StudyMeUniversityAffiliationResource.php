<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudyMeUniversityAffiliationResource extends JsonResource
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
            'name' => $this->name,
            'logo' => $this->logo,
            'country' => $this->country,
            'city' => $this->city,
            'numberOfStudents' => $this->numberOfStudents,
            'website' => $this->website,
            'rank' => $this->rank,
        ];
    }
}
