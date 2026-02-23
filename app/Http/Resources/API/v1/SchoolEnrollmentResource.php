<?php

namespace App\Http\Resources\API\v1;

use App\Models\WellspringProgram;
use App\Models\Student;
use App\Models\Agent;
use App\Models\Agency;
use App\Models\WellspringSchool;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Resources\Json\JsonResource;

class SchoolEnrollmentResource extends JsonResource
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
        /** @var WellspringSchool $school */
        $school = $this->resource;
        /**
         * @var Collection|Student[] $applications
         */
        $applications = $school->rollingApplications;

        return [
            'id' => $school->id,
            'name' => $school->name,
            'logo_url' => $school->logo_url,
            'applications' => $applications->map(function ($application) {

                /** @var Student $application */
                $student = $application->student;
                /** @var WellspringProgram $program */
                $program = $application->program;
                /** @var Agent $agent */
                $agent = $student?->studentAgent?->agent;
                /** @var Agency $agency */
                $agency = $agent?->singleAgency;

                $tuition_amount = $this->getTuitionAmount($program);

                return [
                    'id' => $application->id,
                    'student' => $student ?
                        [
                            'id' => $application->student->id,
                            'firstname' => $application->student->firstname,
                            'lastname' => $application->student->lastname,
                            'email' => $application->student->email
                        ] : null,
                    'is_ws_app' => (bool) $application->is_ws_app,
                    'program' => $program ?
                        [
                            'id' => $program->id,
                            'name' => $program->name,
                            'level_id' => $program->level_id,
                            'level_name' => $program->level?->name,
                        ] : null,
                    'program_name' => $application->program_name,
                    'agency' => $agency ?
                        [
                            'id' => $agency->id,
                            'name' => $agency->name,
                            'agent' => $agent ?
                                [
                                    'id' => $agent->id,
                                    'firstname' => $agent->firstname,
                                    'lastname' => $agent->lastname
                                ] : null,
                        ] : null,
                    'tuition_amount' => $tuition_amount,
                ];
            })->values(),
        ];
    }

    private function getTuitionAmount(WellspringProgram $program): float
    {
        $tuition = $program?->tuition;
        if ($tuition === null) {
            return 0.0;
        }

        $schoolTermType = $program->school?->termType;
        $termQuantity = $schoolTermType ? intval($schoolTermType->term_qty) : 1;

        if ($termQuantity == 0) {
            $termQuantity = 1;
        }

        return round(floatval($tuition->amount) / $termQuantity, 2);
    }
}
