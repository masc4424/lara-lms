@extends(view_admin.'/layouts.master')
@section('title', 'Course Engagement')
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
      <h5 class="card-header">Course Engagement</h5>
    </div>
  </div>
</div>

<div class="row g-2 mb-2">
  <form class="row g-2" id="validation-form" method="get" action="{{route('reports.course_engagement_student_activity')}}" enctype="multipart/form-data">
    <div class="accordion mt-2" id="accordionExample">
      <div class="card accordion-item @if(count($qparam_name)==0) active @endif">
        <h2 class="accordion-header" id="headingTwo">
          <button
            type="button"
            class="accordion-button align-items-center  @if(count($qparam_name)>0) collapsed @endif"
            data-bs-toggle="collapse"
            data-bs-target="#accordionTwo"
            data-show-title="Select the following to get the list of courses"
            aria-expanded="true"
            aria-controls="accordionTwo">
            @if(count($qparam_name)>0)
            {!! implode('<i class="ti ti-point-filled ti-sm ps-2 pe-2 text-secondary fs-tiny"></i> ', $qparam_name) !!}
            @else
            Select the following to get the list of courses
            @endif
          </button>
        </h2>
        <div
          id="accordionTwo"
          class="accordion-collapse collapse @if(count($qparam_name)==0) show @endif"
          aria-labelledby="headingTwo"
          data-bs-parent="#accordionExample">
          <div class="accordion-body">
            <div class="row justify-content-center1">
              <div class="col-md-6 mb-3">
                <div class="form-group">
                  <label class="form-label" for="formValidationName">{{ __('adminstaticword.Term') }}  <span class="text-danger">*</span></label>
                  <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-next-id="program_id" data-next-url="{{route('ajax.getUniversityProgramByTermOrDepartment')}}" data-next-value="{{$program_id}}"  data-allow-clear="true" data-placeholder="Select Term" style="width:100%">
                    <option value="">Select Term</option>
                    @foreach($terms as $key=>$value)
                    <option value="{{$value->term_id}}" {{request()->term_id == $value->term_id ? 'selected' : ''}}>{{$value->term_name}}</option>
                    @endforeach
                  </select>
                </div>
              </div>
              <div class="col-md-6 mb-3">
                <div class="form-group">
                  <label class="form-label" for="formValidationName">{{ __('adminstaticword.Department') }}  <span class="text-danger">*</span></label>
                  <select id="department_id" name="department_id" class="form-select select2 filter_multi" data-next-id="program_id" data-next-url="{{route('ajax.getUniversityProgramByTermOrDepartment')}}" data-next-value="{{$program_id}}" data-allow-clear="true" data-placeholder="Select Department" style="width:100%">
                    <option value="">Select Department</option>
                    @foreach($departments as $key=>$value)
                    <option value="{{$value->academic_struct_id}}" {{request()->department_id == $value->academic_struct_id ? 'selected' : ''}}>{{$value->name}}</option>
                    @endforeach
                  </select>
                </div>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Program') }} </label>
                <select id="program_id" data-id="university_program_id" name="program_id" class="form-select select2 filter_data" data-next-id="semester_id" data-next-url="{{route('ajax.getSemesterTypeSemListByProgram')}}" data-next-value="{{$semester_id}}" data-allow-clear="true" data-placeholder="All" style="width:100%">
                  <option value="">All</option>
                </select>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Semester') }} </label>
                <select id="semester_id" name="semester_id" class="form-select select2" data-allow-clear="true" data-placeholder="All" style="width:100%">
                  <option value="">All</option>
                </select>
              </div>
              <input type="hidden" name="duration" id="duration" value="last_30_days"/>
            </div>
            <div class="justify-content-center mt-3 text-center">
              <a href="" class="btn btn-label-primary waves-effect">
                Reset
              </a>
              <button type="submit" class="btn btn-primary waves-effect waves-light m-1">Get Courses</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>

<div class="nav-align-top nav-tabs-shadow mb-4 me-2">
  <ul class="nav nav-tabs" role="tablist">
    <li class="nav-item">
      <a
        href="{{route('reports.course_engagement_content')}}{{$qparam}}"
        class="nav-link"
        role="tab"
        aria-controls="navs-top-home"
        aria-selected="false">
        Content
      </a>
    </li>
    <li class="nav-item">
      <button
        type="button"
        class="nav-link active"
        role="tab"
        aria-controls="navs-top-profile"
        aria-selected="true">
        Student Activity
      </button>
    </li>
  </ul>
  <div class="tab-content px-0">
    <div class="tab-pane fade show active" id="navs-top-home" role="tabpanel">
      <div class="d-inline ms-3">
        <button type="button" class="btn rounded-pill {{($duration=='last_30_days') ? 'btn-primary' : 'btn-label-primary'}} waves-effect waves-light btn-duration" data-value="last_30_days">Last 30 days</button>
        <button type="button" class="btn rounded-pill {{($duration=='last_15_days') ? 'btn-primary' : 'btn-label-primary'}} waves-effect waves-light btn-duration" data-value="last_15_days">Last 15 days</button>
        <button type="button" class="btn rounded-pill {{($duration=='last_7_days') ? 'btn-primary' : 'btn-label-primary'}} waves-effect waves-light btn-duration" data-value="last_7_days">Last 7 days</button>
      </div>
      <div class="card-datatable table-responsive">
        <table class="datatables-basic table">
          <thead>
            <tr>
              <th>Course</th>
              <th>Number of students opened the course</th>
            </tr>
          </thead>
          <tbody>
            @foreach($report_data as $r_data)
            <tr class="">
              <td>{{$r_data->title}}</td>
              <td>
                @if($r_data->num_read_student)
                <a href="{{route('reports.course_engagement_students',$r_data->id)}}{{$qparam}}">{{$r_data->num_read_student}} / {{$r_data->number_student}}</a>
                @else
                {{$r_data->num_read_student}} / {{$r_data->number_student}}
                @endif
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
@section('scripts')
<script>
  var columns = [0,1];
</script>
<script src='{{asset(theme."assets/page/report_course_engagement.js?v=".time())}}'></script>

@endsection

