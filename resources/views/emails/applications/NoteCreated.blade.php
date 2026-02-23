@component('mail::message')

@if (isset($data['application']))
<h1>{{ __('Application') }} #{{ $data['application']->id }} {{ __('Note Created') }}</h1>
@endif

@if (isset($data['created_by']))
<h3 style="margin: 0px 0px 0px 0px;color:#74787e;">{{ __('Created By:') }} <strong>{{ $data['created_by']->firstname }} {{ $data['created_by']->lastname }}</strong> ({{ $data['created_by']->email }})</h3>
@endif

@if (isset($data['application']))
<h3 style="margin: 0px 0px 20px 0px;color:#74787e;">{{ __('Student:') }} <strong>{{ $data['application']->student->firstname }} {{ $data['application']->student->lastname }}</strong> ({{ $data['application']->student->email }})</h3>
@endif

@if (isset($data['note']))
<p style="margin:0px 0px 5px 0px"><strong>{{ __('Note - ') }} {{ date('F d, Y h:i A', strtotime($data['note']->updated_at)) }}</strong></p>
<div style="background-color:#f5f5f5;color:#74787e;padding:20px">
<p>{{ $data['note']->note }}</p>
</div>
<small>{{ __('Notes only visible to Wellspring users, the agent, student and school won\'t be able to see notes') }}</small>
@endif


@component('mail::button', ['url' => env('CLIENT_URL') . '/dashboard/applications/detail/' . $data['application']->id])
{{ __('View Application') }}
@endcomponent

@component('mail::subcopy')
If you can't click the button above, copy and paste this URL:<br>
<a href="{{ env('CLIENT_URL') . '/dashboard/applications/detail/' . $data['application']->id }}" 
   style="color: #0284c7; font-style: italic; text-decoration: none;">
  {{ env('CLIENT_URL') }}/dashboard/applications/detail/{{ $data['application']->id }}
</a><br><br>
{{ __('Have a nice day') }},<br>
{{ config('app.name') }}
@endcomponent

@endcomponent