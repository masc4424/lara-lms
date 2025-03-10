@extends(view_admin.'/layouts.master')
@section('title', 'Teacher Activity')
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
      <h5 class="card-header">Teacher Activity</h5>
    </div>
  </div>
</div>

<form class="row g-2" id="validation-form" method="get" action="#" enctype="multipart/form-data">
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="term_id" name="term_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select Term">
        <option value="">Term</option>
        <option value="1">Term 1</option>
        <option value="2">Term 2</option>
      </select>
    </div>
  </div>
  <div class="col-md-2 mb-2">
    <div class="form-group">
      <select id="teacher_id" name="teacher_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select Teacher">
        <option value="">Teacher</option>
        <option value="101">John Doe</option>
        <option value="102">Jane Smith</option>
      </select>
    </div>
  </div>
  <div class="col-md-2 mb-2">
    <button class="btn btn-primary waves-effect waves-light" type="submit" id="showReport">
      <i class="ti ti-eye me-1"></i> Show Report
    </button>
  </div>
</form>

<div class="nav-align-top nav-tabs-shadow mb-4">
  <ul class="nav nav-tabs" role="tablist">
    <li class="nav-item">
      <button
        type="button"
        class="nav-link active"
        role="tab"
        data-bs-toggle="tab"
        data-bs-target="#navs-top-course"
        aria-controls="navs-top-course"
        aria-selected="true">
        Course Progress
      </button>
    </li>
    <li class="nav-item">
     <a
        href="{{route('reports.teacher_activity_attandance')}}{{$qparam}}"
        class="nav-link"
        role="tab"
        data-bs-target="#navs-top-home"
        aria-controls="navs-top-home"
        aria-selected="true">
        Attendance
      </a>
    </li>
    <li>
      <a
          href="{{route('reports.teacher_activity_course_performance')}}{{$qparam}}"
          class="nav-link"
          role="tab"
          aria-controls="navs-top-profile"
          aria-selected="false">
          Course Performance
        </a>
    </li> 
  </ul>
  <div class="tab-content">
  <div class="tab-pane fade show active" id="navs-top-course" role="tabpanel">
    <div class="card-datatable table-responsive">
      <table class="datatables-basic table">
        <thead>
          <tr>
            <th>Course</th>
            <th>Lesson Plans</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>
              <div class="d-flex flex-column">
                <span class="emp_name text-truncate">Media and Communication</span>
                <small class="emp_post text-truncate text-muted">23423</small>
              </div>
            </td>
            <td>8</td>
            <td>
              <a href="{{ route('reports.teacher_activity_lession_plan') }}" class="btn btn-primary" data-bs-toggle="tooltip" data-bs-placement="top" title="Not added yet">
                <small>Details</small>
              </a>
            </td>
          </tr>
          <tr>
            <td>
              <div class="d-flex flex-column">
                <span class="emp_name text-truncate">Media and Communication</span>
                <small class="emp_post text-truncate text-muted">23423</small>
              </div>
            </td>
            <td>0</td>
            <td>
              <a href="{{ route('reports.teacher_activity_lession_plan') }}" class="btn btn-primary" data-bs-toggle="tooltip" data-bs-placement="top" title="Not added yet">
                <small>Details</small>
              </a>
            </td>
          </tr>
          <tr>
            <td>
              <div class="d-flex flex-column">
                <span class="emp_name text-truncate">Media and Communication</span>
                <small class="emp_post text-truncate text-muted">23423</small>
              </div>
            </td>
            <td>23</td>
            <td>
              <a href="{{ route('reports.teacher_activity_lession_plan') }}" class="btn btn-primary" data-bs-toggle="tooltip" data-bs-placement="top" title="Not added yet">
                <small>Details</small>
              </a>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
</div>
@endsection
@section('scripts')
<script>
  var columns = [0,1,2,3];
</script>
<script src='{{asset(theme."assets/page/report_teacher_activity.js?v=".time())}}'></script>
@endsection

