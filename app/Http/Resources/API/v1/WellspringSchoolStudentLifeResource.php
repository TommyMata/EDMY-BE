<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class WellspringSchoolStudentLifeResource extends JsonResource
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
            'content' => $this->content,
            'note' => $this->note,
            'thumbnail' => $this->thumbnail ? $fileRepository->getFileUrl($this->thumbnail, 2) : null, // file
        ];
    }
}
