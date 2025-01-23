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
  <button class="btn btn-label-success btn-sm h-100 mt-xxl-n1 waves-effect" data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd1" aria-controls="offcanvasEnd1">10 Point<i class="ti ti-chevron-right"></i></button>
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
<div class="offcanvas offcanvas-end w-50" tabindex="-1" id="offcanvasEnd1" aria-labelledby="offcanvasEndLabel1" aria-modal="true" role="dialog">
  <div class="offcanvas-header">
      <h5 id="offcanvasEndLabel" class="offcanvas-title">10 Point Grading Sceme</h5>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <p class="m-4 mb-0 mt-xxl-n4 text-muted">B.Tech in Civil Engineering 2024-2025</p>
  <div class="offcanvas-body mx-0 flex-grow-0"> 
    <div class="card-datatable table-responsive">
      <table class="datatables-basic border table display nowrap">
        <thead>
            <tr>
                <th>GRADE</th>
                <th>SCALE</th>
                <th>POINT</th>
                <th>DESCRIPTION</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>O</td>
                <td>95-100</td>
                <td>10</td>
                <td>Outstanding</td>
            </tr>
            <tr>
                <td>A+</td>
                <td>90-94</td>
                <td>9</td>
                <td>Excellent</td>
            </tr>
            <tr>
                <td>A</td>
                <td>85-89</td>
                <td>8</td>
                <td>Very Good</td>
            </tr>
            <tr>
                <td>B+</td>
                <td>80-84</td>
                <td>7</td>
                <td>Good</td>
            </tr>
            <tr>
                <td>B</td>
                <td>70-79</td>
                <td>6</td>
                <td>Above Average</td>
            </tr>
            <tr>
                <td>C+</td>
                <td>60-69</td>
                <td>5</td>
                <td>Average</td>
            </tr>
            <tr>
                <td>C</td>
                <td>50-59</td>
                <td>4</td>
                <td>Pass</td>
            </tr>
            <tr>
                <td>D</td>
                <td>40-49</td>
                <td>3</td>
                <td>Below Average</td>
            </tr>
            <tr>
                <td>E</td>
                <td>30-39</td>
                <td>2</td>
                <td>Pass</td>
            </tr>
            <tr>
                <td>F</td>
                <td>0-29</td>
                <td>0</td>
                <td>Fail</td>
            </tr>
            <tr>
              <td>Ab</td>
              <td>Ab</td>
              <td>Absent</td>
              <td>Absent</td>
            </tr>
        </tbody>
      </table>
    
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