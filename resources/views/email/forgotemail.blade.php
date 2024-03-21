@component('mail::message')
# Hello {{$user['fname']}} !!

Your Password Reset Code is <h1>{{ $user['code'] }}</h1>

Use this code in you app and reset your password.
<br>

Thanks,<br>
{{ config('app.signature') }}
@endcomponent
