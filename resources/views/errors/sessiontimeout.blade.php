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
        }

        .demo {
            position: relative;
            width: 291px;
            height: 200px;
            flex-shrink: 0;
            /* left: 376px; */
            top: 70px;
        }

        .text {
            color: var(--Light-Typography-Color-Heading-Text, #4B465C);
            text-align: center;
            font-feature-settings: 'clig' off, 'liga' off;

            /* Light/Basic Typography/H3 Heading */
            font-family: "Public Sans";
            font-size: 26px;
            font-style: normal;
            font-weight: 500;
            line-height: 36px; /* 138.462% */                 
        }
    </style>
@endsection
@section('body')

<div class="container">
    <img class="demo" src="{{ asset('images/errors/session_time_out.png') }}" alt="Internal Server Error">
    <div class="message mt-5">
        {!! __('messages.session_timeout_message') !!}
    </div>
    <button class="btn btn-primary">Login</button>
</div>
@endsection