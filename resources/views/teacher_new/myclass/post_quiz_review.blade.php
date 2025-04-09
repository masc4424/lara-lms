@extends(view_teacher.'/layouts.master')
@section('parent_url', $route_list)
@section('parent_title', $parent_title)
@section('title', $title)
@section('body')
@php
use Carbon\Carbon;
@endphp

@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('success')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif
<div class="container mt-1">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div class="d-flex align-items-center">
      <a href="#" class="me-2 text-dark"><i class="ti ti-arrow-left text-black"></i></a>
      <h4 class="mb-0">Quiz Title A</h4>
    </div>
    <a href="{{route('teacher.routine.view_results')}}" class="btn bg-label-primary">
      <img src="{{ asset('images/default/Group_1.svg') }}" class="img-fluid">
        Student Responses
     </a>
  </div>
  <div class="d-flex align-items-center mb-2">
    <span class="badge bg-label-success me-2">Finished</span>
    <small class="me-2">&bull; 39 Students</small>
    <small class="text-primary">&bull;<b> 2 Sections </b></small>
  </div>

  <div class="card mb-4">
    <div class="card-body">
      <h6>Are you enjoying the course?</h6>
      <div class="">
        <span class="d-flex justify-content-between">
          <span>Yes</span>
          <span class="bg-label-primary p-1">0%</span>
        </span>
       
        <div class="progress mt-2">
          <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
      </div>
      <div class="mt-2">
        <span class="d-flex justify-content-between">
          <span>No</span>
          <span class="bg-label-success p-1">75%</span>
        </span>
       
        <div class="progress mt-2">
          <div class="progress-bar bg-success w-75" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
      </div>
      <div class="mt-2">
        <span class="d-flex justify-content-between">
          <span>Yes</span>
          <span class="bg-label-primary p-1">25%</span>
        </span>
       
        <div class="progress mt-1">
          <div class="progress-bar bg-primary w-25" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="card mb-4">
    <div class="card-body">
      <h6>Are you enjoying the course?</h6>
      <div class="">
        <span class="d-flex justify-content-between">
          <span>Yes</span>
          <span class="bg-label-primary p-1">0%</span>
        </span>
       
        <div class="progress mt-2">
          <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
      </div>
      <div class="mt-2">
        <span class="d-flex justify-content-between">
          <span>No</span>
          <span class="bg-label-success p-1">75%</span>
        </span>
       
        <div class="progress mt-2">
          <div class="progress-bar bg-success w-75" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
      </div>
      <div class="mt-2">
        <span class="d-flex justify-content-between">
          <span>Yes</span>
          <span class="bg-label-primary p-1">25%</span>
        </span>
       
        <div class="progress mt-1">
          <div class="progress-bar bg-primary w-25" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="card mb-4">
    <div class="card-body">
      <h6>Are you enjoying the course?</h6>
      <div class="">
        <span class="d-flex justify-content-between">
          <span>Yes</span>
          <span class="bg-label-primary p-1">0%</span>
        </span>
       
        <div class="progress mt-2">
          <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
      </div>
      <div class="mt-2">
        <span class="d-flex justify-content-between">
          <span>No</span>
          <span class="bg-label-success p-1">75%</span>
        </span>
       
        <div class="progress mt-2">
          <div class="progress-bar bg-success w-75" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
      </div>
      <div class="mt-2">
        <span class="d-flex justify-content-between">
          <span>Yes</span>
          <span class="bg-label-primary p-1">25%</span>
        </span>
       
        <div class="progress mt-1">
          <div class="progress-bar bg-primary w-25" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
      </div>
    </div>
  </div>
</div>



@endsection

@section('scripts')
@endsection
