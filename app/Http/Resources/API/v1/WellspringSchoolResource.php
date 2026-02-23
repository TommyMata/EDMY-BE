<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Services\WellspringSchoolService;
use Str;

class WellspringSchoolResource extends JsonResource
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
        $wellspringSchoolService = app(WellspringSchoolService::class);

        // load relationships
        $smSchool = $this->smSchool;

        // get all ranks
        $allRankings = $wellspringSchoolService->getAllRankings($this);
        $allRanks = $allRankings[0] ?? [];
        $ranking_custom_format = $allRankings[1] ?? [];

        // get program count
        $programsByLevel = $wellspringSchoolService->getProgramsByLevel($this);

        return [
            'id' => $this->id,
            'is_ws_school' => $this->is_ws_school,
            'is_premium_profile' => $this->is_premium_profile,
            'name' => $this->name,
            'desc' => $this->desc,
            'desc_short' => $this->desc_short,
            'app_submit_email' => $this->app_submit_email,
            'token' => $this->token,
            'url' => $this->url,
            'logo' => $this->logo_url,
            'frontpage' => $this->frontpage,
            'country' => new WellspringCountryResource($this->country),
            'address' => new WellspringSchoolAddressResource($this->address),
            'image' => new WellspringSchoolFrontPageImageResource($this->image),
            // 'schoolType' => new WellspringSchoolTypeResource($this->schoolType),
            'all_ranks' => $allRanks,
            'custom_ranks' => $ranking_custom_format,
            'programs' => $programsByLevel,
            'academic' => new WellspringSchoolAcademicResource($this->academic),
            'campus' => $this->campus ? new WellspringSchoolCampusResource($this->campus) : new WellspringSchoolCommunityResource($this->community),
            'studentLife' => new WellspringSchoolStudentLifeResource($this->studentLife),
            'housing' => $this->housing ? new WellspringSchoolHousingResource($this->housing) : new WellspringSchoolDinningResource($this->dinning),
            'sport' => new WellspringSchoolSportResource($this->sport),
            'termType' => new WellspringSchoolTermTypeResource($this->termType),
            'status' => new WellspringPostStatusResource($this->postStatus),
            'fpStatus' => new WellspringPostStatusResource($this->fpPostStatus),
            'schoolType' => new WellspringSchoolTypeResource($this->schoolType),
            'tier_level' => $this->tier_level,
            'order' => $this->order,
            'is_j1' => $this->is_j1,
            'internal_app_flow' => $this->internal_app_flow,
            'hubspot_company_id' => $this->hubspot_company_id,
            'bot' => [
                'title'  => $smSchool?->bot_title ?? null,
                'color'  => $smSchool?->bot_color ?? null,
                'logo'   => $smSchool?->bot_logo ?? null,
                'script' => $smSchool?->bot_script ?? null,
            ],
            'youtube_url' => $this->youtube_url,
            'youku_url' => $this->youku_url,
            'financing_available' => $this->financing_available,
            'sm_school_id' => $this->sm_school_id,
            'deleted_at' => $this->deleted_at,
        ];
    }
}