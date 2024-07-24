@extends('errors.layouts.master')
@section('title', '500 '.__('messages.404_error_message_1'))

@section('body')
    <div class="d-flex flex-column align-items-center justify-content-center vh-100">
        <img src="{{ asset('images/errors/internal_server_error.png') }}" alt="Internal Server Error" class="img-fluid w-50 mb-4">
        <h4 class="text-center mt-3 mb-0">
        {!! __('messages.internal_server_error_message_1') !!}
        </h4>
        <h4 class="text-center">
            {!! __('messages.internal_server_error_message_2') !!}        
        </h4>
        <a href="{{route('admin.index')}}" class="btn btn-primary mt-3">{!! __('messages.internal_server_error_message_3') !!}</a>
    </div>
@endsection
