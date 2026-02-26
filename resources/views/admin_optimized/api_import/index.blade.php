@extends(view_admin.'/layouts.master')
@section('title', $title)
@section('body')
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css")}}' />
<style type="">
  a.disablehref {
    color: inherit;
}
</style>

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

@if(Session::has('error'))
<div class="alert alert-warning alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-warning me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('error')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp
@endif

@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">Your bulk actions at one place</h5>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-datatable table-responsive" data-ajax-url="{{route('academic_structure.group.index')}}" data-page="{{__('adminstaticword.BulkAction')}}">
    <table class="dt-row-grouping table">
      <thead>
        <tr>
          <th>API Modules</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td><div class="ms-4">Examination Type</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','examination_type_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','examination_type_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Master Setup</b></td>
        </tr>
        <tr>
          <td><div class="ms-4">Question Difficulty</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','question_difficulty_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','question_difficulty_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Master Setup</b></td>
        </tr>
        <tr>
          <td><div class="ms-4">Question Categories</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','question_categories_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','question_categories_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Master Setup</b></td>
        </tr>
        <tr>
          <td><div class="ms-4">Question Type</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','question_type_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','question_type_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Master Setup</b></td>
        </tr>
        <tr>
          <td><div class="ms-4">Partial Mark Rules</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','partial_mark_rules_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','partial_mark_rules_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Master Setup</b></td>
        </tr>
        <tr>
          <td><div class="ms-4">Grading Scheme</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','grading_scheme_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','grading_scheme_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Master Setup</b></td>
        </tr>
        <tr>
          <td><div class="ms-4">Degree Type</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','degree_type_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','degree_type_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Master Setup</b></td>
        </tr>
        <tr>
          <td><div class="ms-4">Course Type</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','course_type_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','course_type_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Master Setup</b></td>
        </tr>
        <tr>
          <td><div class="ms-4">Course Categories</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','course_categories_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','course_categories_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Master Setup</b></td>
        </tr>
        <tr>
          <td><div class="ms-4">Level of Study</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','level_of_study_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','level_of_study_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Master Setup</b></td>
        </tr>
        <tr>
          <td><div class="ms-4">Term Nature</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','term_nature_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','term_nature_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Master Setup</b></td>
        </tr>
        <tr>
          <td><div class="ms-4">Term Type</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','term_type_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','term_type_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Master Setup</b></td>
        </tr>
        <tr>
          <td><div class="ms-4">PO (Program Outcomes)</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','po_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','po_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Master Setup</b></td>
        </tr>
        <tr>
          <td><div class="ms-4">Section</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','section_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','section_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Master Setup</b></td>
        </tr>
        <tr>
          <td><div class="ms-4">{{ __('adminstaticword.holiday_type') }}</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','holiday_type_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','holiday_type_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Master Setup</b></td>
        </tr>
        <tr>
          <td><div class="ms-4">{{ __('adminstaticword.routine_categories') }}</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','routine_category_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','routine_category_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Master Setup</b></td>
        </tr>
        <tr>
          <td><div class="ms-4">Gender</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','gender_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','gender_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Master Setup</b></td>
        </tr>
        <tr>
          <td><div class="ms-4">Camera</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','camera_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','camera_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Master Setup</b></td>
        </tr>
        <tr>
          <td><div class="ms-4">RFID</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','rfid_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','rfid_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Master Setup</b></td>
        </tr>
        <tr>
          <td><div class="ms-4">FAQs</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','faq_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','faq_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Master Setup</b></td>
        </tr>
        <tr>
          <td><div class="ms-4">{{ __('adminstaticword.external_link') }}</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','external_link_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','external_link_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Master Setup</b></td>
        </tr>
        <tr>
          <td><div class="ms-4">{{ __('adminstaticword.Semester') }}</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','term_category_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','term_category_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Master Setup</b></td>
        </tr>
        <tr>
          <td><div class="ms-4">Venue</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','venue_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','venue_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Master Setup</b></td>
        </tr>
        <tr>
          <td><div class="ms-4">{{__('adminstaticword.Staff')}}</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','staff_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','staff_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Users</b></td>
        </tr>

        <tr>
          <td><div class="ms-4">Teachers</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','teacher_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','teacher_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Users</b></td>
        </tr>

        <tr>
          <td><div class="ms-4">Students</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','student_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','student_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Users</b></td>
        </tr>

        {{-- <tr>
          <td><div class="ms-4">Profile Image</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','profile_image_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','profile_image_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Users</b></td>
        </tr> --}}

        <tr>
          <td><div class="ms-4">Programs</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','program_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','program_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Course</b></td>
        </tr>

        <tr>
          <td><div class="ms-4">Course Master</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','course_master_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','course_master_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Course</b></td>
        </tr>

        <tr>
          <td><div class="ms-4">Program Semester Course Update</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','student_academic_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','student_academic_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Course</b></td>
        </tr>

        <tr>
          <td><div class="ms-4">Program Course Semester Mapping</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','course_program_semester_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','course_program_semester_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Course</b></td>
        </tr>

        <tr>
          <td><div class="ms-4">Course Section Teacher Mapping</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','course_section_teacher_mapping_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','course_section_teacher_mapping_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Course</b></td>
        </tr>

        <tr>
          <td><div class="ms-4">Course Section Student Mapping</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','course_section_student_mapping_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','course_section_student_mapping_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Course</b></td>
        </tr>

        <tr>
          <td><div class="ms-4">Holiday</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','holiday_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','holiday_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Routine</b></td>
        </tr>
        <tr>
          <td><div class="ms-4">Routine</div></td>
          <td class="text-center">
            <a href="{{route('development_mode.view_log','routine_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','routine_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
          </td>
          <td><b>Routine</b></td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/api_configuration_index.js?v=".time())}}'></script>
@endsection
