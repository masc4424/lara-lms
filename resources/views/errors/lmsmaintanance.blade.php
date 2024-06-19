@extends('errors/layouts.master')
 
@section('stylesheets')
   
@endsection
 
@section('body')
    <div class="d-flex flex-column align-items-center justify-content-center vh-100">
        <img src="{{ asset('images/errors/maintance.png') }}" alt="maintainance" class="img-fluid w-50 mb-4">
        <h4 class="text-center mt-2 mb-0">
            {!! __('messages.maintainance_message_1')!!}
        </h4>
        <h4 class="text-center">
          {!! __('messages.maintainance_message_1_1')!!}
        </h4>
        <p class="text-center mt-0 mb-0">
          {!! __('messages.maintainance_message_2')!!}
        </p>
        <p class="text-center">
          {!! __('messages.maintainance_message_2_2')!!}
        </p>
    </div>
@endsection