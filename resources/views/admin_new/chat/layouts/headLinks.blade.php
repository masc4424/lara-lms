<title>{{ config('chatify.name') }}</title>

{{-- Meta tags --}}
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="id" content="{{ $id }}">
<meta name="messenger-color" content="{{ $messengerColor }}">
<meta name="messenger-theme" content="{{ $dark_mode }}">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="url" content="{{ url('').'/'.config('chatify.routes.prefix') }}" data-user="{{ Auth::user()->id }}">

{{-- scripts --}}
<script
  src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('js/chatify/font.awesome.min.js') }}"></script>
<script src="{{ asset('js/chatify/autosize.js') }}"></script>
<script src="{{ asset('js/app.js') }}"></script>
<script src='https://unpkg.com/nprogress@0.2.0/nprogress.js'></script>

{{-- styles --}}
<link rel='stylesheet' href='https://unpkg.com/nprogress@0.2.0/nprogress.css'/>
<link href="{{asset(theme.'assets/chatify/style.css') }}" rel="stylesheet" />
<link href="{{ asset(theme.'assets/chatify/'.$dark_mode.'.mode.css') }}" rel="stylesheet" />
{{--<link href="{{ asset('css/app.css') }}" rel="stylesheet" />!--}}

{{-- Setting messenger primary color to css --}}
<style>
    :root {
        --primary-color: {{ $messengerColor }};
    }
    .avatar-initial {
    text-transform: uppercase;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #c9c8ce;
    width: 45px;
    height: 45px;
    border-radius: 0% !important;
}
.rounded-circle {
    border-radius: 50% !important;
}
.messenger-list-item tr > td:first-child {
    padding-right: 0;
    width: 55px;
}
.bg-label-success {
    background-color: #dff7e9 !important;
    color: #28c76f !important;
    font-size: 15px !important;
}
.header-avatar .avatar-initial {
    text-transform: uppercase;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #c9c8ce;
    width: 31px;
    height: 31px;
    border-radius: 0% !important;
}
.messenger-infoView .avatar-initial {
    text-transform: uppercase;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #c9c8ce;
    width: 99px;
    height: 99px;
    border-radius: 0% !important;
    font-size: 44px !important;
}
</style>
