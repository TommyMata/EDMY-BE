<?php

namespace App\Http\Resources\API\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class StudentSummaryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request): array
    {
        $student = $this->resource['student'];
        $phone = $this->resource['phone'];
        $agent = $this->resource['agent'];

        return [
            'student' => [
                'id' => $student->id,
                'firstname' => $student->firstname,
                'middlename' => $student->middlename,
                'lastname' => $student->lastname,
                'preferred_name' => $student->preferred_name,
                'email' => $student->email,
                'allow_login' => (bool) $student->allow_login,
                'country_name' => $student->country?->country_name,
                'country_code' => $student->country?->country_code,
            ],
            'phone' => $phone
                ? [
                    'id' => $phone->id,
                    'phone_number' => $phone->phone_number,
                    'is_primary' => (bool) $phone->is_primary,
                    'country_phone_code' => $phone->country?->country_phone_code,
                ]
                : null,
            'agent' => $agent
                ? [
                    'id' => $agent->id,
                    'firstname' => $agent->firstname,
                    'lastname' => $agent->lastname
                ]
                : null,
        ];
    }
}
