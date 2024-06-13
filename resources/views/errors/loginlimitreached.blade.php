@extends('errors/layouts.master')

@section('stylesheets')
    <style>
        body {
            //font-family: sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            background: var(--Light-Solid-Color-Extra-White, #FFF);
            margin: 0;
        }

        .container {
            display: flex;
            flex-direction: column;
            align-items: center;
            //padding: 20px;
            //border: 1px solid #ccc;
            //border-radius: 5px;
            //background-color: white;
            gap: 32px;
        }

        img {
            max-width: 50%;
            height: auto;
        }

        .message {
            //text-align: center;
            margin-top: 20px;
            //font-size: 18px;
            color: var(--Light-Typography-Color-Heading-Text, #4B465C);

            text-align: center;
            font-feature-settings: 'clig' off, 'liga' off;
            /* Light/Basic Typography/H3 Heading */
            font-family: "Public Sans";
            font-size: 26px;
            font-style: normal;
            font-weight: 500;
            line-height: 36px;
        }
    </style>
@endsection

@section('body')
    <div class="container">
        <img src="{{ asset('images/errors/loginlimitreached.png') }}" alt="Login Limit Reached Illustration">
        <div class="message">
          {!! __('messages.login_limit_message', ['timeout' => $timeout]) !!}
        </div>
    </div>
@endsection
  
        