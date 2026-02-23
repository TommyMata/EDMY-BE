<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AgencyImportResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        $allAgent = $this->items->where('agency_name', $this->agency_name);
        $transferred = $allAgent->where('is_import', true);

        $allTransferred = $transferred->count() === $allAgent->count();

        $agency = null;
        if ($transferred->count() > 0) {
            $temp = $transferred->first();
            $agency = getAgencyById($temp->agency_id); // or make a proper relation or service call
        }

        return [
            'id' => $this->id,
            'agency_name' => $this->agency_name,
            'display_name' => $agency->name ?? $this->agency_name,
            'country' => $this->agency_country,
            'ws_agent_rep' => $agency && $transferred->count() > 0
                ? $agency->agentRep->map(fn ($a) => $a->firstname . ' ' . $a->lastname)->implode(', ')
                : $this->ws_agent_rep,
            'transferred_count' => $transferred->count(),
            'total_agents' => $allAgent->count(),
            'all_transferred' => $allTransferred,
            'agents' => $allAgent->map(function ($agent) {
                return [
                    'id' => $agent->id,
                    'name' => trim("{$agent->agent_firstname} {$agent->agent_lastname}"),
                    'email' => $agent->agent_email,
                    'is_import' => $agent->is_import,
                    'agency_id' => $agent->agency_id,
                ];
            })->values(),
        ];
    }
}
