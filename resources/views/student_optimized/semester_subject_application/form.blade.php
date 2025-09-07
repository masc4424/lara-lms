@extends(view_student.'/layouts.master')
@section('title', __('adminstaticword.elective') . ' ' . __('adminstaticword.Selection'))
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
@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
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
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4">
      <h4 class="card-header">{{ __('adminstaticword.elective') }} {{ __('adminstaticword.Course') }} {{ __('adminstaticword.Selection') }}</h4>
    </div>
    @foreach($core_program_student as $program)
      <h6 class="text-muted">{{ $program['university_program_name'] }} - {{ $program['program_name'] }}</h6>
    @endforeach
  </div>
</div>
  
@if (empty($core_program_student) || $core_program_student->isEmpty())
  <div class="text-center p-5">
    <div class="card-body">
      <i class="bi bi-journal-x text-muted" style="font-size: 3rem;"></i>
      <h5 class="mt-3">{{ __('adminstaticword.No') }} {{ __('adminstaticword.elective') }} {{ __('adminstaticword.Courses') }} {{ __('adminstaticword.Found') }}</h5>
      <p class="text-muted mb-3">There are no elective courses available at the moment.</p>
      {{-- <a href="{{ route('student.semester_subject_application.index') }}" class="btn btn-outline-primary">
        <i class="bi bi-arrow-left"></i> {{ __('adminstaticword.Back') }}
      </a> --}}
    </div>
  </div>
@else
  <form action="{{ route('student.semester_subject_application.apply_course') }}" method="POST">
    @csrf
    @foreach($core_program_student as $program)
      <input type="hidden" name="university_program_id" value="{{ $program['university_program_id'] }}">
      @foreach($program['groups'] as $group)
        <div class="card mb-4">
          <div class="p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="py-1">Elective {{ $group['group_name'] ?? 'No Group' }}</h5>
              <span class="badge count-badge px-2 py-1"
                id="group-count-{{ $group['university_program_semester_elective_group_id'] }}"
                data-group-id="{{ $group['university_program_semester_elective_group_id'] }}"
                data-max="{{ $group['number_of_selectrive_subject'] }}"
                data-preselected="{{ $group['preselected_count'] ?? 0 }}">
                0 / {{ $group['number_of_selectrive_subject'] }} Selected
              </span>
            </div>
            <div class="d-flex flex-column gap-3">
              @foreach($group['courses'] as $course)
                <div class="row align-items-center rounded shadow-sm g-3 p-3 mb-3">
                  <div class="col-md-4">
                    <div class="text-muted small">Course Name</div>
                    <div class="fw-semibold">{{ $course['course_name'] }}</div>
                  </div>
                  <div class="col-md-3">
                    <div class="text-muted small">Course Code</div>
                    <div class="fw-semibold">{{ $course['course_code'] }}</div>
                  </div>
                  <div class="col-md-2">
                    <div class="text-muted small">Credit</div>
                    <div class="fw-semibold">{{ $course['credits'] ?? 0 }}</div>
                  </div>
                  <div class="col-md-1">
                    <div class="text-muted small">Status</div>
                    @php
                      $status = $course['status'] ?? '-';
                      $statusLabel = '-';
                      $statusClass = 'bg-label-secondary';

                      if ($status === 'assigned') {
                        $statusLabel = 'Assigned';
                        $statusClass = 'bg-label-success';
                      } elseif ($status === 'a') {
                          $statusLabel = 'Applied';
                          $statusClass = 'bg-label-warning';
                      } elseif ($status === 'ap') {
                          $statusLabel = 'Approved';
                          $statusClass = 'bg-label-success';
                      } elseif ($status === 'r') {
                          $statusLabel = 'Rejected';
                          $statusClass = 'bg-label-danger';
                      }
                    @endphp

                    <span class="badge {{ $statusClass }}">{{ $statusLabel }}</span>
                  </div>

                  <div class="col-md-2 text-end">
                    <input type="checkbox" name="course_ids[]" value="{{ $course['course_id'] }}" class="btn-check" id="course{{ $course['course_id'] }}" {{ $course['is_selected'] ? 'checked' : '' }} {{ $course['is_locked'] ? 'disabled' : '' }}>
                    <label class="btn btn-sm {{ $course['is_selected'] ? 'btn-primary' : 'btn-outline-primary' }} {{ $course['is_locked'] ? ' disabled' : '' }} select-course-btn"
                      for="course{{ $course['course_id'] }}"
                      data-course-id="{{ $course['course_id'] }}"
                      data-group-id="{{ $group['university_program_semester_elective_group_id'] }}"
                      data-max-select="{{ $group['number_of_selectrive_subject'] }}">
                      {{ $course['is_selected'] ? 'Selected' : 'Select' }}
                  </label>

                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      @endforeach
    @endforeach
    @if(permissionCheck(['student_apply_for_elective_courses','All Permission']))
      @php
        $showButtons = $core_program_student->contains(function($program){
          return !$program['all_groups_applied'];
        });
      @endphp

      @if($showButtons)
        <div class="float-end mt-3 mb-3">
          <a href="{{route('student.semester_subject_application.form')}}" class="btn btn-outline-primary waves-effect">Clear All</a>&nbsp;
          {{-- <a href="{{route('student.semester_subject_application.form',$program_student_id)}}" class="btn btn-label-primary waves-effect">Clear All</a>&nbsp; --}}
          <button type="submit" name="submit" value="submit" class="btn btn-primary" title="">{{ __('adminstaticword.Apply') }}</button>
        </div>
      @endif
    @endif
    {{-- <div class="d-flex justify-content-between align-items-center mt-4">
      <a href="{{route('student.semester_subject_application.index')}}" class="btn btn-outline-primary waves-effect">{{ __('adminstaticword.Back') }}</a>
    </div> --}}
  </form>
@endif
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/student/semester_subject_application.js?v=".RELEASE_VERSION)}}'></script>
@endsection