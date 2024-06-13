@extends('errors.layouts.master')

@section('stylesheets')
@endsection

@section('body')

    <div class="d-flex flex-column align-items-center justify-content-center vh-100">
        <img src="{{ asset('images/errors/session_time_out.png') }}" alt="Session Time Out" class="img-fluid w-25 mb-4">
        <h4 class="text-center mt-3 mb-0">
        {!! __('messages.session_timeout_message_1') !!}
        </h4>
        <h4 class="text-center">
            {!! __('messages.session_timeout_message_2') !!}        
        </h4>
        <a href="{{ route('login') }}" class="btn btn-primary mt-3">Login</a>
    </div>
@endsection
