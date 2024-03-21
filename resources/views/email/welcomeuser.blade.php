@component('mail::message')
# Welcome, {{$user['fname']}} !!

You are receiving this email because we received a signup request for your this mail account.

Login Credential : 
<br>
Email : {{$user['email']}}<br>
Password : {{$user['password']}}



@component('mail::button', ['url' => config('app.url')])
Click Here
@endcomponent

Thanks,<br>
{{ config('app.signature') }}
@endcomponent
