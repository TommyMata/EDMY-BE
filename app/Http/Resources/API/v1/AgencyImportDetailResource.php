<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AgencyImportDetailResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            // 'agency_name' => $request->agency_name,
            // 'ws_agent_rep' => $this->ws_agent_rep,
            // 'agency_country' => $this->agency_country,
            // 'agents' => $this->items->where('agency_name', $this->agency_name)->map(function ($agent) {
            //     return [
            //         'fullname' => trim($agent->agent_firstname . ' ' . $agent->agent_lastname),
            //         'email' => $agent->agent_email,
            //         'is_import' => (bool) $agent->is_import,
            //         'agency_id' => $agent->agency_id,
            //     ];
            // })->values(),
            // 'all_transferred' => $this->items->where('agency_name', $this->agency_name)
            //                             ->every(fn($item) => $item->is_import),
            // 'transferred_count' => $this->items->where('agency_name', $this->agency_name)
            //                             ->where('is_import', true)->count(),
            // 'total_agents' => $this->items->where('agency_name', $this->agency_name)->count(),
            // 'agency_details' => optional($this->agency)->only(['name', 'id']),
            // 'agent_reps' => optional($this->agency)->agentRep->map(fn($rep) => $rep->firstname . ' ' . $rep->lastname)->implode(', '),
        ];
    }
}
