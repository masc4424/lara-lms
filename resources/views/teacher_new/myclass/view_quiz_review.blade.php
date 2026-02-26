@extends(view_teacher.'/layouts.master')
@section('parent_url', $route_list)
@section('parent_title', $parent_title)
@section('title', $title)
@section('body')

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
<div>
  <div class="container mt-1">
    <div class="d-flex align-items-center justify-content-between mb-3">
      <div class="d-flex align-items-center">
        <a href="{{route('teacher.myclass.lessonplan_live', ['routine_id' => $routine_id])}}" class="me-2 text-dark"><i class="fas fa-arrow-left"></i></a>
        <h4 class="mb-0">Quiz Title A</h4>
      </div>
      <a href="{{route('teacher.quiz_response', ['routine_id' => $routine_id])}}" class="btn btn-label-primary btn-sm">
        <img src="{{ asset('images/default/Group_1.svg') }}" class="img-fluid">
          Student Responses
      </a>
    </div>
    <div class="d-flex justify-content-between mt-0">
      <h6><span class="btn btn-sm btn-label-success">Finished</span> &bull; Offline &bull; <span class="text-primary">2 Sections</span></h6>
    </div>

    <div class="card mb-4">
      <div class="card-body">
        <h6>Are you enjoying the course?</h6>
        <div class="">
          <span class="d-flex justify-content-between">
            <span>Yes</span>
            <span class="badge bg-label-primary p-2">0%</span>
          </span>
        
          <div class="progress mt-2">
            <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
        </div>
        <div class="mt-2">
          <span class="d-flex justify-content-between">
            <span>No</span>
            <span class="badge bg-label-success p-2">75%</span>
          </span>
        
          <div class="progress mt-2">
            <div class="progress-bar bg-primary w-75" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
        </div>
        <div class="mt-2">
          <span class="d-flex justify-content-between">
            <span>Yes</span>
            <span class="badge bg-label-primary p-2">25%</span>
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
            <span class="badge bg-label-primary p-2">0%</span>
          </span>
        
          <div class="progress mt-2">
            <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
        </div>
        <div class="mt-2">
          <span class="d-flex justify-content-between">
            <span>No</span>
            <span class="badge bg-label-success p-2">75%</span>
          </span>
        
          <div class="progress mt-2">
            <div class="progress-bar bg-primary w-75" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
        </div>
        <div class="mt-2">
          <span class="d-flex justify-content-between">
            <span>Yes</span>
            <span class="badge bg-label-primary p-2">25%</span>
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
