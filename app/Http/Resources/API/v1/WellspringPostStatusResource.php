<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class WellspringPostStatusResource extends JsonResource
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
            'friendly_name' => $this->friendly_name,
            'desc' => $this->desc,
            'bootstrap_alert_type' => $this->bootstrap_alert_type,
        ];
    }
}
