<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class WellspringProgramAdmissionDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'passport' => new WellspringProgramPassportResource($this->passport),
            'personal_statement' => new WellspringProgramPersonalStatementResource(resource: $this->personal_statement),
            'financial_statement' => new WellspringProgramFinancialStatementResource($this->financial_statement),
            'reference' => new WellspringProgramReferenceResource($this->reference),
            'c_transcript' => new WellspringProgramCTranscriptResource($this->c_transcript),
            'h_transcript' => new WellspringProgramHTranscriptResource($this->h_transcript),
            'slate' => new WellspringProgramSlateResource($this->slate),
            'sepa' => new WellspringProgramSepaResource($this->sepa),
            'resume' => new WellspringProgramResumeResource($this->resume),
            'other_requirements' => WellspringProgramOtherRequirementResource::collection($this->other_requirements),
            'tofel' => new WellspringProgramTOFELResource($this->tofel),
            'ielts' => new WellspringProgramIELTSResource($this->ielts),
            'gmat' => new WellspringProgramGMATResource($this->gmat),
            'act' => new WellspringProgramACTResource($this->act),
            'ssat' => new WellspringProgramSSATResource($this->ssat),
            'gre' => new WellspringProgramGREResource($this->gre),
            'sat' => new WellspringProgramSATResource($this->sat),
            'gpa' => new WellspringProgramGPAResource($this->gpa),
            'duolingo' => new WellspringProgramDuolingoResource($this->duolingo),
            'foundation_child' => WellspringProgramFoundationChildResource::collection($this->foundation_child),
        ];
    }
}
