@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Results')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('grading-certificate.certificates.index')}}" class="text-primary">Certificates</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Program</a>
</li>
@endsection
@section('title',  'Non-qualified students')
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
        <a href="{{ route('grading-certificate.certificates.program_certificate') }}"><i class="fas fa-arrow-left mt-2 text-muted"></i></a>
        Non-qualified students for certificates (25)
      </h4>
    </div>
  </div>
</div>
<div class="d-flex gap-2 mx-4 my-xxl-n2">
  <p>Jan 2024 - July 2025 (Odd Term) &bull; B.Tech in Civil Engineering 2025-2029</p>
</div>
<div class="row g-2 mb-2">
  <div class="col">
    <div class="card">
      <div class="card-datatable table-responsive" data-ajax-url="{{route('grading-certificate.certificates.program_certificate.view_students')}}" data-page="{{__('adminstaticword.student')}}">
        <table class="datatables-ajax table">
          <thead>
              <tr>
                <th>Name</th>
                <th>Credits Earned</th>
                <th>CGPA</th>
                <th>Score</th>
              </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>
<div class="col-12">
  <a href="{{route('grading-certificate.certificates.program_certificate')}}" class="btn btn-primary mt-3 waves-effect waves-light float-end text-white" id="publish-button" type="submit">
    Generate for qualified students
  </a>
  <a href="" class="btn btn-label-primary waves-effect cancel-subscription me-2 mt-3 waves-effect float-end">Cancel</a>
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
<script src='{{asset(theme."assets/page/program_certificate_view_students.js?v=".RELEASE_VERSION)}}'></script>
@endsection