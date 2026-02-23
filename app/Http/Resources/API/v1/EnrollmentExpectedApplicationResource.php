<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class EnrollmentExpectedApplicationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        $student = $this->student;
        $agencyId = null;
        $agencyName = null;
        $agentName = null;
        $schoolId = null;
        $levelName = null;

        $agent = $student->agent?->first();
        if($agent) {
            $agency = $agent->agency();
            $agencyId = $agency->id;
            $agencyName = strlen($agency->name) > 20 ? substr($agency->name, 0, 20) . '...' : $agency->name;
            $agentName = $agent->firstname . ' ' . $agent->lastname;
        }

        if ($this->is_ws_app){
            $schoolId = $this->program->school->id;
            $schoolName = $this->program->school->name;
            $programName = $this->program->name;
            $levelName = optional($this->program->level)->name;
        } else {
            $schoolName = $this->school_name;
            $programName = strlen($this->program_name) > 20 ? substr($this->program_name, 0, 20) . '...' : $this->program_name;
        }

        return [
            'id' => $this->id,
            'is_ws_app' => $this->is_ws_app,
            'agency_id' => $agencyId,
            'agency_name' => trim($agencyName),
            'agent_name' => trim($agentName),
            'student_id' => $student->id,
            'student_name' => trim($student->firstname . ' ' . $student->lastname),
            'school_id' => $schoolId,
            'school_name' => $schoolName,
            'program_name' => $programName,
            'level_name' => $levelName,
        ];
    }
}
