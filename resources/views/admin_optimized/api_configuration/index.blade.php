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
          <td><div class="ms-4">Exam Type</div></td>
          <td class="text-center">

            <a href="{{route('development_mode.view_log','exam_type_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            <a href="{{route('development_mode.configuration','exam_type_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
 
          </td>
          <td><b>Master Setup</b></td>
        </tr>


        @if(permissionCheck(['bulkimport_Staff','All Permission']))
        <tr>
          <td><div class="ms-4">Staff</div></td>
          <td class="text-center">

          

            @if(permissionCheck(['bulkimport_view_data']))
            <a href="{{route('development_mode.view_log','staff')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            @endif

            @if(permissionCheck(['bulkimport_configatation']))
            <a href="{{route('development_mode.configuration','staff')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
            @endif


          </td>
          <td><b>Users</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_Staff','All Permission']))
        <tr>
          <td><div class="ms-4">Teachers</div></td>
          <td class="text-center">

            @if(permissionCheck(['bulkimport_view_data']))
            <a href="{{route('development_mode.view_log','teacher')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            @endif

            @if(permissionCheck(['bulkimport_configatation']))

            <a href="{{route('development_mode.configuration','teacher')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>

            @endif


          </td>
          <td><b>Users</b></td>
        </tr>
        @endif






        @if(permissionCheck(['bulkimport_Students','All Permission']))
        <tr>
          <td><div class="ms-4">Students</div></td>
          <td class="text-center">

            @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('development_mode.view_log','student_api')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>

            @endif

            @if(permissionCheck(['bulkimport_configatation']))

            <a href="{{route('development_mode.configuration','student_api')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>

            @endif


          </td>
          <td><b>Users</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_student_reg','All Permission']))
        <tr>
          <td><div class="ms-4">Student Registration</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('development_mode.view_log','student_register')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>

            @endif

            @if(permissionCheck(['bulkimport_configatation']))

            <a href="{{route('development_mode.configuration','student_register')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>

            @endif


          </td>
          <td><b>Users</b></td>
        </tr>
        @endif

      @if(permissionCheck(['bulkimport_student_profile_img','All Permission']))
        <tr>
          <td><div class="ms-4">Student Profile Image</div></td>
          <td class="text-center">
            <!-- <a type="button" class="btn btn-label-primary btn-sm waves-effect waves-light" href="{{route('bulkimport.profileImageUpload')}}" data-title="Bulk Import - Profile Image"><i class="ti ti-upload ti-sm"></i> Bulk Upload</a> -->
            <!-- <a href="{{route('bulkimport.showimportfiles','student_profile_image')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a> -->
            @if(permissionCheck(['bulkimport_configatation']))
              <a href="{{route('development_mode.configuration','student_profile_image')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
            @endif
          </td>
          <td><b>Users</b></td>
        </tr>
       @endif

       @if(permissionCheck(['bulkimport_student_profile_data','All Permission']))
        <tr>
          <td><div class="ms-4">Student Profile Data</div></td>
          <td class="text-center">

            @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('development_mode.view_log','student_profile_data')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>

            @endif

            @if(permissionCheck(['bulkimport_configatation']))

            <a href="{{route('development_mode.configuration','student_profile_data')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>

            @endif


          </td>
          <td><b>Users</b></td>
        </tr>
        @endif

        {{--@if(permissionCheck(['bulkimport_Student_Paper_Allocation','All Permission']))
        <tr>
          <td><div class="ms-4">Student Paper Allocation</div></td>
          <td class="text-center">

            @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('development_mode.view_log','student_paper_allocation')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>

            @endif

            @if(permissionCheck(['bulkimport_configatation']))

            <a href="{{route('development_mode.configuration','student_paper_allocation')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>

            @endif


          </td>
          <td><b>Users</b></td>
        </tr>
        @endif--}}

        @if(permissionCheck(['bulkimport_Programs','All Permission']))
        <tr>
          <td><div class="ms-4">Programs</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_view_data']))
            <a href="{{route('development_mode.view_log','program')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            @endif

            @if(permissionCheck(['bulkimport_configatation']))

            <a href="{{route('development_mode.configuration','program')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>

            @endif
          </td>
          <td><b>Course</b></td>
        </tr>

        @endif


        @if(permissionCheck(['bulkimport_Course_Master','All Permission']))

        <tr>
          <td><div class="ms-4">Course Master</div></td>
          <td class="text-center">

            @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('development_mode.view_log','course_master')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            @endif

            @if(permissionCheck(['bulkimport_configatation']))
            <a href="{{route('development_mode.configuration','course_master')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
            @endif

          </td>
          <td><b>Course</b></td>
        </tr>

        @endif


        @if(permissionCheck(['bulkimport_course_student','All Permission']))

        <tr>
          <td><div class="ms-4">Student Assign to New Course</div></td>
          <td class="text-center">
            @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('development_mode.view_log','course_student')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            @endif

            @if(permissionCheck(['bulkimport_configatation']))
            <a href="{{route('development_mode.configuration','course_student')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
            @endif

          </td>
          <td><b>Course</b></td>
        </tr>

        @endif


        @if(permissionCheck(['bulkimport_course_student','All Permission']))

        <tr>
          <td><div class="ms-4">Course Criteria</div></td>
          <td class="text-center">
        {{-- <a type="button" class="btn btn-label-primary btn-sm waves-effect waves-light" href="{{route('bulkimport.CourseCriteriaList')}}" data-title="Bulk Import - Course Criteria"><i class="ti ti-upload ti-sm"></i> Bulk Assign</a> --}}

         

            @if(permissionCheck(['bulkimport_view_data']))

           {{-- <a href="{{route('development_mode.view_log','course_criteria')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a> !--}}
            @endif

            @if(permissionCheck(['bulkimport_configatation']))
          {{--   <a href="{{route('development_mode.configuration','course_criteria')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a> !--}}
            @endif

          </td>
          <td><b>Course</b></td>
        </tr>

        @endif

       

        


        {{-- It not need ,after will see 

        @if(permissionCheck(['bulkimport_Active_Course','All Permission']))
        
        <tr>
          <td><div class="ms-4">Active Course</div></td>
          <td class="text-center">

              @if(permissionCheck(['bulkimport_view_data']))

              <a href="{{route('development_mode.view_log','active_course')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
              @endif

              @if(permissionCheck(['bulkimport_configatation']))

              <a href="{{route('development_mode.configuration','active_course')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
              @endif
          </td>
          <td><b>Course</b></td>
        </tr>
        @endif

        !--}}


        {{-- Features Not complete  


        @if(permissionCheck(['bulkimport_Class_Attendance','All Permission']))
        <tr>
          <td><div class="ms-4">Class Attendance</div></td>
          <td class="text-center">

              @if(permissionCheck(['bulkimport_view_data']))

              <a href="{{route('development_mode.view_log','active_course')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
              @endif

              @if(permissionCheck(['bulkimport_configatation']))

              <a href="{{route('development_mode.configuration','active_course')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
              @endif
          </td>
          <td><b>Course</b></td>
        </tr>
        @endif


        !--}}


        @if(permissionCheck(['bulkimport_Question','All Permission']))
        <tr>
          <td><div class="ms-4">Question</div></td>
          <td class="text-center">

            @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('development_mode.view_log','question')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            @endif

            @if(permissionCheck(['bulkimport_configatation']))
            <a href="{{route('development_mode.configuration','question')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>

            @endif
          </td>
          <td><b>Question Bank</b></td>
        </tr>
        @endif



        @if(permissionCheck(['bulkimport_Question','All Permission']))
        <tr>
          <td><div class="ms-4">Data Migration Out side</div></td>
          <td class="text-center">
            
            {{-- @if(permissionCheck(['bulkimport_bulk_upload']))
              <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','out_side_data')}}" data-title="Bulk Import - out_side_data"><i class="ti ti-upload ti-sm"></i> Out Side Data Migration</button>
            @endif --}}

            @if(permissionCheck(['bulkimport_view_data']))

              <a href="{{route('development_mode.view_log','question')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            @endif

            @if(permissionCheck(['bulkimport_configatation']))
              <a href="{{route('development_mode.configuration','question')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>
            @endif
          </td>
          <td><b>Question Bank</b></td>
        </tr>
        @endif






        {{-- Features Not complete 

        @if(permissionCheck(['bulkimport_Schedule_Student','All Permission']))
        <tr>
          <td><div class="ms-4">Schedule Student</div></td>
          <td class="text-center">

            @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('development_mode.view_log','schedule_student')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>
            @endif

            @if(permissionCheck(['bulkimport_configatation']))
            <a href="{{route('development_mode.configuration','schedule_student')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>

            @endif
          </td>
          <td><b>Schedule Examination</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_Exam_Enrollment','All Permission']))

        <tr>
          <td><div class="ms-4">Exam Enrollment</div></td>
          <td class="text-center">

            @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('development_mode.view_log','exam_application')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>

            @endif

            @if(permissionCheck(['bulkimport_configatation']))

            <a href="{{route('development_mode.configuration','exam_application')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>

            @endif
          </td>
          <td><b>Schedule Examination</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_Exam_Attendance_Upload','All Permission']))
        <tr>
          <td><div class="ms-4">Exam Attendance Upload</div></td>
          <td class="text-center">

            @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('development_mode.view_log','exam_attendance_upload')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>

            @endif

            @if(permissionCheck(['bulkimport_configatation']))

            <a href="{{route('development_mode.configuration','exam_attendance_upload')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>

            @endif
          </td>
          <td><b>Schedule Examination</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_Answer_Sheet_Upload','All Permission']))
        <tr>
          <td><div class="ms-4">Answer sheet upload</div></td>
          <td class="text-center">

            @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('development_mode.view_log','answer_sheet_upload')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>

            @endif

            @if(permissionCheck(['bulkimport_configatation']))

            <a href="{{route('development_mode.configuration','answer_sheet_upload')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>

            @endif
          </td>
          <td><b>Schedule Examination</b></td>
        </tr>
        @endif


        @if(permissionCheck(['bulkimport_Question_Paper_Upload','All Permission']))
        <tr>
          <td><div class="ms-4">Question Paper Upload</div></td>
          <td class="text-center">

            @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('development_mode.view_log','question_paper_upload')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>

            @endif

            @if(permissionCheck(['bulkimport_configatation']))

            <a href="{{route('development_mode.configuration','question_paper_upload')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>

            @endif
          </td>
          <td><b>Schedule Examination</b></td>
        </tr>
        @endif
        
        @if(permissionCheck(['bulkimport_Holiday','All Permission']))
        <tr>
          <td><div class="ms-4">Holiday</div></td>
          <td class="text-center">

            @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('development_mode.view_log','holiday')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>

            @endif

            @if(permissionCheck(['bulkimport_configatation']))

            <a href="{{route('development_mode.configuration','holiday')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>

            @endif
          </td>
          <td><b>Routine</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_Question_Wise_Marks_Entry','All Permission']))
        <tr>
          <td><div class="ms-4">Question Wise Marks Entry</div></td>
          <td class="text-center">

            @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('development_mode.view_log','question_wise_marks_entry')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>

            @endif

            @if(permissionCheck(['bulkimport_configatation']))

            <a href="{{route('development_mode.configuration','question_wise_marks_entry')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>

            @endif
          </td>
          <td><b>Exam Marks Entry</b></td>
        </tr>
        @endif

        @if(permissionCheck(['bulkimport_Overall_Marks_Entry','All Permission']))
        <tr>
          <td><div class="ms-4">Overall Marks Entry</div></td>
          <td class="text-center">

            @if(permissionCheck(['bulkimport_view_data']))

            <a href="{{route('development_mode.view_log','overall_marks_entry')}}" class="btn btn-label-success btn-sm waves-effect waves-light"><i class="ti ti-eye ti-sm"></i> View Log</a>

            @endif

            @if(permissionCheck(['bulkimport_configatation']))

            <a href="{{route('development_mode.configuration','overall_marks_entry')}}" class="btn btn-label-warning btn-sm waves-effect waves-light"><i class="ti ti-settings ti-sm"></i> Configuration</a>

            @endif
          </td>
          <td><b>Exam Marks Entry</b></td>
        </tr>
        @endif

        !--}}
        
        
      </tbody>
    </table>
  </div>
</div>

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/api_configuration_index.js?v=".time())}}'></script>
@endsection
