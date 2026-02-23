@component('mail::message')

# Agency Signup

**Agency Name:** {{ $agency->name }}

@if ($agency->country)
**Country:** {{ $agency->country->country_name }}
@endif

**Signup By:** {{ $agent->firstname }} {{ $agent->lastname }} ({{ $agent->email }})

@component('mail::button', ['url' => $url . '/dashboard/agencies/signup-review/' . $agency->id])
Review Agency
@endcomponent

Have a nice day,<br>
{{ config('app.name') }}
@endcomponent