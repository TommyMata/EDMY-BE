<?php

namespace App\Http\Resources\API\v1;

use App\Helpers\GeneralHelper;
use Illuminate\Http\Resources\Json\JsonResource;

class AgentInfoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $agencys = $this->myAgency;
        return [
            'id' => $this->id,
            'fullName' => (new GeneralHelper())->userFullName($this),
            'email' => $this->email,
            'country_name' => $this->country_name,
            'country_phone_code' => $this->country_phone_code,
            'country_code' => $this->country_code,
            'phone' => $this->phone,
            'agency' => collect($agencys)
                ->map(fn($agency) => (object) [
                    'id' => $agency->id,
                    'name' => $agency->name,
                    'logo' => $agency->logo,
                    'agent_rep' => collect($agency->agentRep)
                        ->map(fn($agentRep) => (object) [
                            'id' => $agentRep->id,
                            'fullName' => (new GeneralHelper())->userFullName($agentRep)
                        ])->toArray(),
                ])
                ->toArray(),
            'myCompanyReviewers' => $this->myCompanyReviewers,
        ];
    }
}
