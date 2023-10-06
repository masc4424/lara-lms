@extends(view_teacher.'/layouts.master')
@section('title', __('adminstaticword.AttendanceSoFar'))
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'Reports & Analytics')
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
      <h5 class="card-header">{{__('adminstaticword.AttendanceSoFar')}}</h5>
    </div>
  </div>
</div>
<form class="row g-2" id="validation-form" method="get" action="{{route('teacher.reports.attendance')}}" enctype="multipart/form-data">
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="term_id" name="term_id" class="form-select select2 filter_data" data-next-id="course_id" data-next-url="{{route('teacher.course_by_term')}}" data-next-value="{{$course_id}}" data-allow-clear="true" data-placeholder="Term">
        <option value="">Term</option>
        @foreach($terms as $term)
        <option value="{{$term->term_id}}" {{($term->term_id==$term_id) ? 'selected' : ''}}>{{$term->term_name}}</option>
        @endforeach
      </select>
    </div>
  </div>
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="course_id" name="course_id" class="form-select select2 filter_data" data-next-id="section_id" data-next-url="{{route('teacher.section_by_course')}}" data-next-value="{{$section_id}}" data-allow-clear="true" data-placeholder="Course">
        <option value="">Course</option>
      </select>
    </div>
  </div>
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="section_id" name="section_id" class="form-select select2" data-allow-clear="true" data-placeholder="Section">
        <option value="">Section</option>
      </select>
    </div>
  </div>
  <div class="col-md-2 mb-3">
    <button class="btn btn-primary waves-effect waves-light" type="submit" id="showReport">
      <i class="ti ti-eye me-1"></i>Show Report
    </button>
  </div>
</form>
@if(!$course_id)
<div class="card mt-3">
  <div class="card-body py-3">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column">
      <div>
        <h6 class="mb-0"> Classes Taken</h6>
        <h6 class="mb-0"> 36</h6>
      </div>
      <div>
        <h6 class="mb-0"> Required Attendance</h6>
        <h6 class="mb-0"> 75%</h6>
      </div>
      <div>
        <h6 class="mb-0"> Student with low attendance</h6>
        <h6 class="mb-0"> 11</h6>
      </div>
    </div>
  </div>
</div>
<div class="card mt-3">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead>
        <tr>
          <th>Student</th>
          <th>Total Classes Attended</th>
          <th>Attendance</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
            <div class="d-flex justify-content-start align-items-center user-name"><div class="avatar-wrapper"><div class="avatar me-2"><span class="avatar-initial rounded-circle bg-label-success">GG</span></div></div><div class="d-flex flex-column"><span class="emp_name text-truncate">Glyn Giacoppo</span><small class="emp_post text-truncate text-muted">12345</small></div></div>
          </td>
          <td><div class="d-flex justify-content-start align-items-center">18 <sub>/35</sub></div></td>
          <td><div class="chart-progress me-3" data-color="success" data-series="80" data-progress_variant="true"></div></td>
        </tr>
        <tr>
          <td>
            <div class="d-flex justify-content-start align-items-center user-name"><div class="avatar-wrapper"><div class="avatar me-2"><span class="avatar-initial rounded-circle bg-label-success">GG</span></div></div><div class="d-flex flex-column"><span class="emp_name text-truncate">Glyn Giacoppo</span><small class="emp_post text-truncate text-muted">12345</small></div></div>
          </td>
          <td><div class="d-flex justify-content-start align-items-center">18 <sub>/35</sub></div></td>
          <td><div class="chart-progress me-3" data-color="warning" data-series="60" data-progress_variant="true"></div></td>
        </tr>
        <tr>
          <td>
            <div class="d-flex justify-content-start align-items-center user-name"><div class="avatar-wrapper"><div class="avatar me-2"><span class="avatar-initial rounded-circle bg-label-success">GG</span></div></div><div class="d-flex flex-column"><span class="emp_name text-truncate">Glyn Giacoppo</span><small class="emp_post text-truncate text-muted">12345</small></div></div>
          </td>
          <td><div class="d-flex justify-content-start align-items-center">18 <sub>/35</sub></div></td>
          <td><div class="chart-progress me-3" data-color="danger" data-series="30" data-progress_variant="true"></div></td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
@else
<div class="card mt-2 text-center">
  <div class="card-body py-5">
    <h5 class="card-title">No Course Activity report lined up!</h5>
    <p class="card-text">Please select a Term, Course & Section to view your exam reports !</p>
  </div>
</div>
@endif
@endsection
@section('scripts')
<script>
  var columns = [0,1,2];
</script>
<script src='{{asset(theme."assets/page/teacher/report_attendance.js?v=".time())}}'></script>
@endsection

