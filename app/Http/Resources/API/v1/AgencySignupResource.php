<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AgencySignupResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'admin' => $this->admin,
            'ready_to_review' => $this->isValidForApproval() ? 'Yes' : 'No',
            'has_admin' => $this->admin()->exists() && optional($this->admin->first())->activated ? 'Yes' : 'No',
            'has_file_license' => filled($this->file_license) ? 'Yes' : 'No',
            'has_file_certificate' => filled($this->file_certificate) ? 'Yes' : 'No',
            'certificate_name' => filled($this->certificate_name) ? $this->certificate_name : null,
            'reference_count' => $this->reference_count,
            'country' => $this->country,
            'created_at' => $this->created_at,
        ];
    }
}
