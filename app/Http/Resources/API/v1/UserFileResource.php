<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class UserFileResource extends JsonResource
{
    /**
     * Create a new resource instance.
     *
     * @param  mixed  $resource
     * @return void
     */
    public function __construct($resource)
    {
        parent::__construct($resource);
    }
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $filePath = "users/{$this->user_id}/{$this->filename}";

        $fileRepository = app(\App\Repositories\FileRepository::class);
        $fileUrl = $fileRepository->getFileUrl(
            $filePath,
            $this->access_type?->id ?? 1, // Default to private access type if not set
        );

        return [
            'id' => $this->id,
            'file_name' => $this->filename,
            'file_path' => $filePath,
            'file_url' => $fileUrl,
            'created_at' => $this->created_at ? $this->created_at->format('M d, Y') : null,
            'file_size' => $this->formatBytes($this->file_size),
            'token' => $this->token,
            'category_name' => $this->category->name,
        ];
    }

    /**
     * Format the file size from bytes to a human readable string.
     *
     * @param  int  $size
     * @param  int  $precision
     * @return string
     */
    protected function formatBytes($size, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        for ($i = 0; $size >= 1024 && $i < count($units) - 1; $i++) {
            $size /= 1024;
        }
        return round($size, $precision) . ' ' . $units[$i];
    }
}
