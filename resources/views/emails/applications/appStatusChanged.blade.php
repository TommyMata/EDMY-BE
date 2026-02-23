@component('mail::message')

@if (isset($data['student_name']))
<h2 style="margin: 0 0 10px 0;">Student: {{ $data['student_name'] }}</h2>
@endif

<p>{{ $data['message'] }}</p>

@if (isset($data['note']) && $data['note'])
<h2>Note.-</h2>
<hr>
<p>{{ $data['note'] }}</p>
@endif


@component('mail::button', ['url' => $data['url']])
View Application
@endcomponent

Have a nice day,<br>
{{ config('app.name') }}
@endcomponent