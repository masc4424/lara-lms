@extends(view_teacher.'/layouts.master')
@section('title', 'Edit Attendance')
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

@php
  $backUrl = '#';
  if($back_route == 'myclass-completed') {
      $backUrl = route('teacher.myclass.completed.index');
  } elseif($back_route == 'myclass-schedule') {
      $backUrl = route('teacher.myclass.scheduled.index');
  } else {
      $backUrl = route('admin.index');
  }
@endphp

<div class="row">
  <div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
      <div class="d-flex align-items-center gap-2">
        <a href="{{ $backUrl }}" class="text-dark">
          <i class="ti ti-arrow-left"></i>
        </a>
        <h5 class="mb-0">
          {{ $routine_details->title }} [{{ $routine_details->se_name }}] @if($routine_details->group_name)[{{$routine_details->group_name}}] @endif  ({{ \Carbon\Carbon::parse($routine_details->date)->format('d-m-y') }})
        </h5>
      </div>
      <span class="badge bg-label-primary">
        {{ __('adminstaticword.Total') }} {{ __('adminstaticword.Student') }} : {{ $present_count }}/ {{ count($course_student_list) }}
      </span>
    </div>
  </div>
</div>
<form  id="validation-form" class="g-3" method="post">
  @csrf
  <div class="card">                       
    <div class="card-body d-flex align-items-center gap-3 flex-wrap">
      <div class="mb-2 d-flex">
        <label for="sortBy" class="me-2 w-px-100 mt-2">Sort By:</label>
        <select id="sortBy" class="form-select select2">
          <option value="">Default</option>
          <option value="name">Sort By Name</option>
          <option value="id">Sort By ID</option>
        </select>
      </div>
      <div class="d-flex text-center align-items-center gap-2">
        <label class="switch">
          <input type="radio" class="switch-input all-present" name="all_present_absent" value="1">
          <span class="switch-toggle-slider">
            <span class="switch-on"></span>
            <span class="switch-off"></span>
          </span>
          <span class="switch-label">{{ __('adminstaticword.All') }} {{ __('adminstaticword.Present') }}</span>
        </label>
        <label class="switch">
          <input type="radio" class="switch-input all-absent" name="all_present_absent" value="0">
          <span class="switch-toggle-slider">
            <span class="switch-on"></span>
            <span class="switch-off"></span>
          </span>
          <span class="switch-label">{{ __('adminstaticword.All') }} {{ __('adminstaticword.Absent') }}</span>
        </label> 
      </div>
    </div>

    <div class="card-datatable table-responsive">
      <table class="table attendanceTable">
        <thead>
        <tr class="text-nowrap">
          <th style="width:65%">{{ __('adminstaticword.Student') }}</th>
          <th style="text-align: center;">Attendance</th>
        </tr>
        </thead>
        <tbody class="table-border-bottom-0">
        @foreach($course_student_list as $key=>$value)
        <tr>
          <td>
            <div class="d-flex flex-column">
              <span class="emp_name text-truncate">{{$value->full_name}}</span>
              <small class="emp_post text-truncate text-muted">{{ __('adminstaticword.Student') }} {{ __('adminstaticword.ID') }} : {{$value->identification_number}}</small>
            </div>
          </td>
          <td style="text-align: center;">
            <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
              <input type="radio" class="btn-check attendance present" name="attendance[{{$value->user_id}}]" id="attendance1{{$value->user_id}}" value="1" {{$value->attendence_type == 1 ? 'checked' :'' }}>
              <label class="btn btn-outline-primary waves-effect" for="attendance1{{$value->user_id}}">{{ __('adminstaticword.Present') }}</label>


              <input type="radio" class="btn-check attendance absent" name="attendance[{{$value->user_id}}]" id="attendance2{{$value->user_id}}" value="0" {{$value->attendence_type == 0 ? 'checked' :'' }}>
              <label class="btn btn-outline-primary waves-effect" for="attendance2{{$value->user_id}}" >{{ __('adminstaticword.Absent') }}</label>
            </div>
          </td>
        </tr>
        @endforeach
        </tbody>
      </table>
    </div>
  </div>
  <div class="col-12">
    <button type="submit" name="action" value="save" class="btn btn-primary mt-3 waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#pricingModal">
    {{ __('adminstaticword.Save') }}
    </button>
    <button type="reset" class="btn btn-label-primary me-2 mt-3 waves-effect float-end">{{ __('adminstaticword.Clear') }} {{ __('adminstaticword.All') }}</button>
  </div>
</form>

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/teacher/set_attendence.js?v=".time())}}'></script>
@endsection