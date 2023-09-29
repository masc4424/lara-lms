@extends(view_teacher.'/layouts.master')
@section('title', __('adminstaticword.CourseProgress'))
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
      <h5 class="card-header">{{__('adminstaticword.Student')}} {{__('adminstaticword.CourseProgress')}}</h5>
    </div>
  </div>
</div>
<form class="row g-2" id="validation-form" method="get" action="{{route('student.reports.exam_leaderboard')}}" enctype="multipart/form-data">
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-next-id="course_id" data-next-url="{{route('student.course_by_programterm')}}" data-next-value="{{$course_id}}" data-allow-clear="true" data-placeholder="Term">
        <option value="">Term</option>
        @foreach($terms as $term)
        <option value="{{$term->term_id}}" {{($term->term_id==$term_id) ? 'selected' : ''}}>{{$term->term_name}}</option>
        @endforeach
      </select>
    </div>
  </div>
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="course_id" name="course_id" class="form-select select2" data-allow-clear="true" data-placeholder="Course">
        <option value="">Course</option>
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
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead>
        <tr>
          <th>Student</th>
          <th>Exam 1</th>
          <th>Exam 2</th>
          <th>Exam 3</th>
          <th>Quiz 1</th>
          <th>Assignment 1</th>
          <th>Assignment 2</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
            <div class="d-flex justify-content-start align-items-center user-name"><div class="avatar-wrapper"><div class="avatar me-2"><span class="avatar-initial rounded-circle bg-label-success">GG</span></div></div><div class="d-flex flex-column"><span class="emp_name text-truncate">Glyn Giacoppo</span><small class="emp_post text-truncate text-muted">12345</small></div></div>
          </td>
          <td><div class="d-flex justify-content-start align-items-center">44%</div></td>
          <td><div class="d-flex justify-content-start align-items-center">55%</div></td>
          <td><div class="d-flex justify-content-start align-items-center">66%</div></td>
          <td><div class="d-flex justify-content-start align-items-center">88%</div></td>
          <td><div class="d-flex justify-content-start align-items-center">44%</div></td>
          <td><div class="d-flex justify-content-start align-items-center">55%</div></td>
        </tr>
        <tr>
          <td>
            <div class="d-flex justify-content-start align-items-center user-name"><div class="avatar-wrapper"><div class="avatar me-2"><span class="avatar-initial rounded-circle bg-label-success">GG</span></div></div><div class="d-flex flex-column"><span class="emp_name text-truncate">Glyn Giacoppo</span><small class="emp_post text-truncate text-muted">12345</small></div></div>
          </td>
          <td><div class="d-flex justify-content-start align-items-center">44%</div></td>
          <td><div class="d-flex justify-content-start align-items-center">55%</div></td>
          <td><div class="d-flex justify-content-start align-items-center">66%</div></td>
          <td><div class="d-flex justify-content-start align-items-center">88%</div></td>
          <td><div class="d-flex justify-content-start align-items-center">55%</div></td>
          <td><div class="d-flex justify-content-start align-items-center">66%</div></td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
@else
<div class="card mt-2 text-center">
  <div class="card-body py-5">
    <h5 class="card-title">No Course Progress report lined up!</h5>
    <p class="card-text">Please select a Term & Course to view your exam reports !</p>
  </div>
</div>
@endif
@endsection
@section('scripts')
<script>
  var columns = [0,1,2,3,4,5,6];
</script>
<script src='{{asset(theme."assets/page/teacher/report_course_progress.js?v=".time())}}'></script>
@endsection

