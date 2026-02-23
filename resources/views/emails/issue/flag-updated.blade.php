<x-mail::message>

  {{-- HEADER PANEL --}}
  <x-mail::panel class="rounded-t-lg border-l-4 border-sky-500 bg-white p-6">
    <h1 class="text-lg font-semibold text-sky-700 m-0">Flag Updated</h1>
    <p class="text-gray-600 m-0">
      <a href="{{ env('CLIENT_URL') }}/dashboard/applications/detail/{{ $issue->application->id }}" 
         style="color: #0284c7; text-decoration: none; font-weight: 500;">
        Application #{{ $issue->application->id }} →
      </a> • Flag #{{ $issue->id }}
    </p>
  </x-mail::panel>

  {{-- DETAILS PANEL --}}
  <x-mail::panel class="rounded-b-lg border border-gray-200 bg-white p-6">
<x-mail::table>
|  |  |
| --- | --- |
| **Category**      | {{ $issue->requirement->name }}                                                                      |
| **Created By**    | {{ $issue->openUser->firstname }} {{ $issue->openUser->lastname }} ({{ $issue->openUser->email }}) |
| **Updated By**    | {{ $updatedBy->firstname }} {{ $updatedBy->lastname }} ({{ $updatedBy->email }})                    |
| **Student**       | {{ $issue->application->student->firstname }} {{ $issue->application->student->lastname }} ({{ $issue->application->student->email }}) |
| **Created At**    | {{ $issue->created_at->format('M j, Y') }}                                                           |
| **Updated At**    | {{ $issue->updated_at->format('M j, Y') }}                                                           |
</x-mail::table>
  </x-mail::panel>

  {{-- PREVIOUS DESCRIPTION --}}
  <x-mail::panel class="border border-gray-200 bg-white p-6">
    <strong class="block mb-2 text-sky-700">Previous Description</strong>
    <p class="text-gray-700 leading-relaxed">
      {!! nl2br(e($previousDescription)) !!}
    </p>
  </x-mail::panel>

  {{-- UPDATED DESCRIPTION --}}
  <x-mail::panel class="rounded-b-lg border border-gray-200 bg-white p-6">
    <strong class="block mb-2 text-orange-600">Updated Description</strong>
    <p class="text-gray-700 leading-relaxed">
      {!! nl2br(e($issue->desc)) !!}
    </p>
  </x-mail::panel>

  <x-mail::subcopy>
    If you can't click the link above, copy and paste this URL:<br>
    <a href="{{ env('CLIENT_URL') }}/dashboard/applications/detail/{{ $issue->application->id }}" 
       style="color: #0284c7; font-style: italic; text-decoration: none;">
      {{ env('CLIENT_URL') }}/dashboard/applications/detail/{{ $issue->application->id }}
    </a><br><br>
    Thanks,<br>
    {{ config('app.name') }}
  </x-mail::subcopy>

</x-mail::message>
