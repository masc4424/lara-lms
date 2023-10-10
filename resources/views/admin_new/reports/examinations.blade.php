@extends(view_admin.'/layouts.master')
@section('title', 'Examinations Report')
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
      <h5 class="card-header">Examinations Report</h5>
    </div>
  </div>
</div>
<form class="row g-2" id="validation-form" method="get" action="{{route('reports.examinations')}}" enctype="multipart/form-data">
  <div class="col-md-3 mb-2">
    <select id="sort_by" name="sort_by" class="form-select select2" data-allow-clear="true" data-placeholder="Sort By" style="width:100%">
      <option value="">Sort By</option>
      <option value="id_desc">Relevance</option>
      <option value="date_asc">Date (Old to Recent)</option>
      <option value="date_desc">Date (Recent to Old)</option>
    </select>
  </div>
  <div class="col-md-2 mb-2">
    <div class="form-group">
      <select id="exam_type" name="exam_type" class="form-select select2" data-allow-clear="true" data-placeholder="Exam Type">
        <option value="">Exam Type</option>
        <option value="1">Running</option>
        <option value="2">Upcoming</option>
        <option value="3">Completed</option>
      </select>
    </div>
  </div>
  <div class="col-md-2 mb-2">
    <div class="form-group">
      <select id="status" name="status" class="form-select select2" data-allow-clear="true" data-placeholder="Status">
        <option value="">Status</option>
        <option value="1">Running</option>
        <option value="2">Upcoming</option>
        <option value="3">Completed</option>
      </select>
    </div>
  </div>
  <!-- <div class="col-md-2 mb-2">
    <button class="btn btn-primary waves-effect waves-light" type="submit" id="showReport">
      <i class="ti ti-eye me-1"></i>Show Report
    </button>
  </div> -->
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
          Advance Search (Exams)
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
</form>
<div class="card mt-3">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead>
        <tr>
          <th>Exam name</th>
          <th>Exam Type</th>
          <th>Status</th>
          <th>Start Time</th>
          <th>End Time</th>
          <th>Exam Started</th>
          <th>Exam Submitted</th>
          <th>Details</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Media & Communication</td>
          <td>Half Yearly Exam</td>
          <td><span class="badge bg-label-danger">Running</span></td>
          <td><div class="d-flex flex-column"><span class="emp_name text-truncate">12:00 PM</span><small class="emp_post text-truncate text-muted">on 23-Sep-2023</small></div></div></td>
          <td><div class="d-flex flex-column"><span class="emp_name text-truncate">3:00 PM</span><small class="emp_post text-truncate text-muted">on 23-Sep-2023</small></div></div></td>
          <td><div class="d-flex justify-content-start align-items-center">60 <sub>/60  </sub></div></td>
          <td><div class="d-flex justify-content-start align-items-center">09</div></td>
          <td>
            <a href="{{route('reports.examination_single',1)}}" class="btn btn-icon btn-label-primary waves-effect">
              <span class="ti ti-arrow-right"></span>
            </a>
          </td>
        </tr>
        <tr>
          <td>Media & Communication</td>
          <td>Half Yearly Exam</td>
          <td><span class="badge bg-label-warning">Upcoming</span></td>
          <td><div class="d-flex flex-column"><span class="emp_name text-truncate">12:00 PM</span><small class="emp_post text-truncate text-muted">on 23-Sep-2023</small></div></div></td>
          <td><div class="d-flex flex-column"><span class="emp_name text-truncate">3:00 PM</span><small class="emp_post text-truncate text-muted">on 23-Sep-2023</small></div></div></td>
          <td><div class="d-flex justify-content-start align-items-center">60 <sub>/60  </sub></div></td>
          <td><div class="d-flex justify-content-start align-items-center">09</div></td>
          <td>
            <a href="{{route('reports.examination_single',1)}}" class="btn btn-icon btn-label-primary waves-effect">
              <span class="ti ti-arrow-right"></span>
            </a>
          </td>
        </tr>
        <tr>
          <td>Media & Communication</td>
          <td>Half Yearly Exam</td>
          <td><span class="badge bg-label-success">Completed</span></td>
          <td><div class="d-flex flex-column"><span class="emp_name text-truncate">12:00 PM</span><small class="emp_post text-truncate text-muted">on 23-Sep-2023</small></div></div></td>
          <td><div class="d-flex flex-column"><span class="emp_name text-truncate">3:00 PM</span><small class="emp_post text-truncate text-muted">on 23-Sep-2023</small></div></div></td>
          <td><div class="d-flex justify-content-start align-items-center">60 <sub>/60  </sub></div></td>
          <td><div class="d-flex justify-content-start align-items-center">09</div></td>
          <td>
            <a href="{{route('reports.examination_single',1)}}" class="btn btn-icon btn-label-primary waves-effect">
              <span class="ti ti-arrow-right"></span>
            </a>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
@endsection
@section('scripts')
<script>
  var columns = [0,1,2,3,4,5,6,7];
  var title = '';
</script>
<script src='{{asset(theme."assets/page/reports.js?v=".time())}}'></script>
@endsection