<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Services\WellspringProgramService;

class WellspringProgramDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        // load services
        $wellspringProgramService = app(WellspringProgramService::class);

        // calculate discount
        $discountedAmount = $wellspringProgramService->calculateDiscount($this->tuition, $this->discount, $this->program_discount_by_country);

        // get application fee
        $applicationFee = $wellspringProgramService->calculateApplicationFee($this);

        // get all types from parent, children & foundation
        $relatedTypes = $wellspringProgramService->getRelatedTypes($this);

        // get school
        $school = $this->school;

        // filter sibling programs to exclude current, parent, and child programs
        $excludedIds = collect([$this->id]);
    
        if ($this->parent_program) {
            $excludedIds->push($this->parent_program->id);
        }
        
        if ($this->child_programs) {
            $excludedIds = $excludedIds->merge($this->child_programs->pluck('id'));
        }
        
        $siblingPrograms = $this->siblingPrograms->filter(function ($program) use ($excludedIds) {
            return !$excludedIds->contains($program->id);
        });

        return [
            'id' => $this->id,
            'name' => $this->name,
            // 'sacm' => new WellspringProgramSACMTypeResource($this->sacm->type),
            'currency' => new WellspringCountryResource($this->currency),
            'tuition' => new WellspringProgramTuitionResource($this->tuition),
            'application_fee' => $applicationFee,
            'parent_program' => new WellspringParentProgramResource($this->parent_program),
            'child_programs' => WellspringParentProgramResource::collection($this->child_programs),
            // Legacy also included sibling programs
            'sibling_programs' => WellspringParentProgramResource::collection($siblingPrograms),
            'type' => new WellspringProgramTypeResource($this->type),
            'can_apply' => (bool) $this->can_apply,
            'related_type' => $relatedTypes,
            'passport' => $this->passport
                ? new WellspringProgramPassportResource($this->passport)
                : null,
            'personal_statement' => $this->personal_statement
                ? new WellspringProgramPersonalStatementResource($this->personal_statement)
                : null,
            'financial_statement' => $this->financial_statement
                ? new WellspringProgramFinancialStatementResource($this->financial_statement)
                : null,
            'reference' => $this->reference
                ? new WellspringProgramReferenceResource($this->reference)
                : null,
            'c_transcript' => $this->c_transcript
                ? new WellspringProgramCTranscriptResource($this->c_transcript)
                : null,
            'h_transcript' => $this->h_transcript
                ? new WellspringProgramHTranscriptResource($this->h_transcript)
                : null,
            'slate' => $this->slate
                ? new WellspringProgramSlateResource($this->slate)
                : null,
            'sepa' => $this->sepa
                ? new WellspringProgramSepaResource($this->sepa)
                : null,
            'resume' => $this->resume
                ? new WellspringProgramResumeResource($this->resume)
                : null,
            'other_requirements' => $this->whenLoaded('other_requirements', 
                WellspringProgramOtherRequirementResource::collection($this->other_requirements ?? collect())
            ),
            'tofel' => $this->tofel
                ? new WellspringProgramTOFELResource($this->tofel)
                : null,
            'ielts' => $this->ielts
                ? new WellspringProgramIELTSResource($this->ielts)
                : null,
            'gmat' => $this->gmat
                ? new WellspringProgramGMATResource($this->gmat)
                : null,
            'act' => $this->act
                ? new WellspringProgramACTResource($this->act)
                : null,
            'ssat' => $this->ssat
                ? new WellspringProgramSSATResource($this->ssat)
                : null,
            'gre' => $this->gre
                ? new WellspringProgramGREResource($this->gre)
                : null,
            'sat' => $this->sat
                ? new WellspringProgramSATResource($this->sat)
                : null,
            'gpa' => $this->gpa
                ? new WellspringProgramGPAResource($this->gpa)
                : null,
            'duolingo' => $this->duolingo
                ? new WellspringProgramDuolingoResource($this->duolingo)
                : null,
            'latestTerm' => new WellspringProgramTermResource($this->latestTerm),
            'futureTerms' => WellspringProgramTermResource::collection($this->futureTerms),
            'foundation_child' => $this->whenLoaded('foundation_child', 
                WellspringProgramFoundationChildResource::collection($this->foundation_child ?? collect())
            ),
            'rooms' => WellspringSchoolRoomResource::collection($school->rooms),
            'boards' => WellspringSchoolBoardResource::collection($school->boards),
            'fee' => new WellspringProgramFeeResource($this->fee),
            'discount' => [
                'amount' => $discountedAmount,
                'desc' => $this->discount->desc
            ],
            'is_trashed' => $this->trashed(),
        ];
    }
}
