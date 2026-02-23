@component('mail::message')
# Your Application Has Been Approved

@component('mail::button', ['url' => $data['url']])
Login
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent