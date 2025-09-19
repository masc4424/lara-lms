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
                'sa' => 'Applied Successfully',
                'wp' => 'Application Approved',
                'c' => 'Payment Success',
                'r' => 'Rejected',
                default => 'Pending',
            };
        @endphp
    </div>
    <div class="card mt-3">
      <div class="card-datatable table-responsive">
        <table class="datatables-basic table">
          <thead>
            <tr>
              <th>Semester</th>
              <th>Application Status</th>
              <th>Payment Status</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>{{$semester_name}}</td>
              <td><span class="badge bg-label-{{ $badgeClass }}">{{ $statusName }}</span></td>
              <td>
                @if ($applicationStatus == 'c')
                  Completed
                @else
                  Incomplete
                @endif
              </td>
            </tr>
          </tbody>
        </table>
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