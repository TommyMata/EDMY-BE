<?php

declare(strict_types=1);

namespace App\Http\Resources\API\v1\Enrollment;

use Illuminate\Http\Resources\Json\JsonResource;

class EnrolledApplicationResource extends JsonResource
{
    public function toArray($request): array
    {
        /** @var \App\Models\Application $application */
        $application = $this->resource;
        /** @var \Illuminate\Support\Collection $enrolled */
        $enrolled = collect($application->enrolled);
        /** @var \Illuminate\Support\Collection $history */
        $history = collect($application->enrollmentHistory);
        /** @var \App\Models\Student|null $student */
        $student = $application->student;
        /** @var \App\Models\WellspringProgram|null $program */
        $program = $application->program;
        /** @var \App\Models\WellspringSchool|null $school */
        $school = $program?->school;
        /** @var \App\Models\Agent|null $agent */
        $agent = $student?->studentAgent?->agent;
        /** @var \App\Models\Agency|null $agency */
        $agency = $agent?->singleAgency;
        /** @var \Illuminate\Support\Collection $agentReps */
        $agentReps = collect($agency?->agentRep);

        $net_tuition = $enrolled->sum(fn($e) => (float) $e->tuition_amount);
        $net_ws_fee = $enrolled->sum(fn($e) => (float) $e->ws_fee_amount);
        $net_commission = $enrolled->sum(fn($e) => (float) $e->commission_amount);
        $net_bonus = $enrolled->sum(fn($e) => (float) $e->bonus_amount);
        $net_due_to_agent = $enrolled->sum(fn($e) => (float) $e->due_to_agent_amount);
        $net_ws = $enrolled->sum(fn($e) => (float) $e->net_to_ws_amount);

        return [
            'application' => [
                'id' => $application->id,
            ],

            'currency' => '$',

            'student' => $student ? [
                'firstname' => $student->firstname,
                'lastname' => $student->lastname,
            ] : null,

            'program' => $program ? [
                'name' => $program->name,
                'level_name' => $program->level?->name,
            ] : null,

            'school' => $school ? [
                'name' => $school->name,
            ] : null,

            'agent' => $agent ? [
                'email' => $agent->email,
                'firstname' => $agent->firstname,
                'lastname' => $agent->lastname,
                'country' => $agent->country
                    ? [
                        'name' => $agent->country->country_name,
                        'code' => $agent->country->country_code,
                    ]
                    : null,
            ] : null,

            'agency' => $agency ? [
                'id' => $agency->id,
                'name' => $agency->name,
                'agents_count' => $agency->agents_count,
            ] : null,

            'agent_representatives' => $agentReps
                ->map(fn($rep) => [
                    'email' => $rep->email,
                    'firstname' => $rep->firstname,
                    'lastname' => $rep->lastname,
                ])
                ->values(),

            'applications_enrolled' => $enrolled
                ->sortByDesc('enrolled_date')
                ->map(fn($e) => [
                    'id' => $e->id,
                    'term_year' => $e->term?->term_year,
                    'term_name' => $e->term?->name,
                    'tuition_amount' => number_format((float) $e->tuition_amount, 2),
                    'ws_fee_amount' => number_format((float) $e->ws_fee_amount, 2),
                    'ws_invoice' => (bool) $e->ws_invoice,
                    'ws_paid' => (bool) $e->ws_paid,
                    'commission_amount' => number_format((float) $e->commission_amount, 2),
                    'bonus_amount' => number_format((float) $e->bonus_amount, 2),
                    'due_to_agent_amount' => number_format((float) $e->due_to_agent_amount, 2),
                    'agent_paid' => (bool) $e->agent_paid,
                    'net_to_ws_amount' => number_format((float) $e->net_to_ws_amount, 2),
                    'enrolled_date' => optional($e->enrolled_date)?->format('M d, Y'),
                    'enrolled_by' => $e->enrolledBy
                        ? [
                            'id' => $e->enrolledBy->id,
                            'firstname' => $e->enrolledBy->firstname,
                            'lastname' => $e->enrolledBy->lastname,
                        ]
                        : null,
                    'updated_at_date' => optional($e->updated_at)?->format('M d, Y'),
                    'updated_at_time' => optional($e->updated_at)?->format('H:i:s'),
                ])
                ->values(),

            'applications_enrollment_history' => $history
                ->sortByDesc('date')
                ->map(fn($h) => [
                    'enrollment_status' => $h->enrollmentStatus?->name,
                    'term_year' => $h->term?->term_year,
                    'term_name' => $h->term?->name,
                    'created_by' => $h->createdBy
                        ? [
                            'firstname' => $h->createdBy->firstname,
                            'lastname' => $h->createdBy->lastname,
                        ]
                        : null,
                    'created_at' => optional($h->created_at)?->format('M d, Y H:i:s'),
                ])
                ->values(),

            'total_amounts' => [
                'net_tuition' => number_format($net_tuition, 2),
                'net_ws_fee' => number_format($net_ws_fee, 2),
                'net_commission' => number_format($net_commission, 2),
                'net_bonus' => number_format($net_bonus, 2),
                'net_due_to_agent' => number_format($net_due_to_agent, 2),
                'net_ws' => number_format($net_ws, 2),
            ],
        ];
    }
}
