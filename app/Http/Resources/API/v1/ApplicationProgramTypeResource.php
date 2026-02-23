<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class ApplicationProgramTypeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $programType = $this->type ?? null;
        return [
            'id' => $this->id,
            'name' => $programType ? "{$programType->name} - {$this->name}" : $this->name,
        ];
    }
}
