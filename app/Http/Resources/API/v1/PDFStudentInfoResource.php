<?php
declare(strict_types=1);

namespace App\Http\Resources\API\v1;

use App\Models\Application;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PDFStudentInfoResource extends JsonResource
{
    /**
     * Create a new resource instance.
     *
     * @param mixed $resource
     */
    public function __construct($resource)
    {
        parent::__construct($resource);
    }

    /**
     * Format an address into a single line.
     */
    private function formatAddress($address): string
    {
        // Join address lines with a space.
        $addressLine = collect([$address->line1, $address->line2, $address->line3])
            ->filter() // Remove empty fields.
            ->implode(' ');

        // Join location info with a comma.
        $cityLine = collect([$address->city, $address->province, $address->zip])
            ->filter()
            ->implode(', ');

        $country = $address->country->country_name ?? '';

        // Combine all with appropriate punctuation.
        return trim(sprintf('%s, %s %s', $addressLine, $cityLine, $country));
    }

    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        $data = $this->resource;

        // Ensure the 'application' is an instance of Application.
        $application = $data['application'] instanceof Application
            ? $data['application']
            : null;

        $program = $application->program;
        $programLevel = $program->level;
        $school = $program->school;
        $preferredStates = $application->preferredStates;
        $student = $application->student;
        $passport = $student->passport;
        $phones = $student->phones;
        $contacts = $student->contacts;
        $addresses = $student->addresses;
        $degrees = $program->degrees;

        return [
            'title' => sprintf(
                '%s - %s - %s %s',
                $school->name,
                $program->name,
                $student->firstname,
                $student->lastname
            ),
            'currentDate' => date('M d, Y'),
            'student' => (object) [
                'firstname' => $student->firstname,
                'middlename' => $student->middlename,
                'lastname' => $student->lastname,
                'email' => $student->email,
                'email2' => $student->email2,
                'gender' => $student->gender,
                'country' => $student->country->country_name,
                // 'dateOfBirth' => Carbon::parse($student->generalInfo->dateob)->format('M d, Y'),
                'dateOfBirth' => $student->generalInfo && $student->generalInfo->dateob
                    ? Carbon::parse($student->generalInfo->dateob)->format('M d, Y')
                    : null,
                'cityOfBirth' => $student->generalInfo && $student->generalInfo->cityob
                    ? $student->generalInfo->cityob
                    : null,
                'countryOfBirth' => $student->generalInfo && $student->generalInfo->countryOfBirth
                    ? $student->generalInfo->countryOfBirth->country_name
                    : null,
                'nativeLanguage' => $student->nativeLang ? $student->nativeLang->name : null,
                'engProficiency' => $student->eng_proficiency,
            ],
            'phones' => collect($phones)
                ->map(fn($phone) => (object) [
                    'label' => $phone->phone_name,
                    'number' => ($phone->country?->country_name ?? '') . ' +' . ($phone->country?->country_phone_code ?? '') . ' ' . $phone->phone_number,
                ])
                ->toArray(),
            'program' => (object) [
                'name' => $program->name,
                'degrees' => $degrees ? '(' . $degrees->pluck('name')->implode(', ') . ')' : null,
                'school' => $school->name,
            ],
            'programLevel' => (object) [
                'name' => $programLevel->name,
            ],
            'school' => (object) [
                'name' => $school->name,
                'logoUrl' => $school->logo_url,
            ],
            'preferredStates' => collect($preferredStates)
                ->map(fn($preferredState) => (object) [
                    'name' => $preferredState->state->state_name,
                    'code' => $preferredState->state->state_code,
                ])
                ->toArray(),
            'addresses' => collect($addresses)
                ->map(fn($address) => (object) [
                    'label' => $address->name,
                    'line1' => $address->line1,
                    'line2' => $address->line2,
                    'line3' => $address->line3,
                    'city' => $address->city,
                    'province' => $address->province,
                    'zip' => $address->zip,
                    'country' => $address->country->country_name,
                ])
                ->toArray(),
            'contacts' => collect($contacts)
                ->map(fn($contact) => (object) [
                    'firstname' => $contact->firstname,
                    'lastname' => $contact->lastname,
                    'relationship' => $contact->relationship,
                    'phone' => '+' . $contact->country->country_phone_code . ' ' . $contact->phone,
                    'email' => $contact->email,
                    'address' => $this->formatAddress($contact->address),
                ])
                ->toArray(),
            'passport' => $passport ? (object) [
                'number' => $passport->number,
                'givenName' => $student->firstname,
                'familyName' => $student->lastname,
                'issueDate' => Carbon::parse($passport->issue_date)->format('M d, Y'),
                'expireDate' => Carbon::parse($passport->exp_date)->format('M d, Y'),
                'countryName' => $passport->country->country_name,
            ] : null,
            'engTests' => $student->eng_proficiency !== null
                ? collect($student->engTests)
                    ->map(fn($test) => (object) [
                        'name' => $test->engTest->name,
                        'score' => $test->score,
                        'date' => $test->score_date ? Carbon::parse($test->score_date)->format('M d, Y') : null,
                    ])
                    ->toArray()
                : [],
            'eduTests' => collect($student->eduTests)
                ->map(fn($test) => (object) [
                    'name' => $test->eduTest->name,
                    'score' => $test->score,
                    'testDate' => $test->test_date ? Carbon::parse($test->test_date)->format('M d, Y') : null,
                    'validUntil' => $test->valid_until ? Carbon::parse($test->valid_until)->format('M d, Y') : null,
                    'testCenter' => $test->test_center,
                    'reportNumber' => $test->report_number,
                    'expectedTestDate' => $test->expected_test_date ? Carbon::parse($test->expected_test_date)->format('M d, Y') : null,
                ])
                ->toArray(),
            'eduHistory' => collect($student->eduHistory)
                ->map(fn($history) => (object) [
                    'levelName' => $history->eduLevel->name,
                    'status' => $history->eduStatus->status,
                    'schoolName' => $history->school_name,
                    'program' => $history->program,
                    'degree' => $history->degree,
                    'gpa' => $history->gpa,
                    'endDate' => $history->eduStatus->status !== 'Current'
                        ? Carbon::createFromDate($history->end_year, $history->end_month, 1)->format('M Y')
                        : null,
                ])
                ->toArray(),
            'workHistory' => collect($student->workHistory)
                ->map(fn($history) => (object) [
                    'employer' => $history->employer,
                    'jobTitle' => $history->job_title,
                    'startDate' => Carbon::parse($history->start_date)->format('M d, Y'),
                    'endDate' => $history->end_date ? Carbon::parse($history->end_date)->format('M d, Y') : null,
                ])
                ->toArray(),
            'references' => collect($student->references)
                ->map(fn($reference) => (object) [
                    'firstname' => $reference->firstname,
                    'lastname' => $reference->lastname,
                    'relationship' => $reference->relationship,
                    'phone' => '+' . $reference->country->country_phone_code . ' ' . $reference->phone,
                    'email' => $reference->email,
                    'nativeLanguage' => $reference->nativeLang ? $reference->nativeLang->name : null,
                ])
                ->toArray(),
        ];
    }
}
