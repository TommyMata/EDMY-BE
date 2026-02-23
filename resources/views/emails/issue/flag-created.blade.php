<x-mail::message>

{{-- HEADER PANEL --}}
<x-mail::panel class="rounded-t-lg border-l-4 border-sky-500 bg-white p-6">
  <h1 class="text-lg font-semibold text-sky-700 m-0">New Flag Created</h1>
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
| **Category** | {{ $issue->requirement->name }} |
| **Created&nbsp;By** | {{ $issue->openUser->firstname }} {{ $issue->openUser->lastname }} ({{ $issue->openUser->email }}) |
| **Student** | {{ $issue->application->student->firstname }} {{ $issue->application->student->lastname }} ({{ $issue->application->student->email }}) |
| **Created&nbsp;At** | {{ $issue->created_at->format('M j, Y') }} |
</x-mail::table>
</x-mail::panel>

{{-- DESCRIPTION PANEL --}}
<x-mail::panel class="rounded-lg border border-gray-200 bg-white p-6">
  **Description**

  {!! nl2br(e($issue->desc)) !!}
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