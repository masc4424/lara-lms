@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Examinations')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Pre-Examination</a>
</li>
@endsection
@section('title', __('adminstaticword.evaluate_result_parameter'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
@endsection
@section('body')
@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Success</h5>
    <p class="mb-0 text-black-50">
      {{Session::get('success')}}
    </p>
    
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif
@if(Session::has('error'))
<div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-danger me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Error</h5>    
    <p class="mb-0 text-black-50">
      {{Session::get('error')}}
    </p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp
@endif
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h4 class="card-header">{{ __('adminstaticword.evaluate_result_parameter') }}</h4>
    </div>
    <p class="text-danger">
      Note: Total {{ $total_grading_scheme_course }} courses are missing a grading scheme & Total {{ $total_marking_scheme_course }} courses are missing a marking scheme.
    </p>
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
            <div class="col-md-4 mb-3">
						  <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Program')}}" data-next-id="program_id" data-next-url="{{route('ajax.getTermCategoryByProgram')}}" data-next-value="{{$program_id}}">
                <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Program')}}</option>
                @foreach($university_programs as $program)
                <option value="{{$program->university_program_id}}">{{$program->name}} ({{$program->code}})</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4 mb-3">
              <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.semester')}}" data-next-id="course_id" data-next-url="{{route('ajax.getCourseByUnivProgramAndProgram')}}">
              </select>
            </div>
            <div class="col-md-4 mb-3">
              <select id="course_id" class="form-select select2" name="mst_courses_id" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Course')}}">
              </select>
            </div>
            {{-- <div class="col-md-4 mb-4">
              <input type="text" name="name" id="name" value="" placeholder="{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Name') }}" class="form-control" maxlength="30">
            </div> --}}
            <div class="col-md-4 mb-3">
              <input type="text" name="code" id="code" value="" placeholder="{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Code') }}" class="form-control" maxlength="15">
            </div>
            <div class="col-md-4 mb-3">
              <select id="course_type" name="course_type" data-allow-clear="true" data-placeholder="Course Types" class="form-select select2">
                <option value="">All Course Types</option>
                @foreach ($course_types as $courseType)
                  <option value="{{ $courseType->course_type_id }}">{{ $courseType->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4 mb-3">
              <select id="course_category_id" name="course_category_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Course') }} {{ __('adminstaticword.category') }}">
                <option value="">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.category') }}</option> 
                @foreach($course_category_list as $course_category)
                  <option value="{{$course_category->course_category_id}}" >{{$course_category->name}}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4 mb-3">
              <select id="result_formate_header_id" name="result_formate_header_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Grading_Scheme') }}" required>
                <option value="">{{ __('adminstaticword.Grading_Scheme') }}</option>
                @foreach($grding_scheme as $key=>$value)
                  <option value="{{$value->result_formate_header_id}}">{{$value->name}}</option>
                @endforeach
                <option value="no_grading_scheme_applied">{{ __('adminstaticword.No') }} {{ __('adminstaticword.Grading_Scheme') }} applied to course</option>
              </select>
            </div>
            <div class="col-md-4 mb-3">
              <select id="gc_marking_scheme_header_id" name="gc_marking_scheme_header_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.MarkingScheme') }}" required>
                <option value="">{{ __('adminstaticword.MarkingScheme') }}</option>
                @foreach($marking_scheme as $key=>$value)
                  <option value="{{$value->gc_marking_scheme_header_id}}">{{$value->name}}</option>
                @endforeach
                <option value="no_marking_scheme_applied">{{ __('adminstaticword.No') }} {{ __('adminstaticword.MarkingScheme') }} applied to course</option>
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
  <div class="card-datatable table-responsive overflow-visible" data-ajax-url="{{route('evaluate_result_parameter')}}" data-page="{{__('adminstaticword.evaluate_result_parameter')}}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Name') }}</th>
          <th>{{ __('adminstaticword.Course') }} {{ __('adminstaticword.code') }}</th>
          <th>{{ __('adminstaticword.Grading_Scheme') }}</th>
          <th>{{ __('adminstaticword.MarkingScheme') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/jquery-timepicker/jquery-timepicker.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/pickr/pickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/evaluate_result_parameter.js?v=".RELEASE_VERSION)}}' defer></script>
@endsection