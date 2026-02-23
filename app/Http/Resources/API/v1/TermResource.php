<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Helpers\GeneralHelper;

class TermResource extends JsonResource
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
            'name' => $this->name,
            'term_year' => $this->term_year,
            'is_current_term' => $this->is_current_term,
            'start_date' => GeneralHelper::formatDateForDisplay($this->start_date),
            'end_date' => GeneralHelper::formatDateForDisplay($this->end_date),
            'created_at' => GeneralHelper::formatDateForDisplay($this->created_at),
            'enrolled_count' => $this->enrolled_count,
        ];
    }
}