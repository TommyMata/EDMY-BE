<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class SchoolTermsForEnrollmentFilterResource extends JsonResource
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
            'term_id' => $this->id,
            'term_name' => "{$this->name} {$this->term_year}",
        ];
    }
}
