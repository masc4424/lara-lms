@extends(view_teacher.'/layouts.master')
@section('title', 'Mark Attendance')
@section('stylesheets')
<style>
.btn-check:checked + .btn-outline-primary, .btn-check:active + .btn-outline-primary, .btn-outline-primary:active, .btn-outline-primary.active, .btn-outline-primary.dropdown-toggle.show {
  color: #ffffff !important;
  background-color: #7367f0 !important;
  border-color: #7367f0 !important;
}
</style>
@endsection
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

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">Mathematices (Today)</h5>
      <h7 class="m-0 badge bg-label-primary"><a href=" javascript:void(0)">Total Student : 10</a></h7>
    </div>
  </div>
</div>
<form id="validation-form" class="g-3" method="post">
  @csrf
  <div class="card">                       
    <div class="card-body">
      <div class="text-center">
        <label class="switch">
          <input type="radio" class="switch-input all-present" name="all_present_absent" value="1">
          <span class="switch-toggle-slider">
            <span class="switch-on"></span>
            <span class="switch-off"></span>
          </span>
          <span class="switch-label">All Present</span>
        </label>
        <label class="switch">
          <input type="radio" class="switch-input all-absent" name="all_present_absent" value="0">
          <span class="switch-toggle-slider">
            <span class="switch-on"></span>
            <span class="switch-off"></span>
          </span>
          <span class="switch-label">All Absent</span>
        </label> 
      </div>
    </div>

    <div class="card-datatable table-responsive">
      <table class="table">
        <thead>
        <tr class="text-nowrap">
          <th style="width:65%">Student</th>
          <th style="text-align: center;">Attendence</th>
        </tr>
        </thead>
        <tbody class="table-border-bottom-0">
        @for($i=0; $i<10; $i++)
        <tr>
          <td>
            <div class="d-flex flex-column">
              <span class="emp_name text-truncate">Satyajit Jana</span>
              <small class="emp_post text-truncate text-muted">Student ID : 100{{$i}}</small>
            </div>
          </td>
          <td style="text-align: center;">
            <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
              <input type="radio" class="btn-check attendance present" name="attendance[{{$i}}]" id="attendance1{{$i}}" value="1">
              <label class="btn btn-outline-primary waves-effect" for="attendance1{{$i}}">Present</label>
              <input type="radio" class="btn-check attendance absent" name="attendance[{{$i}}]" id="attendance2{{$i}}" value="0">
              <label class="btn btn-outline-primary waves-effect" for="attendance2{{$i}}">Absent</label>
            </div>
          </td>
        </tr>
        @endfor
        </tbody>
      </table>
    </div>
  </div>
  <div class="col-12">
    <button class="btn btn-primary mt-3 waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#pricingModal">
      Save
    </button>
    <button class="btn btn-label-primary me-2 mt-3 waves-effect float-end">Clear All</button>
  </div>
</form>

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/teacher/set_attendence.js?v=".time())}}'></script>
@endsection