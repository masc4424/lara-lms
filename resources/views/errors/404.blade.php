@extends('errors/layouts.master')
@section('title', '404 '.__('messages.404_error_message_1'))
@section('body')
    <div class="d-flex flex-column align-items-center justify-content-center vh-100">
        <img src="{{ asset('images/errors/obj404error.png') }}" alt="Login Limit Reached Illustration" class="img-fluid w-45 mt-4 ">
        <p class="text-center mt-3 mb-0">
            {!! __('messages.404_error_message_1')!!} <a href="{{route('admin.index')}}">{!! __('messages.404_error_message_2') !!}</a>
        </p>
    </div>
@endsection
  