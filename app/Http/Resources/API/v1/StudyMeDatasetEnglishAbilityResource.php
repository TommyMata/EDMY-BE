<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudyMeDatasetEnglishAbilityResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        if (!$this->resource) {
            return [];
        }

        return [
            'id' => $this->id,
            'display' => $this->display,
            'description' => $this->description,
            'shorthand' => $this->shorthand,
            'value' => $this->value,
            'label' => $this->label,
        ];
    }
}
