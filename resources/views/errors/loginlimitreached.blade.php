@extends('errors/layouts.master')

@section('stylesheets')
    
@endsection

@section('body')
    <div class="d-flex flex-column align-items-center justify-content-center vh-100">
        <img src="{{ asset('images/errors/loginlimitreached.png') }}" alt="Login Limit Reached Illustration" class="img-fluid w-50 mb-4">
        <h4 class="text-center mt-3 mb-0">
            {!! __('messages.login_limit_message1')!!}
        </h4>
        <h4 class="text-center">
            {!! __('messages.login_limit_message2', ['timeout' => $timeout])!!}
        </h4>
    </div>
@endsection
  
        