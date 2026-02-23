<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudyMeUniversityNewResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $category = $this->category;

        return [
            'id' => $this->id,
            'title' => $this->title,
            'category' => [
                'id' => $category->id,
                'title' => $category->title,
            ],
            'other_category' => $this->other_category,
            'description' => $this->description,
            'active_url' => $this->active_url,
            'image_url' => $this->image_url,
        ];
    }
}
