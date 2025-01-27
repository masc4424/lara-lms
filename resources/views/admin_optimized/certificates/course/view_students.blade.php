@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Results')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('grading-certificate.certificates.index')}}" class="text-primary">Certificates</a>
</li>
@endsection
@section('title',  'Advance Finance')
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
<div class="d-flex justify-content-between">
  <div class="d-flex gap-3">
    <a href="{{ route('grading-certificate.certificates.index') }}"><i class="fas fa-arrow-left mt-1 text-muted"></i></a>
    <h5>View Certificates</h5> 
  </div>
  <div class="dropdown">
    <button class="btn btn-primary dropdown-toggle waves-effect waves-light" type="button" id="addAssessmentDropdown" data-bs-toggle="dropdown" aria-expanded="false">
      <i class="ti ti-plus me-1"></i>Generate
    </button>
    <ul class="dropdown-menu" aria-labelledby="addAssessmentDropdown">
      <li><a class="dropdown-item" href="{{ route('grading-certificate.certificates.program_certificate') }}" data-action="program">Program</a></li>
      <li><a class="dropdown-item" href="{{ route('grading-certificate.certificates.course_certificate') }}" data-action="course">Course</a></li>
    </ul>
  </div> 
</div>
<div class="d-flex gap-2 mx-4">
  <p>Jan 2024 - July 2025 (Odd Term)</p> &bull;
  <button class="btn btn-label-success btn-sm h-100 mt-xxl-n1 waves-effect side_modal_open" aria-controls="offcanvasEnd" data-action="{{ route('grading-certificate.certificates.scheme-details-info')}}">10 Point<i class="ti ti-chevron-right"></i></button>
</div>
<div class="row g-2 mb-2">
  <div class="col">
    <div class="row mb-3">
      <div class="col-12">    
        <h5>Students</h5> 
        <div class="d-flex text-danger">
          <i class="ti ti-info-circle fs-6"> </i>
          <p class="px-1" style="font-size: 12px;">Certificates are not generated for students whose grades were not available or were marked as F & Ab (Failed & absent).</p>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-datatable table-responsive" data-ajax-url="{{route('grading-certificate.certificates.course_certificate.view_students')}}" data-page="{{__('adminstaticword.program')}}">
        <table class="datatables-ajax table">
          <thead>
              <tr>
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
<script src='{{asset(theme."assets/page/course_certificate_view_students.js?v=".RELEASE_VERSION)}}'></script>
@endsection