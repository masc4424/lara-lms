@extends(theme_admin.'/layouts.master')
@section('parent_title', __('adminstaticword.Curriculum'))
@section('parent_url', __('#'))
@section('title', __('adminstaticword.Course').' '.__('adminstaticword.Master'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
@endsection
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
      <h5 class="card-header">{{__('adminstaticword.Course')}} Master</h5>
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
        @if(permissionCheck(['course_master_export','All Permission']))
        <button type="button" class="btn btn-label-primary waves-effect form-export" data-title="Export {{__('adminstaticword.Course')}} as xls file" data-action="{{route('course-mst.export_criteria')}}"><i class="ti ti-file-export me-1"></i> Export {{__('adminstaticword.Course')}}</button>
        @endif
        @if(permissionCheck(['bulkimport','All Permission']))
        <a href="{{route('bulkimport.index')}}" class="btn btn-label-primary waves-effect waves-light"><i class="ti ti-upload me-1"></i> Bulk Upload</a>
        @endif
        @if(permissionCheck(['course_master_create']))
        <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('course-mst.create')}}" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.Course') }}">
          <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Course") }}
        </a>
        @endif
      </div>
    </div>
  </div>
</div>
<div class="row g-2 mb-2">
  <div class="accordion mt-2" id="accordionExample">
    <div class="card accordion-item">
      <h2 class="accordion-header" id="headingTwo">
        <button
          type="button"
          class="accordion-button collapsed"
          data-bs-toggle="collapse"
          data-bs-target="#accordionTwo"
          aria-expanded="true"
          aria-controls="accordionTwo">
          Advance Search
        </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse collapse"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row justify-content-center1">
            <div class="col-md-3 mb-4">
              <input type="text" name="name" id="name" value="" placeholder="Name" class="form-control" maxlength="30">
            </div>
            <div class="col-md-3 mb-4">
              <input type="text" name="code" id="code" value="" placeholder="Code" class="form-control" maxlength="15">
            </div>
            <div class="col-md-3 mb-4">
              <select id="course_type" name="course_type" data-allow-clear="true" data-placeholder="Course Types" class="form-select select2">
                <option value="">All Course Types</option>
                <!-- <option value="y">Elective Course</option>
                <option value="n">Major Course</option> -->
                @foreach ($course_types as $courseType)
                    <option value="{{ $courseType->course_type_id }}">{{ $courseType->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col mb-3">
              <div class="form-group">
                <div class="form-group">
                  <select id="course_category_id" name="course_category_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Course') }} {{ __('adminstaticword.category') }}">
                    <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }} {{ __('adminstaticword.category') }}</option> 
                    @foreach($course_category_list as $course_category)
                      <option value="{{$course_category->course_category_id}}" >{{$course_category->name}}</option>
                    @endforeach
                  </select>
                </div>
              </div>
            </div>
            <div class="col-md-3 mb-4">
              <select id="academic_struct_id" name="academic_struct_id" data-allow-clear="true" data-placeholder="Accounts" class="form-select select2">
                <option value="">All Accounts</option>
                @if(isset($academic_structure) && !empty($academic_structure))
                  @foreach($academic_structure as $strc)
                  <option value="{{$strc->academic_struct_id}}" {{(isset($row) && ($strc->academic_struct_id==$row->academic_struct_id)) ? 'selected="selected"' : ''}}>{{$strc->name}}</option>
                  @endforeach
                @endif
              </select>
            </div> 
          </div>
          <div class="justify-content-center mt-3 text-center">
            <a href="" class="btn btn-label-primary waves-effect">
              Reset
            </a>
            <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">Search</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="card">
  <div class="card-datatable table-responsive overflow-visible">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.SlNo') }}</th>
          <th>{{ __('adminstaticword.Code') }}</th>
          <th>{{ __('adminstaticword.Name') }}</th>
          <th>{{ __('adminstaticword.Account') }}</th>
          <th>{{ __('adminstaticword.MarkingScheme') }}</th>
          <th>{{ __('adminstaticword.Grading_Scheme') }}</th>
          <th>{{ __('adminstaticword.Academic') }} {{ __('adminstaticword.Course') }}</th>
          <th>{{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Paper') }}</th>
          <th>{{ __('adminstaticword.Status') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
<script>
var page = "{{__('adminstaticword.Course')}}",
    ajaxUrl = "{{route('course-mst.index')}}",
    ajaxUpdateStatusUrl = "{{route('course-mst.change_status')}}";
    ajaxElectivedata = "{{route('course-mst.getDetails')}}";
    ajaxUpdateAcademicCourseUrl = "{{route('course-mst.change_academic_exam_paper_status')}}";
    ajaxUpdateExamPaperUrl = "{{route('course-mst.change_schedule_exam_paper_status')}}";
</script>
<script src='{{asset(theme."assets/page/course_master.js?v=".RELEASE_VERSION)}}'></script>
<script src='{{asset(theme."assets/page/bulk_import/bulk_upload_course_master.js?v=".RELEASE_VERSION)}}'></script>
@endsection