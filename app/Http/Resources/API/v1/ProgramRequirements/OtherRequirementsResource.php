<?php

namespace App\Http\Resources\API\v1\ProgramRequirements;

use App\Repositories\FileRepository;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\WellspringProgramOtherRequirement
 */
class OtherRequirementsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|null
     */
    public function toArray($request)
    {
        $fileUrl = null;

        if ($this->link !== null) {
            $fileRepository = app(FileRepository::class);

            // The file path in legacy was stored like: /storage/schools/1/download/other-requirement.pdf
            // That '/storage/' points to the public storage, so we need to handle it accordingly.
            // The getFileUrl method will handle access to the storage, so we just need to pass the
            // file path like: 'schools/1/download/other-requirement.pdf'
            $filePath = str_replace('/storage/', '', $this->link);
            $fileUrl = $fileRepository->getFileUrl(
                $filePath,
                2 // Public files
            );
        }

        return [
            'title' => $this->title,
            'desc' => $this->desc,
            'inst' => $this->inst,
            'note' => $this->note,
            'link' => $fileUrl,
        ];
    }
}
