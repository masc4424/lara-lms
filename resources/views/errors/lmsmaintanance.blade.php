@extends('errors/layouts.master')
@section('stylesheets')
    <style type="text/css">
        body {      
          display: flex;
          flex-direction: column;
          align-items: center;
          justify-content: center;
          height: 100vh;
          background: var(--Light-Solid-Color-Extra-White, #FFF);
          margin: 0;   
        }

        .container{
            display: flex;
            flex-direction: column;
            /* justify-content: center; */
            align-items: center;
            gap: 26px;
        }

        .demo {
            /* position: relative; */
            max-width: 50%;
            height: auto;
            /* flex-shrink: 0;
            /* left: 376px; */
            /* top: 70px; */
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
        .message_1_1 {
          display: flex;
          justify-content: center;
        }
        .message_2_2 {
          display: flex;
          justify-content: center;
        }
        .message_2 {
          color: var(--Light-Typography-Color-Heading-Text, #4B465C);
          text-align: center;
          font-feature-settings: 'clig' off, 'liga' off;
          font-family: "Public Sans";
          font-size: 13px;
          font-style: normal;
          font-weight: 500;
          line-height: 17.5px;
        }
        .message_1 {
          color: var(--Light-Typography-Color-Heading-Text, #4B465C);
          text-align: center;
          font-feature-settings: 'clig' off, 'liga' off;
          /* Light/Basic Typography/H3 Heading */
          font-family: "Public Sans";
          font-size: 20px;
          font-style: normal;
          font-weight: 500;
          line-height: 25px;
        }
    </style>

@endsection
@section('body')
    <div class="container">
        <img class="demo" src="{{ asset('images/errors/maintance.png') }}" alt="Internal Server Error">
        <div class="message_1">
          {!! __('messages.maintainance_message_1') !!}
          <span class="message_1_1">{!! __('messages.maintainance_message_1_1') !!}</span>
        </div>
        <div class="message_2 mt-1">
          {!! __('messages.maintainance_message_2') !!}
          <span class="message_2_2">{!! __('messages.maintainance_message_2_2') !!}</span>
        </div>
    </div>
@endsection