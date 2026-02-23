<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class WellspringSchoolFrontPageImageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $fileRepository = app(\App\Repositories\FileRepository::class);
        
        return [
            'id' => $this->id,
            'name' => $this->name ? $fileRepository->getFileUrl($this->name, 2) : null, // file
        ];
    }
}
