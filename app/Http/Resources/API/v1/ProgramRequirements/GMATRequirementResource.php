<?php

namespace App\Http\Resources\API\v1\ProgramRequirements;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\WellspringProgramGMAT
 */
class GMATRequirementResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        /**
         * @var \App\Models\WellspringProgramGMAT $requirement
         */
        $requirement = $this->resource;
        $program = $requirement->program()->first();

        $directProgramID = 1;
        $programTypeID = $program->type?->id;
        $programTypeName = $program->type?->name;
        $programLabel = ($programTypeID === $directProgramID)
            ? $programTypeName
            : $program->name; // Program name

        return [
            'program_id' => $program->id,
            'required' => $requirement?->required ?? false,
            'note' => $requirement?->note,
            'score' => $requirement?->score,
            'program_label' => $programLabel
        ];
    }
}
