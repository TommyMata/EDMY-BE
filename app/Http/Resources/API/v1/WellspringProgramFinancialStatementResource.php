<?php

namespace App\Http\Resources\API\v1;

use App\Repositories\FileRepository;
use Illuminate\Http\Resources\Json\JsonResource;

class WellspringProgramFinancialStatementResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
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
            $fileUrl = $this->link
                ? $fileRepository->getFileUrl(
                    $filePath,
                    2 // Public files
                )
                : null;
        }

        return [
            'required' => $this->required,
            'inst' => $this->inst,
            'link' => $fileUrl,
            'note' => $this->note,
        ];
    }
}
