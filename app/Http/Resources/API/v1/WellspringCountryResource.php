<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class WellspringCountryResource extends JsonResource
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
            'country_code' => $this->country_code,
            'country_name' => $this->country_name,
            'country_phone_code' => $this->country_phone_code,
            'flag_img_name' => $this->flag_img_name ? $fileRepository->getFileUrl('/flags/32/'.$this->flag_img_name, 3) : null, // file
            'landmark_img_name' => $this->landmark_img_name ? $fileRepository->getFileUrl('/landmark/3x2/'.$this->landmark_img_name, 3) : null, // file
            'local' => $this->local,
            'currency_symbol' => $this->currency_symbol,
            'currency_code' => $this->currency_code,
            'datamap_scope_name' => $this->datamap_scope_name,
            'datamap_country_name' => $this->datamap_country_name,
        ];
    }
}