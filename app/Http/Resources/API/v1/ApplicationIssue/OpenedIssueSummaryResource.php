<?php

namespace App\Http\Resources\API\v1\ApplicationIssue;

use Illuminate\Http\Resources\Json\JsonResource;

class OpenedIssueSummaryResource extends JsonResource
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
            'requirement_id' => $this['requirement_id'],
            'requirement_name' => $this['requirement_name'],
            'issues_count' => $this['issues_count'],
        ];
    }
}
