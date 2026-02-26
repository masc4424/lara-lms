@extends(view_admin.'/layouts.master')
@section('title', 'Student Activity')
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
      <h5 class="card-header d-flex align-items-center">
        @if(isset($academic_struct_id) && !empty($academic_struct_id))
          <a href="{{ route('reports.user_structure_count_report', ['academic_struct_id' => $academic_struct_id]) }}" class="me-2 text-decoration-none">
            <i class="ti ti-arrow-left"></i>
          </a>
        @else
          <a href="{{ route('admin.index') }}" class="me-2 text-decoration-none">
            <i class="ti ti-arrow-left"></i>
          </a>
        @endif
        Student Activity
      </h5>
    </div>
  </div>
</div>
<form class="row g-2" id="validation-form" method="get" action="{{route('reports.student_activity_attandance')}}" enctype="multipart/form-data">


  @isset($academic_struct_id)
      <input type="hidden" id="academic_struct_id" name="academic_struct_id" class="filter_multi" value="{{$academic_struct_id}}">
  @endisset
  <div class="col-md-3 mb-2">
    <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-next-id="program_id" data-next-url="{{route('ajax.getProgramListByTerm')}}" data-next-value="{{$program_id}}" data-success-next-id="course_id" data-success-next-url="{{route('ajax.course_by_programterm_user')}}" data-success-next-value="{{$course_id}}"  data-allow-clear="true" data-placeholder="Select Term" style="width:100%">
      <option value="">Select Term</option>
      @foreach($terms as $key=>$value)
      <option value="{{$value->term_id}}" {{request()->term_id == $value->term_id ? 'selected' : ''}}>{{$value->term_name}}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-3 mb-2">
    <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-next-id="course_id" data-next-url="{{route('ajax.course_by_programterm_user')}}" data-next-value="{{$course_id}}" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Semester') }}" style="width:100%">
      <option value="">Select {{ __('adminstaticword.Semester') }}</option>
    </select>
  </div>
  {{-- <div class="col-md-3 mb-2">
    <select id="course_id" name="course_id" class="form-select select2 filter_data" data-next-id="section_id" data-next-url="{{route('teacher.section_by_course')}}" data-next-value="{{$section_id}}" data-allow-clear="true" data-placeholder="Select Course" style="width:100%" data-next-id="section_id" data-next-url="{{route('teacher.section_by_course')}}" data-next-value="{{$section_id}}" data-allow-clear="true" data-placeholder="Select Course">
      <option value="">Select Course</option>
    </select>
  </div> --}}

  <div class="col-md-3 mb-2">
      <select id="course_id" name="course_id" class="form-select select2 filter_multi" 
          data-id="course_id"
          data-next-id="section_id" 
          data-next-url="@if(isset($academic_struct_id) && !empty($academic_struct_id)){{route('teacher.section_by_course_acadmicstructure')}}@else{{route('teacher.section_by_course')}}@endif" 
          data-next-value="{{$section_id}}" 
          data-allow-clear="true" 
          data-placeholder="Select Course" 
          style="width:100%">
          <option value="">Select Course</option>
      </select>
  </div>
  
  


  <div class="col-md-2 mb-2">
      <div class="form-group">
          <select id="section_id" name="section_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select Section">
              <option value="">Select Section</option>
              @foreach($sections as $section)
                  <option value="{{ $section->section_id }}" 
                      {{ $section_id == $section->section_id ? 'selected' : '' }}>
                      {{ $section->name }}
                  </option>
              @endforeach
          </select>
      </div>
  </div>
  <div class="col-md-2 mb-2">
    <button class="btn btn-primary waves-effect waves-light" type="submit" id="showReport">
      <i class="ti ti-eye me-1"></i>Show Report
    </button>
  </div>
</form>
@if($course_id)
<div class="card mb-3">
  <div class="card-body py-3">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column">
      <div>
        <h6 class="mb-0"> Classes Taken</h6>
        <h6 class="mb-0"> {{$class_taken}}</h6>
      </div>
      <div>
        <h6 class="mb-0"> Required Attendance</h6>
        <h6 class="mb-0"> 75%</h6>
      </div>
      <div>
        <h6 class="mb-0"> Student with low attendance</h6>
        <h6 class="mb-0"> {{$low_attendance}}</h6>
      </div>
    </div>
  </div>
</div>

<div class="nav-align-top nav-tabs-shadow mb-4">
  <ul class="nav nav-tabs" role="tablist">
    @if(permissionCheck(['reports_student_activity_attandance','All Permission']))
    <li class="nav-item">
      <button
        type="button"
        class="nav-link active"
        role="tab"
        data-bs-toggle="tab"
        data-bs-target="#navs-top-home"
        aria-controls="navs-top-home"
        aria-selected="true">
        Attendance
      </button>
    </li>
    @endif
    @if(permissionCheck(['reports_student_activity_course_performance','All Permission']))
    <li class="nav-item">
      <a
        href="{{route('reports.student_activity_course_performance')}}{{$qparam}}"
        class="nav-link"
        role="tab"
        aria-controls="navs-top-profile"
        aria-selected="false">
        Course Performance
      </a>
    </li>
    @endif
  </ul>
  <div class="tab-content">
    <div class="tab-pane fade show active" id="navs-top-home" role="tabpanel">
      <div class="card-datatable table-responsive">
        <table class="datatables-basic table">
          <thead>
            <tr>
              <th>Student</th>
              {{-- <th>Section</th> --}}
              <th>Total Classes Attended</th>
              <th>Attendance</th>
              <th>Actions</th>  
            </tr>
          </thead>
          <tbody>
            @foreach($report_data as $r_data)
            <tr class="">
              <td>
                <div class="d-flex justify-content-start align-items-center user-name">
                  <div class="avatar-wrapper">
                    <div class="avatar me-2">
                      @if(!empty($r_data->student_image))
                      <img src="{{App\Helpers\ImageHelper::file_get_path('profile_img/'.$r_data->student_image)}}" alt="Avatar" class="rounded-circle">
                      @else
                      <span class="avatar-initial rounded-circle bg-label-success">{{strtoupper($r_data->student_short_name)}}</span>
                      @endif
                    </div>
                  </div>
                  <div class="d-flex flex-column"><span class="emp_name text-truncate">{{$r_data->student_name}}</span><small class="emp_post text-truncate text-muted">{{$r_data->identification_number}}</small></div>
                </div>
              </td>
              {{-- <td><div class="d-flex justify-content-start align-items-center">{{$r_data->section_name}}</div></td> --}}
              <td class=""><div class="d-flex justify-content-start align-items-center">{{$r_data->attendance}} <sub>/{{$class_taken}}</sub></div></td>
              <td>
                {{-- @php $attendance_percentage = (int)(($r_data->attendance*100)/$class_taken); @endphp --}}
                 @php $attendance_percentage = $class_taken > 0 ? (int)(($r_data->attendance*100)/$class_taken) : 0; @endphp
                <div class="chart-progress me-3" data-color="{{($attendance_percentage>75) ? 'success' : 'danger'}}" data-series="{{$attendance_percentage}}" data-progress_variant="true"></div>
              </td>
              <td>
                <a href="{{ route('reports.student_struct_attendance_report', [$course_id, $r_data->student_id, $r_data->academic_struct_id, $term_id]) }}"
                  class="btn btn-label-primary">
                  <i class="ti ti-arrow-right"></i>
                </a>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

@else
<div class="card mt-2 text-center">
  <div class="card-body py-5">
    <h5 class="card-title">No Student Activity Report lined up!</h5>
    <p class="card-text">Please select a Term, {{ __('adminstaticword.Semester') }}, Course & Section to view student's activity reports !</p>
  </div>
</div>
@endif
@endsection
@section('scripts')

<script>
  var columns = [0,1,2];


  
</script>
<script src='{{asset(theme."assets/page/report_student_activity.js?v=".time())}}'></script>

@endsection

