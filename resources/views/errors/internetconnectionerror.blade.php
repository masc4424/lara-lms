@extends('errors.layouts.master')
@section('stylesheets')
@endsection
@section('body')
  <div class="d-flex flex-column align-items-center justify-content-center vh-100">
    <img src="{{ asset('images/errors/internet_connection.png') }}" alt="Internet Connection Error" class="img-fluid w-50 mb-4">
    <h4 class="text-center mt-3 mb-0">
    {!! __('messages.internet_connection') !!}
    </h4>
    <button type="reset" class="btn btn-info mt-3">Refresh</button>
  </div>
@endsection
