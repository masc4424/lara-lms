@extends('errors/layouts.master')
@section('title', '500 '.__('messages.404_error_message_1'))

@section('body')
    <div class="d-flex flex-column align-items-center justify-content-center vh-100">
        <img src="{{ asset('images/errors/maintance.png') }}" alt="maintenance" class="img-fluid w-50 mb-4">
        <h4 class="text-center mt-2 mb-0">
            {!! __('messages.maintainance_message_1') !!}
        </h4>
        <h4 class="text-center">
            @if (date('Y-m-d') == date('Y-m-d', strtotime($maintenanceStart)))
                {!! __('from') !!} {{ date("h:i A", strtotime($maintenanceStart)) }} {!! __('to') !!} {{ date("h:i A", strtotime($maintenanceEnd)) }}
            @else
                {!! __('from') !!} {{ date("d/m/y", strtotime($maintenanceStart)) }} {{ date("h:i A", strtotime($maintenanceStart)) }} {!! __('to') !!} {{ date("d/m/y", strtotime($maintenanceEnd)) }} {{ date("h:i A", strtotime($maintenanceEnd)) }}
            @endif
        </h4>
        <p class="text-center mt-0 mb-0">
            {!! __('messages.maintainance_message_2') !!}
        </p>
        <p class="text-center">
            {!! __('messages.maintainance_message_2_2') !!}
        </p>
    </div>
@endsection
