<?php

namespace App\Http\Resources\API\v1;

use App\Helpers\GeneralHelper;
use Illuminate\Http\Resources\Json\JsonResource;

class NewApplicationStudentsResource extends JsonResource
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
            'name' => (new GeneralHelper())->userFullName($this),
            'email' => $this->email,
        ];
    }
}
