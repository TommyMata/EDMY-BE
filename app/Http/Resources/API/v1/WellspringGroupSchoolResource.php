<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class WellspringGroupSchoolResource extends JsonResource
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
        // Determine the logo based on the name
        $customLogo = null;
        if ($this->name === 'American Honors') {
            $customLogo = $fileRepository->getFileUrl('/search/american-honors.png', 3);
        } elseif ($this->name === 'Guaranteed Scholarships') {
            $customLogo = $fileRepository->getFileUrl('/search/scholarship.png', 3);
        }

        $schools = [];
        if ($this->relationLoaded('schools')) {
            foreach ($this->schools as $school) {
                $isCountryLoaded = $school->relationLoaded('country');
                $isAddressLoaded = $school->relationLoaded('address');

                $schools[] = [
                    'id' => $school->id,
                    'logo' => $school->logo_url,
                    'name' => $school->name,
                    'country' => $this->when($isCountryLoaded, function () use ($school) {
                        return new WellspringCountryResource($school->country);
                    }),
                    'address' => $this->when($isAddressLoaded, function () use ($school) {
                        return new WellspringSchoolAddressResource($school->address);
                    }),
                ];
            }
        }

        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'desc' => $this->desc,
            'logo' => $customLogo, // Use the custom logo based on the name
            'schools' => $schools
        ];
    }
}
