@extends(view_admin.'/layouts.master')
@section('title', 'Department Wise Programs Report')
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
      <h5 class="card-header">Department Wise Programs Report</h5>
    </div>
  </div>
</div>
{{-- <form class="row g-2" id="validation-form" method="get" action="{{route('reports.examinations')}}" enctype="multipart/form-data">
  <!-- <div class="col-md-2 mb-2">
    <button class="btn btn-primary waves-effect waves-light" type="submit" id="showReport">
      <i class="ti ti-eye me-1"></i>Show Report
    </button>
  </div> -->
  <div class="accordion mt-2" id="accordionExample">
    <div class="card accordion-item active">
      <h2 class="accordion-header" id="headingTwo">
        <button
          type="button"
          class="accordion-button"
          data-bs-toggle="collapse"
          data-bs-target="#accordionTwo"
          aria-expanded="true"
          aria-controls="accordionTwo">
          Advance Search
        </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse collapse show"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row justify-content-center1">
            
            
            <div class="col-md-3 mb-2">
              <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-next-id="program_id" data-next-url="{{route('ajax.getProgramListByTerm')}}" data-next-value="{{$program_id}}" data-success-next-id="course_id" data-success-next-url="{{route('ajax.course_by_programterm_user')}}" data-success-next-value="{{$course_id}}"  data-allow-clear="true" data-placeholder="Select Term" style="width:100%">
                <option value="">Select Term</option>
                @foreach($terms as $key=>$value)
                <option value="{{$value->term_id}}" {{request()->term_id == $value->term_id ? 'selected' : ''}}>{{$value->term_name}}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3 mb-2">
              <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-next-id="course_id" data-next-url="{{route('ajax.course_by_programterm_user')}}" data-next-value="{{$course_id}}" data-allow-clear="true" data-placeholder="Select Semester" style="width:100%">
                <option value="">Select Semester</option>
              </select>
            </div>
            <div class="col-md-3 mb-2">
              <select id="course_id" name="course_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Select Course" style="width:100%">
                <option value="">Select Course</option>
              </select>
            </div>


            <div class="col-md-3 mb-3">
              <select id="exam_type" name="exam_type_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select Exam Type">
                <option value="">Exam Type</option>
                @foreach($exam_types as $exam_type)
                <option value="{{$exam_type->examination_name_id}}" {{($exam_type->examination_name_id==$exam_type_id) ? 'selected' : ''}}>{{$exam_type->name}}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <select id="status" name="status" class="form-select select2" data-allow-clear="true" data-placeholder="Select Status">
                <option value="">Status</option>
                <option value="1">Running</option>
                <option value="2">Upcoming</option>
                <option value="3">Completed</option>
              </select>
            </div>
          </div>
          <div class="justify-content-center mt-3 text-center">
            <a href="{{route('reports.examinations')}}" class="btn btn-label-primary waves-effect">
              Reset
            </a>
            <button type="submit" class="btn btn-primary waves-effect waves-light m-1">Search</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</form> --}}
<div class="card mt-3">
  <div class="card-datatable table-responsive" data-ajax-url="{{route('reports.dept_program')}}" data-page="Department Program Report">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>Sl. No.</th>
          <th>Department</th>
          <th>Program</th>
          <th>HOD</th>
          <th>Action</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/dept_program.js?v=".time())}}'></script>
@endsection