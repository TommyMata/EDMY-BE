<?php

namespace App\Http\Resources\API\v1\ApplicationIssue;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class RequirementIssueResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'description' => $this->desc,
            'is_open' => (bool) $this->is_open,

            'open_user' => $this->whenLoaded('openUser', fn() => [
                'id' => $this->openUser->id,
                'first_name' => $this->openUser->firstname,
                'last_name' => $this->openUser->lastname,
            ]),
            'created_at' => $this->created_at
                ? Carbon::parse($this->created_at)->format('M d, Y')
                : null,
            'close_user' => $this->whenLoaded('closeUser', fn() => [
                'id' => $this->closeUser->id,
                'first_name' => $this->closeUser->firstname,
                'last_name' => $this->closeUser->lastname,
            ]),
            'close_date' => $this->close_date
                ? Carbon::parse($this->close_date)->format('M d, Y')
                : null,
        ];
    }
}
