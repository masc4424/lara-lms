@extends('errors.layouts.master')
@section('stylesheets')
    <style type="text/css">
        body {
            background: var(--Light-Solid-Color-Extra-White, #FFF);
        }

        .container {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            text-align: center;
            gap: 32px;
        }

        .demo {
            width: 515px;
            height: 329px;
            flex-shrink: 0;
        }

        .message {
            color: var(--Light-Typography-Color-Heading-Text, #4B465C);
            font-family: "Public Sans";
            font-size: 26px;
            font-style: normal;
            font-weight: 500;
            line-height: 36px; /* 138.462% */
        }

        .btn {
            margin-top: 20px;
        }
    </style>
@endsection

@section('body')
    <div class="container">
        <img class="demo" src="{{ asset('images/errors/internal_server_error.png') }}" alt="Internal Server Error">
        <div class="message">
            {!! __('messages.internal_server_error_message') !!}
        </div>
    </div>
@endsection
