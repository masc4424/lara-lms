@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <span href="javascript:void(0);" class="text-black">{{__('adminstaticword.Results')}}</span>
</li>
<li class="breadcrumb-item">
  <a href="{{route('grading-certificate.certificates.index')}}">{{__('adminstaticword.certificates')}}</a>
</li>
@endsection
@section('title', $course->title)
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
@endsection
@section('body')
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-between flex-md-row flex-column gap-4 mb-3">
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-start flex-md-row flex-column gap-2">
        <a href="{{ route('grading-certificate.certificates.index') }}">
          <i class="fas fa-arrow-left mt-2 text-muted"></i>
        </a>
        <h4 class="card-header">{{__('adminstaticword.View')}} {{__('adminstaticword.certificates')}}</h4>
      </div>
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
        {{-- <div class="dropdown">
          <button class="btn btn-primary dropdown-toggle waves-effect waves-light" type="button" id="addAssessmentDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="ti ti-plus me-1"></i>Generate
          </button>
          <ul class="dropdown-menu" aria-labelledby="addAssessmentDropdown">
            <li><a class="dropdown-item" href="{{ route('grading-certificate.certificates.program_certificate') }}" data-action="program">Program</a></li>
            <li><a class="dropdown-item" href="{{ route('grading-certificate.certificates.course_certificate') }}" data-action="course">Course</a></li>
          </ul>
        </div> --}}
        <a class="btn btn-primary change-status" 
          href="javascript:void(0)"
          data-action="{{ route('certificate.course.change_status') }}">
            {{__('adminstaticword.Publish')}}
        </a>
      </div>
    </div>
    <div class="d-flex my-xl-n2 gap-1 mx-4">
      <h6>{{ $term->term_name }}</h6>&bull;
      <button class="btn btn-label-success btn-xs h-100 mt-xl-n1 waves-effect side_modal_open" aria-controls="offcanvasEnd" data-action="{{ route('grading-certificate.certificates.scheme-details-info', ['result_formate_header_id' => $result_formate_header_id, 'course_id' => $course_id]) }}">
        {{ $result_formate_name }}
        <i class="ti ti-chevron-right"></i>
      </button>
    </div>
  </div>
</div>
<div class="row g-2 mt-1">
  <div class="col">
    <div class="row mb-2">
      <div class="col-12">    
        <h5 class="mb-1">{{__('adminstaticword.Unpublished')}} {{__('adminstaticword.Students')}}</h5> 
        <div class="d-flex text-danger mb-xxl-n3">
          <i class="ti ti-info-circle fs-6"> </i>
          <p class="px-1" style="font-size: 12px;">Certificates are not generated for students whose grades were not available or were marked as F & Ab (Failed & absent).</p>
        </div>
      </div>
    </div>
    <div class="nav-align-top nav-tabs-shadow">
      <ul class="nav nav-tabs nav-fill" role="tablist">
        <li class="nav-item">
          <a href="{{ route('grading-certificate.certificates.course_certificate.unpublish_view_students', ['course_id' => $course_id, 'type' => 'qualified']) }}" 
            class="nav-link {{ request()->get('type', 'qualified') === 'qualified' ? 'active' : '' }}" 
            role="tab">
              {{__('adminstaticword.Qualified')}} {{__('adminstaticword.Students')}}
          </a>
        </li>
        <li class="nav-item">
          <a href="{{ route('grading-certificate.certificates.course_certificate.unpublish_view_students', ['course_id' => $course_id, 'type' => 'non-qualified']) }}" 
            class="nav-link {{ request()->get('type') === 'non-qualified' ? 'active' : '' }}" 
            role="tab">
              {{__('adminstaticword.NonQualified')}} {{__('adminstaticword.Students')}}
          </a>
        </li>
        <li class="nav-item">        
        </li>
        <li class="nav-item">        
        </li>
        <li class="nav-item">        
        </li>
        <li class="nav-item">        
        </li>
        <li class="nav-item">       
        </li>
        <li class="nav-item">        
        </li>
        <li class="nav-item">        
        </li>
        <li class="nav-item">        
        </li>
        <li class="nav-item">        
        </li>
        <li class="nav-item">       
        </li> 
        <li class="nav-item">        
        </li>
        <li class="nav-item">       
        </li> 
        <li class="nav-item">        
        </li>
        <li class="nav-item">       
        </li>  
      </ul>
    </div>
    <div class="card mt-3">
      <div class="card-datatable table-responsive" data-ajax-url="{{route('grading-certificate.certificates.course_certificate.publish_view_students', ['course_id' => $course_id])}}" data-page="{{__('adminstaticword.course')}}">
        <table class="datatables-ajax table">
          <thead>
            <tr>
              <th></th>
              <th>{{__('adminstaticword.Name')}}</th>
              <th>{{__('adminstaticword.Score')}}</th>
              <th>{{__('adminstaticword.Grade')}}</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
<script>
  const currentTab = "{{ $tab }}";
</script>
<script src='{{asset(theme."assets/page/course_certificate_unpublished_view_students.js?v=".RELEASE_VERSION)}}'></script>
@endsection