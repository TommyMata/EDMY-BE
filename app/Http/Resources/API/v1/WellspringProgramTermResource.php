<?php

namespace App\Http\Resources\API\v1;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class WellspringProgramTermResource extends JsonResource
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
            'can_apply' => $this->can_apply,
            'deadline_date' => $this->deadline_date
                ? Carbon::parse($this->deadline_date)->format('M d, Y')
                : null,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
        ];
    }
}
