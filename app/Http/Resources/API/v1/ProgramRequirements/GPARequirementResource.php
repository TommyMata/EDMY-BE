<?php

namespace App\Http\Resources\API\v1\ProgramRequirements;

use App\Models\WellspringProgramGPA;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;

class GPARequirementResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request): array
    {
        /** @var WellspringProgramGPA $standard */
        $standard = $this->resource['standardGpa'] ?? null;
        /** @var Collection $foundationChild */
        $foundationChilds = $this->resource['foundationChildGpas'] ?? collect();

        return [
            'standard' => $standard ? [
                'gpa' => number_format($standard->gpa, 2),
                'note' => $standard->note,
                'required' => $standard->required,
            ] : null,
            'foundation' => $this->formatFoundationGpa($foundationChilds),
        ];
    }

    /**
     * Format the foundation GPA data based on the collection of foundation child records.
     *
     * This method builds the GPA range from the program_foundation_child collection.
     * It returns an array with:
     * - 'required' (bool): true if a valid GPA is found,
     * - 'min' (float|null): minimum GPA value,
     * - 'max' (float|null): maximum GPA value
     *
     * When there is exactly one record, the method uses the record’s 'ielts_min'
     * value for both min and max, and leaves the label empty.
     *
     * @param \Illuminate\Support\Collection $foundationChilds
     * @return array|null
     */
    protected function formatFoundationGpa($foundationChilds)
    {
        if ($foundationChilds->isEmpty()) {
            return null;
        }

        $required = 1; // 1 - Required
        
        // If there is exactly one foundation child record
        if ($foundationChilds->count() === 1) {
            $value = $foundationChilds->first();
            if ($value->gpa_min > 0) {
                return [
                    'required' => $required,
                    'min' => floatval($value->ielts_min),
                    'max' => floatval($value->ielts_min)
                ];
            }
        }
        // If there is more than one foundation child record
        elseif ($foundationChilds->count() > 1) {
            $gpaValues = $foundationChilds->filter(fn($child) => $child->gpa_min > 0)
                ->sortBy('order')
                ->pluck('gpa_min')
                ->toArray();

            if (!empty($gpaValues)) {
                $min = min($gpaValues);
                $max = max($gpaValues);
                return [
                    'required' => $required,
                    'min' => (float) $min,
                    'max' => (float) $max
                ];
            }
        }

        return null;
    }
}
