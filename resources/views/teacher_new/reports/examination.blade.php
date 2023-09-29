@extends(view_teacher.'/layouts.master')
@section('title', __('adminstaticword.ExaminationPerformance'))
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
      <h5 class="card-header">{{__('adminstaticword.ExaminationPerformance')}}</h5>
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
<div class="card mt-3 mb-3">
  <div class="card-widget-separator-wrapper">
    <div class="card-body card-widget-separator">
      <div class="row gy-4 gy-sm-1 align-items-md-center">
        <div class="col-sm-12 col-lg-6">
          <div class="justify-content-between align-items-start card-widget-1 border-end pb-3 pb-sm-0">
            <div class="row gy-sm-1">
              <div class="col-sm-6 col-lg-3">
                <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
                  <div>
                    <h6 class="mb-2">Total marks</h6>
                    <p class="mb-0 fw-medium">120</p>
                  </div>
                </div>
                <hr class="d-none d-sm-block d-lg-none me-4">
              </div>
              <div class="col-sm-6 col-lg-3">
                <div class="d-flex justify-content-between align-items-start card-widget-2 pb-3 pb-sm-0">
                  <div>
                    <h6 class="mb-2">Total Question</h6>
                    <p class="mb-0 fw-medium">36</p>
                  </div>
                </div>
                <hr class="d-none d-sm-block d-lg-none">
              </div>
              <div class="col-sm-6 col-lg-3">
                <div class="d-flex justify-content-between align-items-start card-widget-2 pb-3 pb-sm-0">
                  <div>
                    <h6 class="mb-2">Duration</h6>
                    <p class="mb-0 fw-medium">60 mins</p>
                  </div>
                </div>
                <hr class="d-none d-sm-block d-lg-none">
              </div>
              <div class="col-sm-6 col-lg-3">
                <div class="d-flex justify-content-between align-items-start">
                  <div>
                    <h6 class="mb-2">Passing Marks</h6>
                    <p class="mb-0 fw-medium">28</p>
                  </div>
                </div>
              </div>
            </div>  
          </div>
          <hr class="d-none d-sm-block d-lg-none me-4">
        </div>
        <div class="col-sm-12 col-lg-6">
          <div class="d-flex align-items-md-center justify-content-between align-items-start card-widget-2 pb-3 pb-sm-0">
            <div>
              <h6 class="mb-2">Question in which students performed least were 03,04,13,20</h6>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="card">
  <div class="card-header header-elements">
    <h5 class="card-title mb-0">Student Correct Response Graph</h5>
  </div>
  <div class="card-body">
    <canvas id="studentResponseChart" class="chartjs" data-height="400"></canvas>
  </div>
</div>
<div class="card mt-3">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead>
        <tr>
          <th>Rank</th>
          <th>Student</th>
          <th>Score</th>
          <th>Correct</th>
          <th>Incorrect</th>
          <th>Accuracy</th>
          <th>Time</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>1st</td>
          <td>
            <div class="d-flex justify-content-start align-items-center user-name"><div class="avatar-wrapper"><div class="avatar me-2"><span class="avatar-initial rounded-circle bg-label-success">GG</span></div></div><div class="d-flex flex-column"><span class="emp_name text-truncate">Glyn Giacoppo</span><small class="emp_post text-truncate text-muted">12345</small></div></div>
          </td>
          <td><div class="d-flex justify-content-start align-items-center">78.5 <sub>/90</sub></div></td>
          <td><div class="d-flex justify-content-start align-items-center">26 <sub>/30</sub></div></td>
          <td><div class="d-flex justify-content-start align-items-center">04 <sub>/30</sub></div></td>
          <td><div class="d-flex justify-content-start align-items-center">78%</div></td>
          <td><div class="d-flex justify-content-start align-items-center">90 min <sub>/90 min</sub></div></td>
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
  var chartData = JSON.parse('{!!$chartData!!}');
  var columns = [0,1,2];
</script>
<script src='{{asset(theme."assets/page/teacher/report_examination.js?v=".time())}}'></script>
@endsection

