<?php
$contacts ??= [];
$addresses ??= [];
$phones ??= [];
$preferredStates ??= [];
$eduTests ??= [];
$workHistory ??= [];
$references ??= [];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{$title}}</title>
    <style>
        {!! file_get_contents(resource_path('css/student-application.css')) !!}
    </style>
</head>

<body>
    <header>
        <!-- Top Bar: Wellspring Logo & Student Info -->
        <table class="header-table">
            <tr>
                <td style="width: 120px;">
                    <img class="logo"
                        src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('img/logo.png'))) }}"
                        alt="Wellspring International Education">
                </td>
                <td class="student-info">
                    <div class="name">
                        {{ collect([$student->firstname, $student->middlename, $student->lastname])->filter()->implode(' ') }}
                    </div>
                    <p>{{ $student->email }}</p>
                    <p>{{ $currentDate }}</p>
                </td>
            </tr>
        </table>
        <hr class="header-divider">
    </header>
    <div>
        <!-- Program Section: College Logo & Program Details -->
        <table class="program-section">
            <tr>
                <td style="width: 120px; text-align: center;">
                    <img class="logo"
                        src="{{ $school->logoUrl }}"
                        alt="School Logo">
                </td>
                <td class="program-info">
                    <h2>
                        {{ $program->name }} {{ $program->degrees ?? '' }}
                    </h2>
                    <p>
                        {{ $programLevel->name }} at <span style="color: #27a9e1;">{{ $school->name }}</span>
                    </p>
                </td>
            </tr>
        </table>
        <!-- Preferred States -->
        @if (count($preferredStates) >= 1)
            <section class="preferred-states">
                <div class="title">Preferred States</div>
                <p>
                    {{ collect($preferredStates)->map(fn($state) => "{$state->name} ({$state->code})")->implode(__(', ')) }}
                </p>
            </section>
        @endif
        <!-- Student Information -->
        <section>
            <div class="title">Student Information</div>
            <table>
                <tr>
                    <th>First Name</th>
                    <td>{{ $student->firstname }}</td>
                </tr>
                @if ($student->middlename)
                    <tr>
                        <th>Middle Name</th>
                        <td>{{ $student->middlename}}</td>
                    </tr>
                @endif
                <tr>
                    <th>Last Name</th>
                    <td>{{ $student->lastname }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $student->email }}</td>
                </tr>
                @if ($student->email2)
                    <tr>
                        <th>Email 2</th>
                        <td>{{ $student->email2 }}</td>
                    </tr>
                @endif
                <tr>
                    <th>Gender</th>
                    <td>{{ $student->gender }}</td>
                </tr>
                <tr>
                    <th>Country</th>
                    <td>{{ $student->country }}</td>
                </tr>
                <tr>
                    <th>Date of Birth</th>
                    <td>{{ $student->dateOfBirth }}</td>
                </tr>
                <tr>
                    <th>City of Birth</th>
                    <td>{{ $student->cityOfBirth }}</td>
                </tr>
                <tr>
                    <th>Country of Birth</th>
                    <td>{{ $student->countryOfBirth }}</td>
                </tr>
            </table>
            <!-- Addresses -->
            @if(count($addresses) >= 1)
                <div class="title">Addresses</div>
                <div class="grid-container">
                    @foreach($addresses as $address)
                        <div class="grid-card">
                            <p><strong>{{ $address->label }}:</strong></p>
                            <p>
                                {{ collect([$address->line1, $address->line2, $address->line3])->filter()->implode(' ') }}
                            </p>
                            <p>
                                {{ collect([$address->city, $address->province, $address->zip])->filter()->implode(', ') }}
                            </p>
                            <p>{{ $address->country ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
            <!-- Phone Numbers -->
            @if (count($phones) >= 1)
                <div class="title">Phone Numbers</div>
                <div class="grid-container">
                    <?php    foreach ($phones as $phone): ?>
                    <div class="grid-card">
                        <p><strong><?= $phone->label; ?>:</strong> <?= $phone->number; ?></p>
                    </div>
                    <?php    endforeach; ?>
                </div>
            @endif
        </section>
        <!-- Passport Information -->
        @if ($passport)
            <section>
                <div class="title">Passport Information</div>
                <table>
                    <tr>
                        <th>Passport Number</th>
                        <td>{{ $passport->number }}</td>
                    </tr>
                    <tr>
                        <th>Given Name</th>
                        <td>{{ $passport->givenName }}</td>
                    </tr>
                    <tr>
                        <th>Family Name</th>
                        <td>{{ $passport->familyName }}</td>
                    </tr>
                    <tr>
                        <th>Issue Date</th>
                        <td>{{ $passport->issueDate }}</td>
                    </tr>
                    <tr>
                        <th>Expire Date</th>
                        <td>{{ $passport->expireDate }}</td>
                    </tr>
                    <tr>
                        <th>Country of Issue</th>
                        <td>{{ $passport->countryName }}</td>
                    </tr>
                </table>
            </section>
        @endif
        <!-- Language Information -->
        <section>
            <div class="title">Language</div>
            <table>
                <tr>
                    <th>Native Language</th>
                    <td>{{ $student->nativeLanguage ?? 'Unknown' }}</td>
                </tr>
                <tr>
                    <th>English Proficient</th>
                    <td>{{ $student->engProficiency ? 'Yes' : 'No' }}</td>
                </tr>
            </table>
            @if ($student->engProficiency)
                <table>
                    <thead>
                        <tr>
                            <th>Test</th>
                            <th>Score</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($engTests as $test)
                            <tr>
                                <td>{{ $test->name }}</td>
                                <td>{{ $test->score }}</td>
                                <td>{{ $test->date }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </section>
        <!-- Other Education Test -->
        @if (count($eduTests) >= 1)
            <section>
                <div class="title">Other Education Tests</div>
                <table>
                    <thead>
                        <tr>
                            <th>Test</th>
                            <th>Score</th>
                            <th>Test Date</th>
                            <th>Valid Until</th>
                            <th>Test Center</th>
                            <th>Report Number</th>
                            <th>Expected Test Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($eduTests as $test)
                            <tr>
                                <td>{{ $test->name ?? '---' }}</td>
                                <td>{{ $test->score ?? '---' }}</td>
                                <td>{{ $test->testDate ?? '---' }}</td>
                                <td>{{ $test->validUntil ?? '---' }}</td>
                                <td>{{ $test->testCenter ?? '---' }}</td>
                                <td>{{ $test->reportNumber ?? '---' }}</td>
                                <td>{{ !$test->testDate ? $test->expectedTestDate : '---' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>
        @endif
        <!-- Education History -->
        @if (count($eduHistory) >= 1)
            <section>
                <div class="title">Education History</div>
                <table>
                    <thead>
                        <tr>
                            <th>Level</th>
                            <th>Status</th>
                            <th>School</th>
                            <th>Program</th>
                            <th>Degree</th>
                            <th>GPA</th>
                            <th>End</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($eduHistory as $history)
                            <tr>
                                <td>{{ $history->levelName ?? '---' }}</td>
                                <td>{{ $history->status ?? '---' }}</td>
                                <td>{{ $history->schoolName ?? '---' }}</td>
                                <td>{{ $history->program ?? '---' }}</td>
                                <td>{{ $history->degree ?? '---' }}</td>
                                <td>{{ $history->gpa ?? '---' }}</td>
                                <td>{{ $history->endDate ?? '---' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>
        @endif
        <!-- Emergency Contact(s) -->
        @if(count($contacts) >= 1)
            <section>
                <div class="title">Emergency Contact Person(s)</div>
                @if(count($contacts) === 1)
                    <table>
                        <tr>
                            <th>Name</th>
                            <td><?= $contacts[0]->firstname; ?> <?= $contacts[0]->lastname; ?></td>
                        </tr>
                        <tr>
                            <th>Relationship</th>
                            <td><?= $contacts[0]->relationship; ?></td>
                        </tr>
                        <tr>
                            <th>Phone</th>
                            <td><?= $contacts[0]->phone; ?></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td><?= $contacts[0]->email; ?></td>
                        </tr>
                        <tr>
                            <th>Address</th>
                            <td><?= $contacts[0]->address; ?></td>
                        </tr>
                    </table>
                @elseif (count($contacts) > 1)
                    <div class="grid-container">
                        @foreach ($contacts as $contact)
                            <div class="grid-card">
                                <p><strong>Name:</strong> <?= $contact->firstname; ?> <?= $contact->lastname; ?></p>
                                <p><strong>Relationship:</strong> <?= $contact->relationship; ?></p>
                                <p><strong>Phone:</strong> <?= $contact->phone; ?></p>
                                <p><strong>Email:</strong> <?= $contact->email; ?></p>
                                <p><strong>Address:</strong> <?= $contact->address; ?></p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif
        <!-- Work History -->
        @if (count($workHistory) >= 1)
            <section>
                <div class="title">Work History</div>
                <table>
                    <thead>
                        <tr>
                            <th>Employer</th>
                            <th>Job Title</th>
                            <th>Start</th>
                            <th>End</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($workHistory as $history)
                            <tr>
                                <td>{{ $history->employer ?? '---' }}</td>
                                <td>{{ $history->jobTitle ?? '---' }}</td>
                                <td>{{ $history->startDate ?? '---' }}</td>
                                <td>{{ $history->endDate ?? '---' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>
        @endif
        <!-- References -->
        @if (count($references) >= 1)
            <section>
                <div class="title">Reference(s)</div>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Relationship</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Language</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($references as $reference)
                            <tr>
                                <td>{{ $reference->firstname . ' ' . $reference->lastname }}</td>
                                <td>{{ $reference->relationship ?? '---' }}</td>
                                <td>{{ $reference->email ?? '---' }}</td>
                                <td>{{ $reference->phone ?? '---' }}</td>
                                <td>{{ $reference->nativeLanguage ?? '---' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>
        @endif
    </div>
    <footer>
        <p>Wellspring International Education &copy; <?= date('Y'); ?></p>
    </footer>
</body>

</html>