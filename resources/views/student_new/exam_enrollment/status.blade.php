@extends(view_student.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Exam Enrollment</a>
</li>
@endsection
@section('title',  'Application Status')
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
    <div class="d-flex justify-content-between gap-1 mb-3">
      <div class="d-flex">
        <a href="{{route('student.exam-enrollment.index')}}">
          <img src="{{ asset('images/discussion/arrow-left.svg') }}" alt="arrow">
        </a>
        
        <h4 class="card-header">Application Status</h4>
      </div>
      <div class="">
        @php
            $badgeClass = match (strtolower($applicationStatus)) {
                'p' => 'warning',
                'sa' => 'info',
                'wp' => 'primary',
                'c' => 'success',
                'r' => 'danger',
                default => 'secondary',
            };

            $statusName = match (strtolower($applicationStatus)) {
                'p' => 'Payment Pending',
                'sa' => 'Sent for Approval',
                'wp' => 'In Progress',
                'c' => 'Payment Success',
                'r' => 'Rejected',
                default => 'Pending',
            };
        @endphp

        <h4 class="card-header">
            <span class="badge bg-label-{{ $badgeClass }}">{{ $statusName }}</span>
        </h4>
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
<script src='{{asset(theme."assets/page/student/exam_enrollment.js?v=".RELEASE_VERSION)}}'></script>
@endsection