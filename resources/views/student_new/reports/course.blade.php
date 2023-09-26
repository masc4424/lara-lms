@extends(view_student.'/layouts.master')
@section('title', __('adminstaticword.MyCoursePerformance'))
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
      <h5 class="card-header">{{__('adminstaticword.MyCoursePerformance')}}</h5>
    </div>
  </div>
</div>
@if(count($courses)>=0)
<div class="row g-2">
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="course" name="course" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Course">
        @foreach($courses as $course)
        <option value="{{$course->id}}" {{$course->id==$course_id ? 'selected' : ''}}>{{$course->title}}</option>
        @endforeach
      </select>
    </div>
  </div>
  <div class="col-md-2 mb-3">
    <button class="btn btn-primary waves-effect waves-light" type="button" id="showReport" data-action="{{route('student.reports.course')}}">
      <i class="ti ti-eye me-1"></i>Show Report
    </button>
  </div>
  <div class="col-md-3 offset-md-5 mb-3">
    <div class="form-group float-end">
      <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('academic_structure.group.create')}}" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.AcademicStructure') }}">
        <i class="ti ti-download me-1"></i>Download Report
      </a>
    </div>
  </div>
</div>
<div class="card text-center">
  <div class="card-body">
    <div class="card mb-3">
      <div class="card-body pt-2">
        <canvas id="lineAreaChart" class="chartjs" data-height="450"></canvas>
      </div>
    </div>
    <div class="row g-3">
      <div class="col-md-6 col-sm-12">
        <div class="card">
          <div class="card-header d-flex align-items-center justify-content-between">
            <div>
              <h5 class="card-title mb-0">My Response Analysis</h5>
            </div>
          </div>
          <div class="card-body">
            <div id="analysisChart"></div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-sm-12">
        <div class="card">
          <div class="card-header d-flex align-items-center justify-content-between">
            <div>
              <h5 class="card-title mb-0">Accuracy</h5>
            </div>
          </div>
          <div class="card-body">
            <div id="accuracyChart"></div>
          </div>
        </div>

        <div class="card mt-3">
          <div class="card-header d-flex align-items-center justify-content-between">
            <div>
              <h5 class="card-title mb-0">percentile</h5>
            </div>
          </div>
          <div class="card-body">
            <div id="percentileChart"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="card mt-3">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead>
        <tr>
          <th>Course (Exams, Quizzes & Assignments)</th>
          <th>Score</th>  
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Exam 1</td>
          <td>56%</td>
        </tr> 
        <tr>
          <td>Exam 2</td>
          <td>57%</td>
        </tr>
        <tr>
          <td>Exam 3</td>
          <td>58%</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
@else
<div class="card mt-2 text-center">
  <div class="card-body py-5">
    <h5 class="card-title">No courses lined up!</h5>
    <p class="card-text">Report will be visible when you will assign to atleast one course</p>
  </div>
</div>
@endif
@endsection
@if(count($courses)>=0)
@section('scripts')
<script>
  var chartData = JSON.parse('{!!$chartData!!}');
  var columns = [0,1];
</script>
<script src='{{asset(theme."assets/page/student/report_course.js?v=".time())}}'></script>
@endsection
@endif

