<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class UserAuthHistoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        $isLinkAgency = !empty($this->user->link_agency);
        $isLinkStudent = !$isLinkAgency && !empty($this->user->link_student);
        $agency = null;

        if ($isLinkAgency) {
            $agency = $this->user->link_agency->agency;
        } elseif ($isLinkStudent) {
            $agency = $this->user->link_student->agent->link_agency->agency;
        }

        return [
            'id' => $this->id,
            'user' => $this->user->firstname . ' ' . $this->user->lastname,
            'agency_id' => !empty($agency) ? $agency->id : "",
            'agency_name' => !empty($agency) ? $agency->name : "",
            'is_link_agency' => $isLinkAgency,
            'is_link_student' => $isLinkStudent,
            'activity' => ucwords($this->activity),
            'os' => $this->os,
            'browser' => $this->browser,
            'device' => $this->device,
            'ip' => $this->ip,
            'country' => $this->country,
            'date_time' => $this->date_time,
        ];
    }
}
