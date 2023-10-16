@extends(view_admin.'/layouts.master')
@section('title', $title)
@section('parent_url', route('reports.examinations'))
@section('parent_title', 'Examinations Report')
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
      <h5 class="card-header">{{$title}}</h5>
    </div>
  </div>
</div>

<div class="card mb-3">
  <div class="card-widget-separator-wrapper">
    <div class="card-body card-widget-separator">
      <div class="d-flex gy-4 gy-sm-1">
        <div class="d-flex justify-content-between align-items-start card-widget-1 border-end pb-3 pb-sm-0 pe-4">
          <div>
            <h6 class="mb-2">Term</h6>
            <p class="mb-0 fw-medium">Semester II</p>
          </div>
        </div>
        <hr class="d-none d-sm-block d-lg-none ms-4">
        <div class="d-flex justify-content-between align-items-start card-widget-1 border-end pb-3 pb-sm-0 pe-3 ps-3">
          <div>
            <h6 class="mb-2">Program</h6>
            <p class="mb-0 fw-medium">B-Tech 2023-2027</p>
          </div>
        </div>
        <hr class="d-none d-sm-block d-lg-none me-4">
        <div class="d-flex justify-content-between align-items-start card-widget-1 border-end pb-3 pb-sm-0 pe-3 ps-3">
          <div>
            <h6 class="mb-2">Course</h6>
            <p class="mb-0 fw-medium">Media and Communication</p>
          </div>
        </div>
        <hr class="d-none d-sm-block d-lg-none me-4">
        <div class="d-flex justify-content-between align-items-start card-widget-1 border-end pb-3 pb-sm-0 pe-3 ps-3">
          <div>
            <h6 class="mb-2">Conducted on</h6>
            <p class="mb-0 fw-medium">26-Sep-2023</p>
          </div>
        </div>
        <hr class="d-none d-sm-block d-lg-none me-4">
        <div class="d-flex justify-content-between align-items-start card-widget-1 border-end pb-3 pb-sm-0 pe-3 ps-3">
          <div>
            <h6 class="mb-2">Total Marks</h6>
            <p class="mb-0 fw-medium">100</p>
          </div>
        </div>
        <hr class="d-none d-sm-block d-lg-none me-4">
        <div class="d-flex justify-content-between align-items-start card-widget-1 border-end pb-3 pb-sm-0 pe-3 ps-3">
          <div>
            <h6 class="mb-2">Total Questions</h6>
            <p class="mb-0 fw-medium">30</p>
          </div>
        </div>
        <hr class="d-none d-sm-block d-lg-none me-4">
        <div class="d-flex justify-content-between align-items-start card-widget-1 border-end pb-3 pb-sm-0 pe-3 ps-3">
          <div>
            <h6 class="mb-2">Duration</h6>
            <p class="mb-0 fw-medium">60 mins</p>
          </div>
        </div>
        <hr class="d-none d-sm-block d-lg-none me-4">
        <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0 pe-3 ps-3">
          <div>
            <h6 class="mb-2">Passing Marks</h6>
            <p class="mb-0 fw-medium">60 mins</p>
          </div>
        </div>
        <hr class="d-none d-sm-block d-lg-none me-4">
      </div>
    </div>
  </div>
</div>

<!-- <form class="row g-2" id="validation-form" method="get" action="{{route('reports.examinations')}}" enctype="multipart/form-data">
  <div class="accordion mt-2" id="accordionExample">
    <div class="card accordion-item">
      <h2 class="accordion-header" id="headingTwo">
        <button
          type="button"
          class="accordion-button collapsed"
          data-bs-toggle="collapse"
          data-bs-target="#accordionTwo"
          aria-expanded="false"
          aria-controls="accordionTwo">
          Advance Search (Students)
        </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse collapse"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row justify-content-center">
            <div class="col-md-3 mb-2">
              <select id="term" name="term" class="form-select select2" data-allow-clear="true" data-placeholder="Term" style="width:100%">
                <option value="">Term</option>
              </select>
            </div>
            <div class="col-md-3 mb-2">
              <select id="program" name="program" class="form-select select2" data-allow-clear="true" data-placeholder="Programme" style="width:100%">
                <option value="">Programme</option>
              </select>
            </div>
            <div class="col-md-3 mb-2">
              <select id="course" name="course" class="form-select select2" data-allow-clear="true" data-placeholder="Course" style="width:100%">
                <option value="">Course</option>
              </select>
            </div>
          </div>
          <div class="justify-content-center mt-3 text-center">
            <a href="javascript:void(0);" class="btn btn-label-primary waves-effect">
              Reset
            </a>
            <button type="submit" class="btn btn-primary waves-effect waves-light m-1">Search</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</form> -->

<div class="nav-align-top nav-tabs-shadow mt-3 mb-4">
  <ul class="nav nav-tabs" role="tablist">
    <li class="nav-item">
      <a
        href="{{route('reports.examination_attendance',1)}}"
        class="nav-link"
        role="tab"
        aria-controls="navs-top-home"
        aria-selected="false">
        Attendance Details
      </a>
    </li>
    <li class="nav-item">
      <button
        type="button"
        class="nav-link active"
        role="tab"
        data-bs-toggle="tab"
        data-bs-target="#navs-top-profile"
        aria-controls="navs-top-profile"
        aria-selected="true">
        Exam Score
      </button>
    </li>
  </ul>
  <div class="tab-content">
    <div class="tab-pane fade show active" id="navs-top-home" role="tabpanel">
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
              <th>Action</th>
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
              <td>
                <div class="d-inline-block"><a href="javascript:;" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="text-primary ti ti-dots-vertical"></i></a><ul class="dropdown-menu dropdown-menu-end m-0"><li><a href="javascript:;" class="dropdown-item">View Exam Report</a></li></ul></div>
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
  var columns = [0,1,2,3,4,5];
  var title = '';
</script>
<script src='{{asset(theme."assets/page/reports.js?v=".time())}}'></script>
@endsection