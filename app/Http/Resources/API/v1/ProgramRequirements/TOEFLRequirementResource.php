<?php

namespace App\Http\Resources\API\v1\ProgramRequirements;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\WellspringProgramTOFEL
 */
class TOEFLRequirementResource extends JsonResource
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
         * @var \App\Models\WellspringProgramTOFEL $requirement
         */
        $requirement = $this->resource;
        $program = $requirement->program()->first();

        $directProgramID = 1;
        $conditionalProgramID = 3;
        $programTypeID = $program->type?->id;
        $programTypeName = $program->type?->name;
        $programLabel = ($programTypeID === $directProgramID || $programTypeID === $conditionalProgramID)
            ? $programTypeName
            : $program->name; // Program name

        return [
            'program_id' => $program->id,
            'required' => $requirement?->required ?? false,
            'ibt' => $requirement?->ibt,
            'ibt_max' => $requirement?->ibt_max,
            'pb' => $requirement?->pb,
            'pb_max' => $requirement?->pb_max,
            'cb' => $requirement?->cb,
            'cb_max' => $requirement?->cb_max,
            'program_label' => $programLabel
        ];
    }
}
