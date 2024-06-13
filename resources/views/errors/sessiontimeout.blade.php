@extends('errors/layouts.master')
@section('stylesheets')
    <style type="text/css">
        body {      
            background: var(--Light-Solid-Color-Extra-White, #FFF);    
        }

        .container{
            display: flex;
            flex-direction: column;
            /* justify-content: center; */
            align-items: center;
            gap: 32px;
            height: 65vh; /* Ensures the container takes the full height of the viewport */
        }

        .demo {
            position: relative;
            width: 291px;
            height: 200px;
            flex-shrink: 0;
            top: 70px;
        }

        .message {
            color: var(--Light-Typography-Color-Heading-Text, #4B465C);
            text-align: center;
            font-feature-settings: 'clig' off, 'liga' off;

            /* Light/Basic Typography/H3 Heading */
            font-family: "Public Sans";
            font-size: 26px;
            font-style: normal;
            font-weight: 500;
            line-height: 36px; /* 138.462% */ 
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%; /* Ensures the text takes the full height of its container */
        }
    </style>
@endsection
@section('body')

<div class="container">
    <img class="demo" src="{{ asset('images/errors/session_time_out.png') }}" alt="Internal Server Error">
    <div class="message mt-5">
        {!! __('messages.session_timeout_message') !!}
    </div>
    <button class="btn btn-primary" style="padding-bottom: 23px;">Login</button>
</div>
@endsection