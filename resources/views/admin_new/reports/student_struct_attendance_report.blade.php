@extends(view_admin.'/layouts.master')
@section('title', 'Student Attendance Report')
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'Reports & Analytics')
@section('body')

@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{ Session::get('success') }}</h5>
    @if(Session::has('success_details'))
      <p class="mb-0 text-black-50">
        {{ Session::get('success_details') }}
      </p>
      @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif

<div class="row g-3">
  <!-- Sidebar -->
  <div class="col-md-3">
      {!! $profile_leftbar !!}
  </div>

  <!-- Main Content -->
  <div class="col-md-9">
    <div class="row g-3">
      <!-- Course Completion -->
      <div class="col-md-6">
        <div class="card h-100">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="flex-grow-1">
                <h6 class="mb-2">Course Completion</h6>
                <p class="text-muted small mb-0">This represents how much of the courses content have you completed.</p>
              </div>
              <div class="flex-shrink-0 ms-3">
                <div id="courseCompletionChart" style="width: 120px; height: 120px;"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Attendance -->
      <div class="col-md-6">
        <div class="card h-100">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="flex-grow-1">
                <h6 class="mb-2">Attendance</h6>
                <p class="text-muted small mb-0">This represents how many of the classes student have you attended.</p>
                <small class="text-muted">In 36 classes</small>
              </div>
              <div class="flex-shrink-0 ms-3">
                <div id="attendanceChart" style="width: 120px; height: 120px;"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Attendance Table -->
    <div class="card mt-3">
      <div class="card-header d-flex justify-content-between">
        <span>Attendance</span>
        <small class="text-muted">12/30</small>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered text-center align-middle">
            <thead>
              <tr>
                <th>Date</th>
                <th>Time</th>
                <th>Attendance</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>12/10/2025</td>
                <td>09:00 am</td>
                <td><span class="badge bg-label-success">Present</span></td>
              </tr>
              <tr>
                <td>11/10/2025</td>
                <td>09:00 am</td>
                <td><span class="badge bg-label-success">Present</span></td>
              </tr>
              <tr>
                <td>25/10/2025</td>
                <td>09:00 am</td>
                <td><span class="badge bg-label-danger">Absent</span></td>
              </tr>
              <tr>
                <td>25/10/2025</td>
                <td>09:00 am</td>
                <td><span class="badge bg-label-danger">Absent</span></td>
              </tr>
              <tr>
                <td>25/10/2025</td>
                <td>09:00 am</td>
                <td><span class="badge bg-label-danger">Absent</span></td>
              </tr>
              <tr>
                <td>12/10/2025</td>
                <td>09:00 am</td>
                <td><span class="badge bg-label-success">Present</span></td>
              </tr>
              <tr>
                <td>12/10/2025</td>
                <td>09:00 am</td>
                <td><span class="badge bg-label-success">Present</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/report_student_struct_attendance.js?v=".time())}}'></script>
@endsection
