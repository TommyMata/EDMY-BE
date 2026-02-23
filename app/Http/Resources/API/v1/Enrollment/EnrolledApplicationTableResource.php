<?php

declare(strict_types=1);

namespace App\Http\Resources\API\v1\Enrollment;

use Illuminate\Http\Resources\Json\JsonResource;

class EnrolledApplicationTableResource extends JsonResource
{
    public function toArray($request): array
    {
        /** @var \App\Models\Application $application */
        $application = $this->resource;
        /** @var \App\Models\ApplicationEnrolled|null $lastEnrolled */
        $lastEnrolled = $application->lastEnrolled;
        /** @var \App\Models\Student|null $student */
        $student = $application->student;
        /** @var \App\Models\WellspringProgram|null $program */
        $program = $application->program;
        /** @var \App\Models\WellspringSchool|null $school */
        $school = $program?->school;
        /** @var \App\Models\Agent|null $agent */
        $agent = $student->studentAgent?->agent;
        /** @var \App\Models\Agency|null $agency */
        $agency = $agent?->singleAgency;

        return [
            'id' => $application->id,
            'currency' => '$',
            'school' => $school ? [
                'id' => $school->id,
                'name' => $school->name,
                'token' => $school->token,
            ] : null,
            'school_name' => $application->school_name,
            'program' => $program ? [
                'id' => $program->id,
                'name' => $program->name,
                'level_id' => $program->level_id,
                'level_name' => $program->level?->name,
                'updated_at_data' => $program->updated_at?->format('Y-m-d'),
                'updated_at_time' => $program->updated_at?->format('H:i:s'),
            ] : null,
            'program_name' => $application->program_name,
            'agency' => $agency ? [
                'id' => $agency->id,
                'name' => $agency->name,
                'token' => $agency->token,
                'agent' => $agent ? [
                    'id' => $agent->id,
                    'firstname' => $agent->firstname,
                    'lastname' => $agent->lastname,
                ] : null,
            ] : null,
            'last_enrolled' => $lastEnrolled ? [
                'term_year' => $lastEnrolled->term?->term_year,
                'term_name' => $lastEnrolled->term?->name,
                'is_ws_invoice' => (bool) $lastEnrolled->ws_invoice,
                'is_ws_paid' => (bool) $lastEnrolled->ws_paid,
                'is_agent_paid' => (bool) $lastEnrolled->agent_paid,
                'enrolled_date' => $lastEnrolled->enrolled_date?->format('Y-m-d'),
            ] : null,
            'student' => $student ? [
                'firstname' => $student->firstname,
                'lastname' => $student->lastname,
            ] : null,
            'enrolled_amounts' => [
                'tuition' => number_format((float) $application->enrolled_amount_tuition, 2),
                'ws_fee' => number_format((float) $application->enrolled_amount_ws_fee, 2),
                'commission' => number_format((float) $application->enrolled_amount_commission, 2),
                'bonus' => number_format((float) $application->enrolled_amount_bonus, 2),
                'due_to_agent' => number_format((float) $application->enrolled_amount_due_to_agent, 2),
                'net_to_ws' => number_format((float) $application->enrolled_amount_net_to_ws, 2),
            ],
        ];
    }
}
