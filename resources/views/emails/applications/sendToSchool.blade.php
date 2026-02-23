

@component('mail::message')

<p>{{ $data['message'] }}</p>



@if (($data['note']))
<p>{{ $data['note'] }}<p>
@endif

Have a nice day,<br>

@endcomponent