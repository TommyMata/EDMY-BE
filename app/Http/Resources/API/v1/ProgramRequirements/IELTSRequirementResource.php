<?php

namespace App\Http\Resources\API\v1\ProgramRequirements;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\WellspringProgramIELTS
 */
class IELTSRequirementResource extends JsonResource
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
         * @var \App\Models\WellspringProgramIELTS $requirement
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
            'program_id' => $this->id,
            'required' => $requirement?->required ?? false,
            'score' => $requirement?->score,
            'score_max' => $requirement?->score_max,
            'program_label' => $programLabel
        ];
    }
}
