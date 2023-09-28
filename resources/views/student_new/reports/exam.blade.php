@extends(view_student.'/layouts.master')
@section('title', __('adminstaticword.My').' '.__('adminstaticword.ExaminationPerformance'))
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
      <h5 class="card-header">{{__('adminstaticword.My')}} {{__('adminstaticword.ExaminationPerformance')}}</h5>
    </div>
  </div>
</div>

<form class="row g-2" id="validation-form" method="get" action="{{route('student.reports.exam')}}" enctype="multipart/form-data">
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-next-id="course_id" data-next-url="{{route('student.course_by_programterm')}}" data-next-value="{{$course_id}}" data-allow-clear="true" data-placeholder="Programme">
        <option value="">Programme</option>
        @foreach($programs as $program)
        <option value="{{$program->program_id}}" {{($program->program_id==$program_id) ? 'selected' : ''}}>{{$program->name}}</option>
        @endforeach
      </select>
    </div>
  </div>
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
      <select id="course_id" name="course_id" class="form-select select2 filter_data" data-next-id="exam_id" data-next-url="{{route('student.exam_by_course')}}" data-next-value="{{$exam_id}}" data-allow-clear="true" data-placeholder="Course">
        <option value="">Course</option>
      </select>
    </div>
  </div>
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="exam_id" name="exam_id" class="form-select select2" data-allow-clear="true" data-placeholder="Exam">
        <option value="">Exam</option>
      </select>
    </div>
  </div>
  <div class="col-md-2 mb-3">
    <button class="btn btn-primary waves-effect waves-light" type="submit" id="showReport">
      <i class="ti ti-eye me-1"></i>Show Report
    </button>
  </div>
</form>
@if($exam_id)
<div class="card text-center">
  <div class="card-body">
    <h4 class="card-title mb-0">Half Yearly Exam 2023</h4>
    <div class="nav-align-top mb-4">
      <ul class="nav nav-tabs" role="tablist">
        <li class="nav-item" role="presentation">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-top-home" aria-controls="navs-top-home" aria-selected="true">
            Exam Summary
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-top-profile" aria-controls="navs-top-profile" aria-selected="false" tabindex="-1">
            Ranks
          </button>
        </li>
      </ul>
      <div class="tab-content px-0">
        <div class="tab-pane fade show active" id="navs-top-home" role="tabpanel">
          <div class="row">
            <div class="col-12">
              <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
                <div class="d-flex justify-content-between align-items-start">
                  <div class="me-4">
                    <h5 class="mb-0"> My Result <span class="badge bg-label-success ms-1">Pass</span> </h5>
                  </div>
                  <div class="me-4">
                    <h5 class="mb-0"> My Rank <span class="badge bg-label-primary ms-1">23<sub>/60</sub></span> </h5>
                  </div>
                  <div class="me-4">
                    <h5 class="mb-0"> My Score <span class="badge bg-label-primary ms-1">65<sub>/100</sub></span> </h5>
                  </div>
                  <div>
                    <h5 class="mb-0"> Highest Score <span class="badge bg-label-primary ms-1">98<sub>/100</sub></span> </h5>
                  </div>
                </div>
                <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('academic_structure.group.create')}}" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.AcademicStructure') }}">
                  <i class="ti ti-download me-1"></i>Download Report
                </a>
              </div>
            </div>
          </div>
          <div class="table-responsive text-nowrap border mb-3">
            <table class="table">
              <thead>
                <tr>
                  <th class="border-bottom">Passing Marks</th>
                  <th class="border-bottom">Attempted</th>
                  <th class="border-bottom">Correct</th>
                  <th class="border-bottom">Incorrect</th>
                  <th class="border-bottom">Not Attempted</th>
                  <th class="border-bottom">Time Taken</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="py-3">36</td>
                  <td class="py-3">30<sub>/30</sub></td>
                  <td class="py-3">26<sub>/30</sub></td>
                  <td class="py-3">04<sub>/30</sub></td>
                  <td class="py-3">00<sub>/30</sub></td>
                  <td class="py-3">90 min<sub>/90 min</sub></td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="row">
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

              <div class="card mt-2">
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
        <div class="tab-pane fade" id="navs-top-profile" role="tabpanel">
          <div class="row">
            <div class="col-12">
              <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
                <div class="d-flex justify-content-between align-items-start">
                  <div class="me-4">
                    <h5 class="mb-0"> My Result <span class="badge bg-label-success ms-1">Pass</span> </h5>
                  </div>
                  <div class="me-4">
                    <h5 class="mb-0"> My Rank <span class="badge bg-label-primary ms-1">5th</span> </h5>
                  </div>
                  <div class="me-4">
                    <h5 class="mb-0"> My Score <span class="badge bg-label-primary ms-1">65<sub>/100</sub></span> </h5>
                  </div>
                  <div>
                    <h5 class="mb-0"> Highest Score <span class="badge bg-label-primary ms-1">98<sub>/100</sub></span> </h5>
                  </div>
                </div>
                <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('academic_structure.group.create')}}" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.AcademicStructure') }}">
                  <i class="ti ti-download me-1"></i>Download Report
                </a>
              </div>
            </div>
          </div>
          <div class="card-datatable table-responsive border">
            <table class="datatables table">
              <thead>
                <tr>
                  <th>Rank</th>
                  <th>Student</th>
                  <th>Score</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td><div class="d-flex justify-content-start align-items-center user-name">1st</div></td>
                  <td>
                    <div class="d-flex justify-content-start align-items-center user-name">
                      <div class="avatar-wrapper">
                        <div class="avatar me-2"><img src='{{asset(theme."assets/img/avatars/2.png")}}' alt="Avatar" class="rounded-circle"></div>
                      </div>
                      <div class="d-flex flex-column">
                        <span class="emp_name text-truncate">Student 1</span>
                      </div>
                    </div>
                  </td>
                  <td><div class="d-flex justify-content-start align-items-center user-name">98</div></td>
                </tr>
                <tr>
                  <td><div class="d-flex justify-content-start align-items-center user-name">2nd</div></td>
                  <td>
                    <div class="d-flex justify-content-start align-items-center user-name">
                      <div class="avatar-wrapper">
                        <div class="avatar me-2"><img src='{{asset(theme."assets/img/avatars/3.png")}}' alt="Avatar" class="rounded-circle"></div>
                      </div>
                      <div class="d-flex flex-column">
                        <span class="emp_name text-truncate">Student 2</span>
                      </div>
                    </div>
                  </td>
                  <td><div class="d-flex justify-content-start align-items-center user-name">90</div></td>
                </tr>
                <tr>
                  <td><div class="d-flex justify-content-start align-items-center user-name">3rd</div></td>
                  <td>
                    <div class="d-flex justify-content-start align-items-center user-name">
                      <div class="avatar-wrapper">
                        <div class="avatar me-2"><img src='{{asset(theme."assets/img/avatars/4.png")}}' alt="Avatar" class="rounded-circle"></div>
                      </div>
                      <div class="d-flex flex-column">
                        <span class="emp_name text-truncate">Student 3</span>
                      </div>
                    </div>
                  </td>
                  <td><div class="d-flex justify-content-start align-items-center user-name">88</div></td>
                </tr>
              </tbody>
            </table>
          </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@else
<div class="card mt-2 text-center">
  <div class="card-body py-5">
    <h5 class="card-title">No exam report lined up!</h5>
    <p class="card-text">Please select a Programme, Term, Course & Exam to view your exam reports !</p>
  </div>
</div>
@endif
@endsection

@section('scripts')
<script>
  var chartData = JSON.parse('{!!$chartData!!}');
  var columns = [0,1];
</script>
<script src='{{asset(theme."assets/page/student/report_exam.js?v=".time())}}'></script>
@endsection

