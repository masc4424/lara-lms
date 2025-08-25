@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Routine Management</a>
</li>
@endsection
@section('title', __('adminstaticword.Calendar'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/fullcalendar/fullcalendar.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/css/pages/app-calendar.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr.css/flatpickr.css")}}' />
  <style>
    .fc-disabled-day {
      background: #e4dddd;
      opacity: .6;
    }
  </style>
@endsection
@section('body')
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
<div class="row g-2">
  {{-- <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="program" name="program" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Semester') }}" >
      <select id="program" name="program" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Semester') }}" style="width:100%">
        <option value="">{{ __('adminstaticword.Semester') }}</option>
        @foreach($programs as $program)
        <option value="{{$program->program_id}}">{{$program->name}}</option>
        @endforeach
      </select>
    </div>
  </div> --}}
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="program" name="program" 
              class="form-select select2 filter_data"
              data-allow-clear="true" 
              data-placeholder="{{ __('adminstaticword.Semester') }}"
              data-id="term_id"
              data-next-id="university_program"
              data-next-url="{{ route('ajax.getUniversityProgramByTerm') }}">
        <option value="">{{ __('adminstaticword.Semester') }}</option>
        @foreach($programs as $program) 
          <option value="{{ $program->program_id }}">{{ $program->name }}</option>
        @endforeach
      </select>
    </div>
  </div>
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="university_program" name="university_program" 
              class="form-select select2 filter_multi"
              data-allow-clear="true" 
              data-placeholder="All Programs"
              data-id="university_program"
              data-next-id="course"
              data-next-url="{{ route('ajax.course_by_univ_programterm') }}">
          <option value="">{{ __('adminstaticword.Program') }}</option>
          @foreach($university_programs as $id => $name)
            <option value="{{ $id }}">{{ $name }}</option>
          @endforeach
      </select>
    </div>
  </div>


  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="course" name="course" class="form-select select2 filter_multi" 
            data-allow-clear="true" 
            data-placeholder="All Courses"
            data-id="course_id"
            data-next-id="section"
            data-next-url="{{ route('ajax.getSectionListByCourse') }}">
        <option value="">Course</option>
        @foreach($courses as $key=>$value)
        <option value="{{$value->id}}">{{$value->title}}</option>
        @endforeach
      </select>
    </div>
  </div>

  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="section" name="section" class="form-select select2 filter_multi" 
            data-allow-clear="true" 
            data-placeholder="All Sections"
            data-id="section_id"
            data-next-id="teacher"
            data-next-url="{{ route('ajax.sectionTeacherFormatted') }}"
            
            data-success-next-id="group_id" data-success-next-url="{{route('ajax.get_group_bysections')}}"
            >
            
        <option value="">Section</option>
      </select>
    </div>
  </div>

    <div class="col-md-2 mb-3">
      <div class="form-group">
        <select id="group_id" name="group_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Group') }}">
          <option value="">{{ __('adminstaticword.Group') }}</option>
          
        </select>
      </div>
  </div>

  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="teacher" name="teacher" class="form-select select2" 
            data-allow-clear="true" 
            data-placeholder="All Teachers">
        <option value="">Teacher</option>
      </select>
    </div>
  </div>
  <div class="col-md-4 col-12 mb-4">
    <label for="flatpickr-multi" class="form-label">Range Picker</label>
    <input type="text" class="form-control" placeholder="YYYY-MM-DD HH:MM" id="flatpickr-multi" />
  </div>

</div>
<!-- <div class="col-md-6 col-12 mb-6">
    <label for="flatpickr-range" class="form-label">Range Picker</label>
    <input
      type="text"
      class="form-control"
      placeholder="YYYY-MM-DD to YYYY-MM-DD"
      id="flatpickr-range" />
  </div> -->


<div class="card app-calendar-wrapper">
  <div class="row g-0">
    <!-- Calendar Sidebar -->
    <div class="col app-calendar-sidebar" id="app-calendar-sidebar">
      <div class="border-bottom p-4 my-sm-0 mb-3">
        <div class="d-grid">
          @if(permissionCheck(['routine.create']))
          <a class="btn btn-primary btn-toggle-sidebar" href="{{route('routine.create')}}"><i class="ti ti-plus me-1"></i> {{ __('adminstaticword.create')}} {{ __('adminstaticword.Routine')}}</a>
          @endif
        </div>
      </div>
      <div class="p-3">
        <!-- inline calendar (flatpicker) -->
        <div class="inline-calendar"></div>
        <hr class="container-m-nx mb-4 mt-3" />
        <!-- Filter -->
        <div class="mb-3 ms-3">
          <small class="text-small text-muted text-uppercase align-middle">Filter</small>
        </div>
        <div class="form-check mb-2 ms-3">
          <input
            class="form-check-input select-all"
            type="checkbox"
            id="selectAll"
            data-value="all"
            checked />
          <label class="form-check-label" for="selectAll">View All</label>
        </div>
        <div class="app-calendar-events-filter ms-3">
          <div class="form-check form-check-warning mb-2">
            <input
              class="form-check-input input-filter"
              type="checkbox"
              id="select-onlineclasses"
              data-value="on_classes"
              checked />
            <label class="form-check-label" for="select-classes">Online Class</label>
          </div>
          <div class="form-check mb-2">
            <input
              class="form-check-input input-filter"
              type="checkbox"
              id="select-offlineclasses"
              data-value="off_classes"
              checked />
            <label class="form-check-label" for="select-classes">Offline Class</label>
          </div>
          <div class="form-check form-check-success mb-2">
            <input
              class="form-check-input input-filter"
              type="checkbox"
              id="select-onlineclasses"
              data-value="on_exam"
              checked />
            <label class="form-check-label" for="select-classes">Examination</label>
          </div>
          <div class="form-check form-check-danger mb-2">
            <input
              class="form-check-input input-filter"
              type="checkbox"
              id="select-holiday"
              data-value="holiday"
              checked />
            <label class="form-check-label" for="select-classes">Holiday</label>
          </div>
        </div>
      </div>
    </div>
    <!-- /Calendar Sidebar -->
    <!-- Calendar & Modal -->
    <div class="col app-calendar-content">
      <div class="card shadow-none border-0">
        <div class="card-body pb-0">
          <!-- FullCalendar -->
          <div id="calendar"></div>
        </div>
      </div>
      <div class="app-overlay"></div>
      <!-- FullCalendar Offcanvas -->
      <div
        class="offcanvas offcanvas-end event-sidebar"
        tabindex="-1"
        id="addEventSidebar"
        aria-labelledby="addEventSidebarLabel">
        <div class="offcanvas-header bg-body">
          <h5 class="offcanvas-title" id="addEventSidebarLabel">My Calendar</h5>
          <button
            type="button"
            class="btn-close text-reset"
            data-bs-dismiss="offcanvas"
            aria-label="Close"></button>
        </div>
        <div class="offcanvas-body mt-4 pt-0">
          <div class="card-body p-0">
            <h5 class="card-title mb-2 float-start" id="eventTitleHtml"></h5>
            <div class="float-end" id="eventType"></div>
            <div class="clearfix"></div>
            <div class="text-muted" id="eventTime"></div>
            <div class="mb-3 d-flex justify-content-start my-3">
              <div class="btn-join"></div>
              <div class="mark-attendance"></div>
              <div><button class="btn btn-label-danger btn-sm btn-delete-event">Delete</button></div>
            </div>
            <div id="eventCenter"></div>
            <div id="eventInstructor"></div>
            <hr style="opacity:0.5">
            <h6 class="eventProgram_parent"><i class="menu-icon tf-icons ti ti-stack-2"></i>  <span id="eventProgram"></span></h6>
            <h6 class="eventCourse_parent"><i class="menu-icon tf-icons ti ti-book-2"></i>  <span id="eventCourse"></span></h6>
            <h6 class="eventSection_parent"><i class="menu-icon tf-icons ti ti-chalkboard"></i> <span id="eventSection"></span></h6>
            <h6 class="eventGroup_parent"><i class="menu-icon tf-icons ti ti-chalkboard"></i> <span id="eventGroup"></span></h6>
          </div>
          <div class="clearfix"></div>
        </div>
      </div>
    </div>
    <!-- /Calendar & Modal -->
  </div>
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/fullcalendar/fullcalendar.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/moment/moment.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/js/forms-pickers.js")}}'></script>

  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
@endsection
@section('scripts')
<script>
/**
 * App Calendar Events
 */
'use strict';
let events = [];
let holidays = JSON.parse(`<?php echo $holidays ?>`);
</script>
<script src='{{asset(theme."assets/page/calendar.js?v=".RELEASE_VERSION)}}'></script>
<script>
    var zoomPage = "{{ route('teacher.myclass.showMeeting') }}";
    var zoomfstJoin = "{{ route('teacher.routine.join_online_class', ':routine_id') }}";
    var clearZoomSession = "{{ route('teacher.myclass.zoom.session') }}";

    $(document).on('click', '#adminZoomMeet', function() {
        let routineId = $(this).data('routine_id');
        var zoomJoinUrl = zoomfstJoin.replace(':routine_id', routineId);
        let $this = $(this);
        $this.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Joining...');

        $.ajax({
            url: zoomJoinUrl,
            type: "GET",
            success: function(response) {
              $this.prop('disabled', false).html('Join');
              window.open(zoomPage, "_blank");
              setTimeout(function() {
                  $.ajax({
                      url: clearZoomSession,
                      type: "GET",
                      success: function() {
                          console.log("Zoom session cleared");
                      }
                  });
              }, 2 * 60 * 1000);
            },
            error: function(error) {
              console.log("Error creating Zoom meeting:", error.responseJSON);
            }
        });
      });
  </script>
@endsection