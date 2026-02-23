<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AgentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $agent = $this['agent'];
        // get linked agency
        $agency = null;
        if (!empty($agent->link_agency) && !empty($agent->link_agency->agency)) {
            $agency = [
                'id' => $agent->link_agency->agency->id,
                'name' => $agent->link_agency->agency->name,
                'desc' => $agent->link_agency->agency->desc,
                'logo_url' => $agent->link_agency->agency->logo_url,
            ];
        }

        // get my agencies
        $myAgencies = $this['myAgencies']->map(function ($agency) {
            return [
                'id' => $agency->id,
                'name' => $agency->name,
            ];
        });

        return [
            'id' => $agent->id,
            'firstname' => $agent->firstname,
            'middlename' => $agent->middlename,
            'lastname' => $agent->lastname,
            'preferred_name' => $agent->preferred_name,
            'email' => $agent->email,
            'country_id' => $agent->country_id,
            'gender' => $agent->gender,
            'lastlogin' => $agent->lastlogin,
            'student_count' => $agent->student_count,
            'applications_count' => $agent->applications_count,
            'agency' => $agency,
            'myAgencies' => $myAgencies,
            'created_at' => $agent->created_at,
            'deleted_at' => $agent->deleted_at,
        ];
    }
}