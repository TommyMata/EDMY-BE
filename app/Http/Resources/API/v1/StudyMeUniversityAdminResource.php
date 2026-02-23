<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudyMeUniversityAdminResource extends JsonResource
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
            'photo_url' => $this->photo_url,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'pending' => $this->pending,
            'last_active' => $this->last_active,
            // 'hidden' => $this->pivot->hidden,
        ];
    }
}
