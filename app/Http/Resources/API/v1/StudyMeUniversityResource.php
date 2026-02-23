<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Services\WellspringSchoolService;

class StudyMeUniversityResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // load services
        $wellspringSchoolService = app(WellspringSchoolService::class);

        // load ws relationships
        $smSchool = $this->smSchool;

        // get all ranks
        $allRankings = $wellspringSchoolService->getAllRankings($this);
        $allRanks = $allRankings[0] ?? [];
        $ranking_custom_format = $allRankings[1] ?? [];

        // get program count
        $programsByLevel = $wellspringSchoolService->getProgramsByLevel($this);

        return [
            'id' => $smSchool->id,
            'ws_school' => [
                'id' => $this->id,
                'logo' => $this->logo_url,
                'financing_available' => $this->financing_available,
                'all_ranks' => $allRanks,
                'custom_ranks' => $ranking_custom_format,
                'academic' => new WellspringSchoolAcademicResource($this->academic),
                'campus' => $this->campus ? new WellspringSchoolCampusResource($this->campus) : new WellspringSchoolCommunityResource($this->community),
                'studentLife' => new WellspringSchoolStudentLifeResource($this->studentLife),
                'housing' => $this->housing ? new WellspringSchoolHousingResource($this->housing) : new WellspringSchoolDinningResource($this->dinning),
                'sport' => new WellspringSchoolSportResource($this->sport),
                'country' => new WellspringCountryResource($this->country),
                'address' => new WellspringSchoolAddressResource($this->address),
                'deleted_at' => $this->deleted_at,
                'is_premium_profile' => $this->is_premium_profile,
            ],
            'name' => $smSchool->name,
            'slug' => $smSchool->slug,
            'url' => $smSchool->url,
            'profile_background_url' => $smSchool->profile_background_url,
            'ref_id' => $smSchool->ref_id,
            'logo_url' => $smSchool->logo_url,
            'about' => $smSchool->about,
            'integrations' => $smSchool->integrations,
            'photos' => $smSchool->photos ?: [],
            'pending' => $smSchool->pending,
            'active' => $smSchool->active,
            'hidden' => $smSchool->hidden,
            'hide_social_section' => $smSchool->hide_social_section,
            'hide_admin_section' => $smSchool->hide_admin_section,
            'hide_staff_section' => $smSchool->hide_staff_section,
            'apply_now_url' => $smSchool->apply_now_url,
            'conditional_offer_url' => $smSchool->conditional_offer_url,
            'last_active' => $smSchool->last_active,
            'tap_url' => $smSchool->tap_url,
            'letter_logo_url' => $smSchool->letter_logo_url,
            'hero_image_url' => $smSchool->hero_image_url,
            'video_url' => $smSchool->video_url,
            'highlights' => $smSchool->highlights,
            'studyAreas' => StudyMeDatasetStudyAreaResource::collection($smSchool->studyAreas),
            'studyLevels' => StudyMeDatasetDesiredStudyLevelResource::collection($smSchool->studyLevels),
            'studyModes' => StudyMeDatasetStudyModeResource::collection($smSchool->studyModes),
            'campuses' => $smSchool->campuses ?: [],
            'pathways' => $smSchool->pathways,
            'youtube_url' => $smSchool->youtube_url,
            'facebook_url' => $smSchool->facebook_url,
            'instagram_username' => $smSchool->instagram_username,
            'instagram_url' => $smSchool->instagram_url,
            'linkedIn_url' => $smSchool->linkedIn_url,
            'weibo_url' => $smSchool->weibo_url,
            'youku_url' => $smSchool->youku_url,
            'wechat_url' => $smSchool->wechat_url,
            'fees_url' => $smSchool->fees_url,
            'accommodations_url' => $smSchool->accommodations_url,
            'entry_requirements_url' => $smSchool->entry_requirements_url,
            'campus_life_url' => $smSchool->campus_life_url,
            'international_viewbook_url' => $smSchool->international_viewbook_url,
            'courses_url' => $smSchool->courses_url,
            'scholarships_url' => $smSchool->scholarships_url,
            'prospectus_url' => $smSchool->prospectus_url,
            'bot' => [
                'title' => $smSchool->bot_title,
                'color' => $smSchool->bot_color,
                'logo' => $smSchool->bot_logo,
                'script' => $smSchool->bot_script,
            ],
            'student_groups' => $smSchool->student_groups ?: [],
            'news' => StudyMeUniversityNewResource::collection($smSchool->uniNews),
            'tiktok_url' => $smSchool->tiktok_url,
            'tencent_url' => $smSchool->tencent_url,
            'academics' => new StudyMeDatasetAcademicsAssessmentResource($smSchool->academic),
            'englishAbility' => new StudyMeDatasetEnglishAbilityResource($smSchool->englishAbility),
            'havePathways' => $smSchool->havePathways,
            'event_title' => $smSchool->event_title,
            'event_description' => $smSchool->event_description,
            'event_link' => $smSchool->event_link,
            'event_image_url' => $smSchool->event_image_url,
            'owner' => new StudyMeUniversityOwnerResource($smSchool->owner),
            'programs' => $programsByLevel,
            'admins' => StudyMeUniversityAdminResource::collection($smSchool->admins),
            'staff' => StudyMeUniversityStaffResource::collection($smSchool->staff),
            'teams' => StudyMeTeamResource::collection($smSchool->teams),
            'affiliations' => StudyMeUniversityAffiliationResource::collection($smSchool->affiliations),
            'newAffiliations' => StudyMeUniversityNewAffiliationResource::collection($smSchool->newAffiliations),
            'course_information_url' => $smSchool->course_information_url,
            'scholarship_url' => $smSchool->scholarship_url,
            'created_at' => $smSchool->created_at,
            'updated_at' => $smSchool->updated_at,
            'deleted_at' => $smSchool->deleted_at,
        ];
    }
}