@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Results')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('grading-certificate.certificates.index')}}" class="text-primary">Certificates</a>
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
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h4 class="card-header">
        <a href="{{ route('grading-certificate.certificates.index') }}">
          <i class="fas fa-arrow-left mt-2 text-muted"></i>
        </a>  
        View Certificates
      </h4>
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
          data-course-student-id=""
          data-action="{{ route('certificate.course.change_status') }}">
            Publish
        </a>
      </div>
    </div>
    <div class="d-flex my-xl-n2 gap-1 mx-4">
      <p class="fs-tiny">{{ $term->term_name }}</p> 
      <span class="mt-xl-n1">&bull;</span>
      {{-- <button class="btn btn-label-success btn-xs h-100 mt-xl-n1 waves-effect side_modal_open" aria-controls="offcanvasEnd" data-action="{{ route('grading-certificate.certificates.scheme-details-info', ['result_formate_header_id' => $result_formate_header_id, 'course_id' => $course_id]) }}">
        {{ $result_formate_header_name }}
        <i class="ti ti-chevron-right"></i>
      </button> --}}
    </div>
  </div>
</div>
<div class="row g-2 mt-1">
  <div class="col">
    <div class="row">
      <div class="col-12">    
        <h5 class="mb-1">Students</h5> 
        <div class="d-flex text-danger mb-xxl-n3">
          <i class="ti ti-info-circle fs-6"> </i>
          <p class="px-1" style="font-size: 12px;">Certificates are not generated for students whose grades were not available or were marked as F & Ab (Failed & absent).</p>
        </div>
      </div>
    </div>
    <div class="card mt-3">
      <div class="card-datatable table-responsive" data-ajax-url="{{route('grading-certificate.certificates.course_certificate.view_students', ['course_id' => $course_id])}}" data-page="{{__('adminstaticword.program')}}">
        <table class="datatables-ajax table">
          <thead>
              <tr>
                <th></th>
                <th>Name</th>
                <th>Score</th>
                <th>Grade</th>
                <th>Actions</th>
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
<script src='{{asset(theme."assets/page/course_certificate_unpublished_view_students.js?v=".RELEASE_VERSION)}}'></script>
@endsection